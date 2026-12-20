<?php

use App\Models\Branch;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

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

    $this->actingAs($env['manager'], 'staff')
        ->post(route('settings.post'), [
            'section' => 'business',
            'merchant_name' => 'Unauthorized Name',
            'merchant_slug' => 'unauthorized-slug',
        ])
        ->assertForbidden();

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
