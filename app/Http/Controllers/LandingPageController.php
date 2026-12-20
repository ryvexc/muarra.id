<?php

namespace App\Http\Controllers;

use App\Models\Product;

class LandingPageController extends Controller
{
    public function index()
    {
        $tenant = app('currentTenant');

        $settings = $tenant->landingPageSettings;

        $products = Product::where('tenant_id', $tenant->id)
            ->get();

        return view('page.landing.index', compact(
            'tenant',
            'settings',
            'products'
        ));
    }
}
