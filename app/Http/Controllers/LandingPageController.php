<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index(): View
    {
        $tenant = app('currentTenant');

        $settings = $tenant->landingPageSettings;

        $products = Product::where('tenant_id', $tenant->id)
            ->whereNull('deleted_at')
            ->get();

        return view('page.landing.index', compact(
            'tenant',
            'settings',
            'products'
        ));
    }

    public function menu(Request $request): View
    {
        $tenant = app('currentTenant');

        $settings = $tenant->landingPageSettings;

        $categoryId = $request->query('category_id');
        $filterPromo = $request->boolean('promo');
        $filterNew = $request->boolean('new');

        $categories = ProductCategory::query()
            ->where('tenant_id', $tenant->id)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        if (! $request->filled('category_id') || ! $categories->contains('id', (int) $categoryId)) {
            $categoryId = null;
        } else {
            $categoryId = (int) $categoryId;
        }

        $activePromos = collect();
        $emptyMessage = 'Belum ada produk.';

        $productsQuery = Product::query()
            ->where('products.tenant_id', $tenant->id)
            ->whereNull('products.deleted_at');

        if ($categoryId !== null) {
            $productsQuery->where('products.product_category_id', $categoryId);
        }

        if ($filterNew) {
            $productsQuery
                ->where('products.created_at', '>=', now()->subWeek())
                ->orderByDesc('products.created_at');
            $emptyMessage = 'Belum ada menu baru dalam 1 minggu terakhir.';
        }

        if ($filterPromo) {
            $activePromos = Discount::query()
                ->where('tenant_id', $tenant->id)
                ->whereNull('deleted_at')
                ->where(function ($query) {
                    $query->whereNull('expiry_date')
                        ->orWhere('expiry_date', '>', now());
                })
                ->orderByDesc('created_at')
                ->get();
            $products = collect();
            $emptyMessage = 'Belum ada menu promo.';
        } else {
            $products = $productsQuery->get();
        }

        return view('page.landing.menu', compact(
            'tenant',
            'settings',
            'products',
            'categories',
            'categoryId',
            'filterPromo',
            'filterNew',
            'activePromos',
            'emptyMessage'
        ));
    }

    public function promo(): View
    {
        $tenant = app('currentTenant');

        $settings = $tenant->landingPageSettings;
        $banners = $settings?->banners() ?? [];

        return view('page.landing.promo', compact(
            'tenant',
            'settings',
            'banners'
        ));
    }
}
