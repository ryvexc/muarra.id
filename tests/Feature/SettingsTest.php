<?php

use App\Models\Branch;
use App\Models\LandingPageSetting;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function seedSettingsEnvironment(): array
{
    $ownerRole = new Role;
    $ownerRole->id = 2;
    $ownerRole->name = 'Owner';
    $ownerRole->save();

    $managerRole = new Role;
    $managerRole->id = 3;
    $managerRole->name = 'Manager';
    $managerRole->save();

    $owner = new User;
    $owner->name = 'Owner Settings';
    $owner->email = 'owner-settings@example.test';
    $owner->password = 'oldpassword';
    $owner->role_id = $ownerRole->id;
    $owner->save();

    $tenant = new Tenant;
    $tenant->name = 'Kopi Muarra';
    $tenant->slug = 'kopi-muarra';
    $tenant->user_id = $owner->id;
    $tenant->save();

    $branch = new Branch;
    $branch->tenant_id = $tenant->id;
    $branch->name = 'Cabang Utama';
    $branch->address = 'Jl. Sudirman';
    $branch->save();

    $manager = Staff::create([
        'name' => 'Manager Settings',
        'email' => 'manager-settings@example.test',
        'password' => 'managerpass',
        'tenant_id' => $tenant->id,
        'branch_id' => $branch->id,
        'role_id' => $managerRole->id,
    ]);

    return compact('owner', 'tenant', 'branch', 'manager');
}

test('owner can save general settings and language preference takes effect', function () {
    $env = seedSettingsEnvironment();

    $this->actingAs($env['owner'], 'web')
        ->post(route('settings.post'), [
            'section' => 'general',
            'name' => 'Owner Updated',
            'email' => 'owner-updated@example.test',
            'language' => 'en',
        ])
        ->assertRedirect(route('settings.index').'#general')
        ->assertSessionHas('success');

    $env['owner']->refresh();

    expect($env['owner']->name)->toBe('Owner Updated')
        ->and($env['owner']->email)->toBe('owner-updated@example.test')
        ->and(Setting::getValue('general.language', $env['tenant']->id, $env['owner']->id))->toBe('en');

    $this->actingAs($env['owner'], 'web')
        ->get(route('settings.index'))
        ->assertOk()
        ->assertSee('Settings')
        ->assertSee('Owner Updated');
});

test('owner can save merchant profile to tenants and settings tables', function () {
    $env = seedSettingsEnvironment();

    $this->actingAs($env['owner'], 'web')
        ->post(route('settings.post'), [
            'section' => 'business',
            'merchant_name' => 'Muarra Roastery',
            'merchant_email' => 'halo@muarra.test',
            'merchant_phone_number' => '+628123456789',
            'merchant_slug' => 'muarra-roastery',
            'merchant_address' => 'Jl. Merdeka No. 10',
        ])
        ->assertRedirect(route('settings.index').'#business')
        ->assertSessionHas('success');

    $env['tenant']->refresh();

    expect($env['tenant']->name)->toBe('Muarra Roastery')
        ->and($env['tenant']->slug)->toBe('muarra-roastery')
        ->and(Setting::getValue('merchant.email', $env['tenant']->id))->toBe('halo@muarra.test')
        ->and(Setting::getValue('merchant.phone_number', $env['tenant']->id))->toBe('+628123456789')
        ->and(Setting::getValue('merchant.address', $env['tenant']->id))->toBe('Jl. Merdeka No. 10');

    $this->actingAs($env['owner'], 'web')
        ->get(route('settings.index'))
        ->assertOk()
        ->assertSee('Muarra Roastery')
        ->assertSee('halo@muarra.test')
        ->assertSee('Jl. Merdeka No. 10');
});

test('manager cannot update merchant profile but can save receipt settings without user fk error', function () {
    $env = seedSettingsEnvironment();

    Auth::guard('web')->logout();

    $this->actingAs($env['manager'], 'staff')
        ->post(route('settings.post'), [
            'section' => 'business',
            'merchant_name' => 'Unauthorized Name',
            'merchant_slug' => 'unauthorized-slug',
        ])
        ->assertForbidden();

    Auth::guard('web')->logout();

    $this->actingAs($env['manager'], 'staff')
        ->post(route('settings.post'), [
            'section' => 'receipt',
            'receipt_size' => '80',
            'receipt_footer' => 'Terima kasih!',
            'receipt_show_cashier_name' => '1',
        ])
        ->assertRedirect(route('settings.index').'#receipt')
        ->assertSessionHas('success');

    $row = Setting::query()
        ->where('tenant_id', $env['tenant']->id)
        ->where('key', 'receipt.size')
        ->firstOrFail();

    expect($row->user_id)->toBeNull()
        ->and($row->value)->toBe('80')
        ->and(Setting::getValue('receipt.footer', $env['tenant']->id))->toBe('Terima kasih!')
        ->and(Setting::getValue('receipt.show_business_address', $env['tenant']->id))->toBe('0')
        ->and(Setting::getValue('receipt.show_cashier_name', $env['tenant']->id))->toBe('1');
});

test('user can update password only when current password matches', function () {
    $env = seedSettingsEnvironment();

    $this->actingAs($env['owner'], 'web')
        ->post(route('settings.post'), [
            'section' => 'security',
            'current_password' => 'wrongpassword',
            'new_password' => 'newsecret123',
            'new_password_confirmation' => 'newsecret123',
        ])
        ->assertRedirect(route('settings.index').'#security')
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('oldpassword', $env['owner']->fresh()->password))->toBeTrue();

    $this->actingAs($env['owner'], 'web')
        ->post(route('settings.post'), [
            'section' => 'security',
            'current_password' => 'oldpassword',
            'new_password' => 'newsecret123',
            'new_password_confirmation' => 'newsecret123',
        ])
        ->assertRedirect(route('settings.index').'#security')
        ->assertSessionHas('success');

    expect(Hash::check('newsecret123', $env['owner']->fresh()->password))->toBeTrue();
});

test('owner can upload, view, and delete landing page banner images in settings', function () {
    Storage::fake('public');
    $env = seedSettingsEnvironment();

    $otherOwner = new User;
    $otherOwner->name = 'Other Owner';
    $otherOwner->email = 'other-owner-settings@example.test';
    $otherOwner->password = 'password';
    $otherOwner->role_id = $env['owner']->role_id;
    $otherOwner->save();

    $otherTenant = new Tenant;
    $otherTenant->name = 'Other Tenant';
    $otherTenant->slug = 'other-tenant';
    $otherTenant->user_id = $otherOwner->id;
    $otherTenant->save();

    $otherBannerPath = UploadedFile::fake()->image('other.jpg', 1200, 400)
        ->store("landing/banners/{$otherTenant->id}", 'public');

    $otherLanding = LandingPageSetting::create([
        'tenant_id' => $otherTenant->id,
        'banner_path' => [$otherBannerPath],
    ]);

    $this->actingAs($env['owner'], 'web')
        ->post(route('settings.landing.banners.store'), [
            'banners' => [
                UploadedFile::fake()->create('not-image.pdf', 100, 'application/pdf'),
            ],
        ])
        ->assertSessionHasErrors('banners.0');

    $this->actingAs($env['owner'], 'web')
        ->post(route('settings.landing.banners.store'), [
            'banners' => [
                UploadedFile::fake()->image('banner-1.jpg', 1200, 400),
                UploadedFile::fake()->image('banner-2.png', 1200, 400),
            ],
        ])
        ->assertRedirect(route('settings.index').'#landing-page')
        ->assertSessionHas('success');

    $setting = LandingPageSetting::query()->where('tenant_id', $env['tenant']->id)->firstOrFail();
    $banners = $setting->banners();

    expect($banners)->toHaveCount(2);
    Storage::disk('public')->assertExists($banners[0]);
    Storage::disk('public')->assertExists($banners[1]);

    $this->actingAs($env['owner'], 'web')
        ->get(route('settings.index'))
        ->assertOk()
        ->assertSee('Landing Page')
        ->assertSee(basename($banners[0]))
        ->assertSee(basename($banners[1]))
        ->assertDontSee(basename($otherBannerPath));

    $this->actingAs($env['owner'], 'web')
        ->delete(route('settings.landing.banners.delete'), [
            'banner_path' => $otherBannerPath,
        ])
        ->assertNotFound();

    Storage::disk('public')->assertExists($otherBannerPath);
    expect($otherLanding->fresh()->banners())->toHaveCount(1);

    $this->actingAs($env['owner'], 'web')
        ->delete(route('settings.landing.banners.delete'), [
            'banner_path' => $banners[0],
        ])
        ->assertRedirect(route('settings.index').'#landing-page')
        ->assertSessionHas('success');

    Storage::disk('public')->assertMissing($banners[0]);
    Storage::disk('public')->assertExists($banners[1]);
    expect($setting->fresh()->banners())->toBe([$banners[1]]);

    Auth::guard('web')->logout();

    $this->actingAs($env['manager'], 'staff')
        ->post(route('settings.landing.banners.store'), [
            'banners' => [UploadedFile::fake()->image('blocked.jpg', 800, 300)],
        ])
        ->assertForbidden();

    Auth::guard('web')->logout();

    $this->actingAs($env['manager'], 'staff')
        ->delete(route('settings.landing.banners.delete'), [
            'banner_path' => $banners[1],
        ])
        ->assertForbidden();
});
