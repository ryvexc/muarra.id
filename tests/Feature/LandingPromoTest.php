<?php

use App\Models\LandingPageSetting;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function seedLandingPromoEnvironment(): array
{
    $ownerRole = new Role;
    $ownerRole->id = 2;
    $ownerRole->name = 'Owner';
    $ownerRole->save();

    $owner = new User;
    $owner->name = 'Owner Promo';
    $owner->email = 'promo-owner@example.test';
    $owner->password = 'password';
    $owner->role_id = $ownerRole->id;
    $owner->save();

    $otherOwner = new User;
    $otherOwner->name = 'Other Owner Promo';
    $otherOwner->email = 'promo-other@example.test';
    $otherOwner->password = 'password';
    $otherOwner->role_id = $ownerRole->id;
    $otherOwner->save();

    $tenant = new Tenant;
    $tenant->name = 'Kopi Muarra';
    $tenant->slug = 'kopi-muarra';
    $tenant->user_id = $owner->id;
    $tenant->save();

    $otherTenant = new Tenant;
    $otherTenant->name = 'Kopi Tetangga';
    $otherTenant->slug = 'kopi-tetangga';
    $otherTenant->user_id = $otherOwner->id;
    $otherTenant->save();

    return compact('tenant', 'otherTenant');
}

test('tenant promo page renders banner slider scoped to the tenant', function () {
    $env = seedLandingPromoEnvironment();

    LandingPageSetting::create([
        'tenant_id' => $env['tenant']->id,
        'banner_path' => [
            'landing/banners/'.$env['tenant']->id.'/promo-1.jpg',
            'landing/banners/'.$env['tenant']->id.'/promo-2.png',
        ],
    ]);

    LandingPageSetting::create([
        'tenant_id' => $env['otherTenant']->id,
        'banner_path' => [
            'landing/banners/'.$env['otherTenant']->id.'/foreign-banner.jpg',
        ],
    ]);

    $this->get('http://kopi-muarra.ryve.org/promo')
        ->assertOk()
        ->assertSee('Promo')
        ->assertSee('id="promoSlider"', false)
        ->assertSee(asset('storage/landing/banners/'.$env['tenant']->id.'/promo-1.jpg'), false)
        ->assertSee(asset('storage/landing/banners/'.$env['tenant']->id.'/promo-2.png'), false)
        ->assertSee('id="promoPrev"', false)
        ->assertSee('id="promoNext"', false)
        ->assertSee('1 / 2')
        ->assertDontSee('foreign-banner.jpg');

    $this->get('http://kopi-muarra.ryve.org/')
        ->assertOk()
        ->assertSee(route('landing.promo', ['tenant' => 'kopi-muarra']), false);
});

test('tenant promo page omits slide navigation controls when only one banner exists', function () {
    $env = seedLandingPromoEnvironment();

    LandingPageSetting::create([
        'tenant_id' => $env['tenant']->id,
        'banner_path' => [
            'landing/banners/'.$env['tenant']->id.'/single-promo.jpg',
        ],
    ]);

    $this->get('http://kopi-muarra.ryve.org/promo')
        ->assertOk()
        ->assertSee('id="promoSlider"', false)
        ->assertSee(asset('storage/landing/banners/'.$env['tenant']->id.'/single-promo.jpg'), false)
        ->assertDontSee('id="promoPrev"', false)
        ->assertDontSee('id="promoNext"', false);
});

test('tenant promo page shows empty state when no banners are configured', function () {
    seedLandingPromoEnvironment();

    $this->get('http://kopi-muarra.ryve.org/promo')
        ->assertOk()
        ->assertSee('Belum ada banner promo.')
        ->assertDontSee('id="promoSlider"', false);
});

test('promo page returns 404 for unknown tenant slug', function () {
    $this->get('http://tidak-ada.ryve.org/promo')
        ->assertNotFound();
});
