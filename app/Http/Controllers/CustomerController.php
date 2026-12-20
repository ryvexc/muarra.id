<?php

namespace App\Http\Controllers;

class CustomerController extends Controller
{
    public function signin()
    {
        $tenant = app('currentTenant');

        $settings = $tenant->landingPageSettings;

        return view('page.landing.auth.login.index', [
            'tenant' => $tenant,
        ]);
    }
}
