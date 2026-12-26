<?php

use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Role;
use App\Models\Staff;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function seedProductImageEnvironment(): array
{
    $ownerRole = new Role;
    $ownerRole->id = 2;
    $ownerRole->name = 'Owner';
    $ownerRole->save();

    $cashierRole = new Role;
    $cashierRole->id = 4;
    $cashierRole->name = 'Cashier';
    $cashierRole->save();

    $owner = new User;
    $owner->name = 'Owner One';
    $owner->email = 'product-owner1@example.test';
    $owner->password = 'password';
    $owner->role_id = $ownerRole->id;
    $owner->save();

    $otherOwner = new User;
    $otherOwner->name = 'Owner Two';
    $otherOwner->email = 'product-owner2@example.test';
    $otherOwner->password = 'password';
    $otherOwner->role_id = $ownerRole->id;
    $otherOwner->save();

    $tenant = new Tenant;
    $tenant->name = 'Tenant One';
    $tenant->user_id = $owner->id;
    $tenant->save();

    $otherTenant = new Tenant;
    $otherTenant->name = 'Tenant Two';
    $otherTenant->user_id = $otherOwner->id;
    $otherTenant->save();

    $branch = new Branch;
    $branch->tenant_id = $tenant->id;
    $branch->name = 'Main Branch';
    $branch->address = 'Main Address';
    $branch->save();

    $cashier = Staff::create([
        'name' => 'Cashier One',
        'email' => 'product-cashier@example.test',
        'password' => 'password',
        'tenant_id' => $tenant->id,
        'branch_id' => $branch->id,
        'role_id' => $cashierRole->id,
    ]);

    $category = new ProductCategory;
    $category->tenant_id = $tenant->id;
    $category->name = 'Drinks';
    $category->save();

    return compact('owner', 'otherOwner', 'tenant', 'otherTenant', 'category', 'cashier');
}

test('owner can create a product with an image and view it in index and api', function () {
    Storage::fake('public');
    $env = seedProductImageEnvironment();

    $file = UploadedFile::fake()->image('coffee.jpg', 400, 400);

    $this->actingAs($env['owner'], 'web')
        ->post(route('product.post'), [
            'name' => 'Iced Coffee',
            'product_category_id' => $env['category']->id,
            'harga_jual' => '20.000',
            'harga_modal' => '10.000',
            'image' => $file,
        ])
        ->assertRedirect(route('product.index'));

    $product = Product::query()->where('name', 'Iced Coffee')->firstOrFail();

    expect($product->image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($product->image_path);

    $this->actingAs($env['owner'], 'web')
        ->get(route('product.index'))
        ->assertOk()
        ->assertSee($product->image_path);

    Sanctum::actingAs($env['cashier']);

    $this->getJson('/api/v1/products')
        ->assertOk()
        ->assertJsonPath('data.0.image_path', $product->image_path)
        ->assertJsonPath('data.0.image_url', asset('storage/'.$product->image_path));
});

test('owner can create a product without an image and rejects invalid image uploads', function () {
    Storage::fake('public');
    $env = seedProductImageEnvironment();

    $this->actingAs($env['owner'], 'web')
        ->post(route('product.post'), [
            'name' => 'Plain Tea',
            'product_category_id' => $env['category']->id,
            'harga_jual' => '10.000',
            'harga_modal' => '4.000',
        ])
        ->assertRedirect(route('product.index'));

    $product = Product::query()->where('name', 'Plain Tea')->firstOrFail();
    expect($product->image_path)->toBeNull()
        ->and($product->image_url)->toBeNull();

    $badFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

    $this->actingAs($env['owner'], 'web')
        ->post(route('product.post'), [
            'name' => 'Invalid Upload Product',
            'product_category_id' => $env['category']->id,
            'harga_jual' => '15.000',
            'harga_modal' => '7.000',
            'image' => $badFile,
        ])
        ->assertSessionHasErrors('image');

    expect(Product::query()->where('name', 'Invalid Upload Product')->exists())->toBeFalse();
});

test('owner can replace and remove a product image on edit and other tenants cannot edit it', function () {
    Storage::fake('public');
    $env = seedProductImageEnvironment();

    $initialFile = UploadedFile::fake()->image('old.png', 300, 300);
    $initialPath = $initialFile->store("products/{$env['tenant']->id}", 'public');

    $product = new Product;
    $product->tenant_id = $env['tenant']->id;
    $product->name = 'Matcha Latte';
    $product->image_path = $initialPath;
    $product->product_category_id = $env['category']->id;
    $product->harga_jual = 25000;
    $product->harga_modal = 12000;
    $product->save();

    $this->actingAs($env['otherOwner'], 'web')
        ->get(route('product.edit.form', ['id' => $product->id]))
        ->assertNotFound();

    $replacementFile = UploadedFile::fake()->image('new.webp', 300, 300);

    $this->actingAs($env['owner'], 'web')
        ->put(route('product.edit', ['id' => $product->id]), [
            'name' => 'Matcha Latte',
            'product_category_id' => $env['category']->id,
            'harga_jual' => '25.000',
            'harga_modal' => '12.000',
            'image' => $replacementFile,
        ])
        ->assertRedirect(route('product.index'));

    $product->refresh();
    $newPath = $product->image_path;

    expect($newPath)->not->toBeNull()
        ->and($newPath)->not->toBe($initialPath);
    Storage::disk('public')->assertMissing($initialPath);
    Storage::disk('public')->assertExists($newPath);

    $this->actingAs($env['owner'], 'web')
        ->put(route('product.edit', ['id' => $product->id]), [
            'name' => 'Matcha Latte',
            'product_category_id' => $env['category']->id,
            'harga_jual' => '25.000',
            'harga_modal' => '12.000',
            'remove_image' => '1',
        ])
        ->assertRedirect(route('product.index'));

    $product->refresh();
    expect($product->image_path)->toBeNull();
    Storage::disk('public')->assertMissing($newPath);
});

test('landing page displays product image when available, fallback svg when missing, and skips deleted products', function () {
    $env = seedProductImageEnvironment();
    $env['tenant']->slug = 'tenant-one';
    $env['tenant']->save();

    $withImage = new Product;
    $withImage->tenant_id = $env['tenant']->id;
    $withImage->name = 'Espresso Shot';
    $withImage->image_path = 'products/'.$env['tenant']->id.'/espresso.jpg';
    $withImage->product_category_id = $env['category']->id;
    $withImage->harga_jual = 18000;
    $withImage->harga_modal = 8000;
    $withImage->save();

    $withoutImage = new Product;
    $withoutImage->tenant_id = $env['tenant']->id;
    $withoutImage->name = 'Mineral Water';
    $withoutImage->image_path = null;
    $withoutImage->product_category_id = $env['category']->id;
    $withoutImage->harga_jual = 8000;
    $withoutImage->harga_modal = 3000;
    $withoutImage->save();

    $deleted = new Product;
    $deleted->tenant_id = $env['tenant']->id;
    $deleted->name = 'Archived Drink';
    $deleted->image_path = 'products/'.$env['tenant']->id.'/archived.jpg';
    $deleted->product_category_id = $env['category']->id;
    $deleted->harga_jual = 15000;
    $deleted->harga_modal = 7000;
    $deleted->deleted_at = now();
    $deleted->save();

    $this->get('http://tenant-one.ryve.org/')
        ->assertOk()
        ->assertSee('<img src="'.asset('storage/'.$withImage->image_path).'" alt="Espresso Shot" loading="lazy">', false)
        ->assertSee('Mineral Water')
        ->assertSee('<svg viewBox="0 0 64 64" aria-hidden="true">', false)
        ->assertDontSee('Archived Drink');
});
