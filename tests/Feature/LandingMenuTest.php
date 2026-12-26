<?php

use App\Models\Discount;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function seedLandingMenuEnvironment(): array
{
    $ownerRole = new Role;
    $ownerRole->id = 2;
    $ownerRole->name = 'Owner';
    $ownerRole->save();

    $owner = new User;
    $owner->name = 'Owner Menu';
    $owner->email = 'menu-owner@example.test';
    $owner->password = 'password';
    $owner->role_id = $ownerRole->id;
    $owner->save();

    $otherOwner = new User;
    $otherOwner->name = 'Other Owner Menu';
    $otherOwner->email = 'menu-other@example.test';
    $otherOwner->password = 'password';
    $otherOwner->role_id = $ownerRole->id;
    $otherOwner->save();

    $tenant = new Tenant;
    $tenant->name = 'Kopi Nusantara';
    $tenant->slug = 'kopi-nusantara';
    $tenant->user_id = $owner->id;
    $tenant->save();

    $otherTenant = new Tenant;
    $otherTenant->name = 'Toko Sebelah';
    $otherTenant->slug = 'toko-sebelah';
    $otherTenant->user_id = $otherOwner->id;
    $otherTenant->save();

    $category = new ProductCategory;
    $category->tenant_id = $tenant->id;
    $category->name = 'Beverages';
    $category->save();

    $otherCategory = new ProductCategory;
    $otherCategory->tenant_id = $otherTenant->id;
    $otherCategory->name = 'Other Beverages';
    $otherCategory->save();

    return compact('tenant', 'otherTenant', 'category', 'otherCategory');
}

test('tenant menu page renders all active products using the same card layout and excludes deleted or foreign products', function () {
    $env = seedLandingMenuEnvironment();

    $activeWithImage = new Product;
    $activeWithImage->tenant_id = $env['tenant']->id;
    $activeWithImage->name = 'V60 Pour Over';
    $activeWithImage->image_path = 'products/'.$env['tenant']->id.'/v60.jpg';
    $activeWithImage->product_category_id = $env['category']->id;
    $activeWithImage->harga_jual = 28000;
    $activeWithImage->harga_modal = 12000;
    $activeWithImage->save();

    $activeWithoutImage = new Product;
    $activeWithoutImage->tenant_id = $env['tenant']->id;
    $activeWithoutImage->name = 'Americano';
    $activeWithoutImage->image_path = null;
    $activeWithoutImage->product_category_id = $env['category']->id;
    $activeWithoutImage->harga_jual = 20000;
    $activeWithoutImage->harga_modal = 8000;
    $activeWithoutImage->save();

    $deletedProduct = new Product;
    $deletedProduct->tenant_id = $env['tenant']->id;
    $deletedProduct->name = 'Deleted Latte';
    $deletedProduct->product_category_id = $env['category']->id;
    $deletedProduct->harga_jual = 25000;
    $deletedProduct->harga_modal = 10000;
    $deletedProduct->deleted_at = now();
    $deletedProduct->save();

    $otherTenantProduct = new Product;
    $otherTenantProduct->tenant_id = $env['otherTenant']->id;
    $otherTenantProduct->name = 'Foreign Matcha';
    $otherTenantProduct->product_category_id = $env['otherCategory']->id;
    $otherTenantProduct->harga_jual = 30000;
    $otherTenantProduct->harga_modal = 15000;
    $otherTenantProduct->save();

    $this->get('http://kopi-nusantara.ryve.org/menu')
        ->assertOk()
        ->assertSee('<header', false)
        ->assertSee('All Categories')
        ->assertSee('type="checkbox" name="promo"', false)
        ->assertSee('type="checkbox" name="new"', false)
        ->assertSee('Promo')
        ->assertSee('New Menu')
        ->assertSee('V60 Pour Over')
        ->assertSee('<img src="'.asset('storage/'.$activeWithImage->image_path).'" alt="V60 Pour Over" loading="lazy">', false)
        ->assertSee('Americano')
        ->assertSee('<svg viewBox="0 0 64 64" aria-hidden="true">', false)
        ->assertDontSee('<footer', false)
        ->assertDontSee('<h2>Menu</h2>', false)
        ->assertDontSee('Semua produk dari', false)
        ->assertDontSee('Tambah')
        ->assertDontSee('Deleted Latte')
        ->assertDontSee('Foreign Matcha');

    $this->get('http://kopi-nusantara.ryve.org/')
        ->assertOk()
        ->assertSee(route('landing.menu', ['tenant' => 'kopi-nusantara']), false)
        ->assertSee('V60 Pour Over')
        ->assertSee('data-add="'.$activeWithImage->id.'"', false)
        ->assertSee('Americano')
        ->assertDontSee('Deleted Latte')
        ->assertDontSee('Foreign Matcha');
});

test('tenant menu page shows empty state when no active products exist', function () {
    $env = seedLandingMenuEnvironment();

    $this->get('http://kopi-nusantara.ryve.org/menu')
        ->assertOk()
        ->assertSee('Belum ada produk.');
});

test('tenant menu page supports category, promo, and new menu sorting', function () {
    $env = seedLandingMenuEnvironment();

    $bakery = new ProductCategory;
    $bakery->tenant_id = $env['tenant']->id;
    $bakery->name = 'Bakery';
    $bakery->save();

    $newDrink = new Product;
    $newDrink->tenant_id = $env['tenant']->id;
    $newDrink->name = 'Matcha Tonic';
    $newDrink->product_category_id = $env['category']->id;
    $newDrink->harga_jual = 26000;
    $newDrink->harga_modal = 12000;
    $newDrink->created_at = now()->subDays(2);
    $newDrink->updated_at = now()->subDays(2);
    $newDrink->save();

    $oldBakery = new Product;
    $oldBakery->tenant_id = $env['tenant']->id;
    $oldBakery->name = 'Butter Croissant';
    $oldBakery->product_category_id = $bakery->id;
    $oldBakery->harga_jual = 22000;
    $oldBakery->harga_modal = 10000;
    $oldBakery->created_at = now()->subDays(10);
    $oldBakery->updated_at = now()->subDays(10);
    $oldBakery->save();

    $deletedNew = new Product;
    $deletedNew->tenant_id = $env['tenant']->id;
    $deletedNew->name = 'Deleted New Drink';
    $deletedNew->product_category_id = $env['category']->id;
    $deletedNew->harga_jual = 18000;
    $deletedNew->harga_modal = 9000;
    $deletedNew->created_at = now()->subDay();
    $deletedNew->deleted_at = now();
    $deletedNew->save();

    $activePromo = new Discount;
    $activePromo->tenant_id = $env['tenant']->id;
    $activePromo->name = 'HEMAT20';
    $activePromo->value = 20;
    $activePromo->type = 'percentage';
    $activePromo->description = 'Diskon akhir tahun';
    $activePromo->expiry_date = now()->addDays(5);
    $activePromo->save();

    $expiredPromo = new Discount;
    $expiredPromo->tenant_id = $env['tenant']->id;
    $expiredPromo->name = 'EXPIRED10';
    $expiredPromo->value = 10;
    $expiredPromo->type = 'percentage';
    $expiredPromo->expiry_date = now()->subDay();
    $expiredPromo->save();

    $otherTenantPromo = new Discount;
    $otherTenantPromo->tenant_id = $env['otherTenant']->id;
    $otherTenantPromo->name = 'OTHERPROMO';
    $otherTenantPromo->value = 5000;
    $otherTenantPromo->type = 'amount';
    $otherTenantPromo->save();

    $this->get('http://kopi-nusantara.ryve.org/menu?category_id='.$bakery->id)
        ->assertOk()
        ->assertSee('Butter Croissant')
        ->assertDontSee('Matcha Tonic');

    $this->get('http://kopi-nusantara.ryve.org/menu?new=1')
        ->assertOk()
        ->assertSee('Matcha Tonic')
        ->assertDontSee('Butter Croissant')
        ->assertDontSee('Deleted New Drink');

    $this->get('http://kopi-nusantara.ryve.org/menu?category_id='.$bakery->id.'&new=1')
        ->assertOk()
        ->assertSee('Belum ada menu baru dalam 1 minggu terakhir.')
        ->assertDontSee('Butter Croissant')
        ->assertDontSee('Matcha Tonic');

    $this->get('http://kopi-nusantara.ryve.org/menu?promo=1')
        ->assertOk()
        ->assertSee('HEMAT20')
        ->assertSee('20% OFF')
        ->assertSee('Belum ada menu promo.')
        ->assertDontSee('EXPIRED10')
        ->assertDontSee('OTHERPROMO')
        ->assertDontSee('Butter Croissant');
});
