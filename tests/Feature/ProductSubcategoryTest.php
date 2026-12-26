<?php

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function seedProductSubcategoryEnvironment(): array
{
    $ownerRole = new Role;
    $ownerRole->id = 2;
    $ownerRole->name = 'Owner';
    $ownerRole->save();

    $owner = new User;
    $owner->name = 'Owner Sub';
    $owner->email = 'subcategory-owner@example.test';
    $owner->password = 'password';
    $owner->role_id = $ownerRole->id;
    $owner->save();

    $otherOwner = new User;
    $otherOwner->name = 'Other Owner';
    $otherOwner->email = 'subcategory-other@example.test';
    $otherOwner->password = 'password';
    $otherOwner->role_id = $ownerRole->id;
    $otherOwner->save();

    $tenant = new Tenant;
    $tenant->name = 'Tenant Sub';
    $tenant->user_id = $owner->id;
    $tenant->save();

    $otherTenant = new Tenant;
    $otherTenant->name = 'Other Tenant Sub';
    $otherTenant->user_id = $otherOwner->id;
    $otherTenant->save();

    $drinks = new ProductCategory;
    $drinks->tenant_id = $tenant->id;
    $drinks->name = 'Drinks';
    $drinks->save();

    $foods = new ProductCategory;
    $foods->tenant_id = $tenant->id;
    $foods->name = 'Foods';
    $foods->save();

    $otherCategory = new ProductCategory;
    $otherCategory->tenant_id = $otherTenant->id;
    $otherCategory->name = 'Other Tenant Category';
    $otherCategory->save();

    $coffee = new ProductSubCategory;
    $coffee->tenant_id = $tenant->id;
    $coffee->product_category_id = $drinks->id;
    $coffee->name = 'Coffee';
    $coffee->save();

    $pastry = new ProductSubCategory;
    $pastry->tenant_id = $tenant->id;
    $pastry->product_category_id = $foods->id;
    $pastry->name = 'Pastry';
    $pastry->save();

    $otherSubcategory = new ProductSubCategory;
    $otherSubcategory->tenant_id = $otherTenant->id;
    $otherSubcategory->product_category_id = $otherCategory->id;
    $otherSubcategory->name = 'Other Sub';
    $otherSubcategory->save();

    return compact('owner', 'tenant', 'drinks', 'foods', 'coffee', 'pastry', 'otherCategory', 'otherSubcategory');
}

test('product create and edit forms render category-linked subcategories scoped to tenant', function () {
    $env = seedProductSubcategoryEnvironment();

    $this->actingAs($env['owner'], 'web')
        ->get(route('product.create'))
        ->assertOk()
        ->assertSee('data-category-id="'.$env['drinks']->id.'"', false)
        ->assertSee('data-category-id="'.$env['foods']->id.'"', false)
        ->assertDontSee('Other Tenant Category')
        ->assertDontSee('Other Sub');

    $product = new Product;
    $product->tenant_id = $env['tenant']->id;
    $product->name = 'Latte';
    $product->product_category_id = $env['drinks']->id;
    $product->product_subcategory_id = $env['coffee']->id;
    $product->harga_jual = 25000;
    $product->harga_modal = 12000;
    $product->save();

    $this->actingAs($env['owner'], 'web')
        ->get(route('product.edit.form', ['id' => $product->id]))
        ->assertOk()
        ->assertSee('data-category-id="'.$env['drinks']->id.'"', false)
        ->assertSee('data-category-id="'.$env['foods']->id.'"', false)
        ->assertDontSee('Other Tenant Category')
        ->assertDontSee('Other Sub');
});

test('creating or editing a product rejects a subcategory from another category or tenant', function () {
    $env = seedProductSubcategoryEnvironment();

    $this->actingAs($env['owner'], 'web')
        ->post(route('product.post'), [
            'name' => 'Mismatched Product',
            'product_category_id' => $env['drinks']->id,
            'product_subcategory_id' => $env['pastry']->id,
            'harga_jual' => '20.000',
            'harga_modal' => '10.000',
        ])
        ->assertSessionHasErrors('product_subcategory_id');

    $this->actingAs($env['owner'], 'web')
        ->post(route('product.post'), [
            'name' => 'Cross Tenant Product',
            'product_category_id' => $env['drinks']->id,
            'product_subcategory_id' => $env['otherSubcategory']->id,
            'harga_jual' => '20.000',
            'harga_modal' => '10.000',
        ])
        ->assertSessionHasErrors('product_subcategory_id');

    $this->actingAs($env['owner'], 'web')
        ->post(route('product.post'), [
            'name' => 'Valid Coffee',
            'product_category_id' => $env['drinks']->id,
            'product_subcategory_id' => $env['coffee']->id,
            'harga_jual' => '20.000',
            'harga_modal' => '10.000',
        ])
        ->assertRedirect(route('product.index'));

    $product = Product::query()->where('name', 'Valid Coffee')->firstOrFail();

    $this->actingAs($env['owner'], 'web')
        ->put(route('product.edit', ['id' => $product->id]), [
            'name' => 'Valid Coffee',
            'product_category_id' => $env['foods']->id,
            'product_subcategory_id' => $env['coffee']->id,
            'harga_jual' => '20.000',
            'harga_modal' => '10.000',
        ])
        ->assertSessionHasErrors('product_subcategory_id');

    $this->actingAs($env['owner'], 'web')
        ->put(route('product.edit', ['id' => $product->id]), [
            'name' => 'Valid Croissant',
            'product_category_id' => $env['foods']->id,
            'product_subcategory_id' => $env['pastry']->id,
            'harga_jual' => '22.000',
            'harga_modal' => '11.000',
        ])
        ->assertRedirect(route('product.index'));

    expect($product->fresh()->product_category_id)->toBe($env['foods']->id)
        ->and($product->fresh()->product_subcategory_id)->toBe($env['pastry']->id);
});
