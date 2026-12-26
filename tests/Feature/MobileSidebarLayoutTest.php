<?php

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin layout renders mobile sidebar controls and scripts', function () {
    $ownerRole = new Role;
    $ownerRole->id = 2;
    $ownerRole->name = 'Owner';
    $ownerRole->save();

    $owner = new User;
    $owner->name = 'Owner Mobile';
    $owner->email = 'owner-mobile@example.test';
    $owner->password = 'password';
    $owner->role_id = $ownerRole->id;
    $owner->save();

    $tenant = new Tenant;
    $tenant->name = 'Mobile Tenant';
    $tenant->user_id = $owner->id;
    $tenant->save();

    $this->actingAs($owner, 'web')
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('id="sidebarToggle"', false)
        ->assertSee('id="sidebarOverlay"', false)
        ->assertSee('id="sidebar"', false)
        ->assertSee('id="sidebarClose"', false)
        ->assertSee('aria-controls="sidebar"', false)
        ->assertSee('aria-expanded="false"', false);
});

test('mobile sidebar stacks above overlay and stays interactive when open', function () {
    $css = file_get_contents(public_path('assets/css/core.css'));

    expect($css)->not->toBeFalse();

    preg_match('/\.sidebar-overlay\s*\{[^}]*z-index\s*:\s*(\d+)/s', $css, $overlayMatch);
    preg_match('/@media\s*\(\s*max-width\s*:\s*768px\s*\)\s*\{.*\.sidebar\s*\{[^}]*z-index\s*:\s*(\d+)/s', $css, $sidebarMatch);

    expect($overlayMatch)->toHaveKey(1)
        ->and($sidebarMatch)->toHaveKey(1)
        ->and((int) $sidebarMatch[1])->toBeGreaterThan((int) $overlayMatch[1]);

    expect($css)
        ->toMatch('/\.sidebar-overlay\s*\{[^}]*pointer-events\s*:\s*none/s')
        ->toMatch('/\.sidebar-overlay\.active\s*\{[^}]*pointer-events\s*:\s*auto/s')
        ->toMatch('/\.sidebar\.open\s*\{[^}]*transform\s*:\s*translateX\(0\)[^}]*pointer-events\s*:\s*auto/s');
});
