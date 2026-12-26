<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSetting;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index(): View
    {
        $userdata = currentUser();
        $tenant = $userdata->tenant ?? null;
        $tenantId = $userdata instanceof Staff ? $userdata->tenant_id : $tenant?->id;
        $userId = $userdata instanceof User ? $userdata->id : null;

        $settings = Setting::mapFor($tenantId, $userId);
        $bannerImages = $tenant?->landingPageSettings?->banners() ?? [];

        return view('page.settings.index', [
            'userdata' => $userdata,
            'tenant' => $tenant,
            'settings' => $settings,
            'bannerImages' => $bannerImages,
        ]);
    }

    public function post(Request $request): RedirectResponse
    {
        $user = currentUser();
        $section = $request->string('section')->toString();

        return match ($section) {
            'general' => $this->saveGeneral($request, $user),
            'business' => $this->saveBusiness($request, $user),
            'receipt' => $this->saveReceipt($request, $user),
            'security' => $this->saveSecurity($request, $user),
            default => abort(422, 'Invalid settings section.'),
        };
    }

    private function saveGeneral(Request $request, Staff|User $user): RedirectResponse
    {
        $table = $user instanceof Staff ? 'staffs' : 'users';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique($table, 'email')->ignore($user->id)],
            'language' => ['required', Rule::in(['id', 'en'])],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        $tenantId = $user instanceof Staff ? $user->tenant_id : $user->tenant?->id;
        $userId = $user instanceof User ? $user->id : null;

        Setting::setValue('general.language', $validated['language'], $tenantId, $userId);

        return redirect()
            ->to(route('settings.index').'#general')
            ->with('success', lang('General settings saved successfully.', $validated['language']))
            ->with('settings_section', 'general');
    }

    private function saveBusiness(Request $request, Staff|User $user): RedirectResponse
    {
        $tenant = $this->resolveEditableTenant($user);
        abort_if($tenant === null || ! ($user instanceof User), 403);

        $validated = $request->validate([
            'merchant_name' => ['required', 'string', 'max:255'],
            'merchant_email' => ['nullable', 'email', 'max:255'],
            'merchant_phone_number' => ['nullable', 'string', 'max:50'],
            'merchant_slug' => [
                'required',
                'alpha_dash',
                'lowercase',
                Rule::unique('tenants', 'slug')->ignore($tenant->id),
            ],
            'merchant_address' => ['nullable', 'string', 'max:1000'],
        ]);

        $tenant->name = $validated['merchant_name'];
        $tenant->slug = $validated['merchant_slug'];
        $tenant->save();

        Setting::setValue('merchant.email', (string) ($validated['merchant_email'] ?? ''), $tenant->id, $user->id);
        Setting::setValue('merchant.phone_number', (string) ($validated['merchant_phone_number'] ?? ''), $tenant->id, $user->id);
        Setting::setValue('merchant.address', (string) ($validated['merchant_address'] ?? ''), $tenant->id, $user->id);

        return redirect()
            ->to(route('settings.index').'#business')
            ->with('success', lang('Merchant profile saved successfully.'))
            ->with('settings_section', 'business');
    }

    private function saveReceipt(Request $request, Staff|User $user): RedirectResponse
    {
        $tenant = $this->resolveEditableTenant($user);
        abort_if($tenant === null, 403);

        $validated = $request->validate([
            'receipt_size' => ['required', Rule::in(['58', '80'])],
            'receipt_footer' => ['nullable', 'string', 'max:255'],
        ]);

        $userId = $user instanceof User ? $user->id : null;

        Setting::setValue('receipt.size', $validated['receipt_size'], $tenant->id, $userId);
        Setting::setValue('receipt.footer', (string) ($validated['receipt_footer'] ?? ''), $tenant->id, $userId);
        Setting::setValue('receipt.show_business_address', $request->boolean('receipt_show_business_address') ? '1' : '0', $tenant->id, $userId);
        Setting::setValue('receipt.show_cashier_name', $request->boolean('receipt_show_cashier_name') ? '1' : '0', $tenant->id, $userId);

        return redirect()
            ->to(route('settings.index').'#receipt')
            ->with('success', lang('Receipt settings saved successfully.'))
            ->with('settings_section', 'receipt');
    }

    private function saveSecurity(Request $request, Staff|User $user): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return redirect()
                ->to(route('settings.index').'#security')
                ->withErrors(['current_password' => lang('Current password is incorrect.')])
                ->with('settings_section', 'security');
        }

        $user->password = $validated['new_password'];
        $user->save();

        return redirect()
            ->to(route('settings.index').'#security')
            ->with('success', lang('Password updated successfully.'))
            ->with('settings_section', 'security');
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $user = currentUser();
        $tenant = $this->resolveEditableTenant($user);
        abort_if($tenant === null || ! ($user instanceof User), 403);

        $request->validate([
            'banners' => ['required', 'array', 'min:1'],
            'banners.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $landingPageSetting = LandingPageSetting::query()->firstOrNew([
            'tenant_id' => $tenant->id,
        ]);

        $banners = $landingPageSetting->banners();
        $storedPaths = [];

        try {
            foreach ($request->file('banners', []) as $file) {
                $path = $file->store("landing/banners/{$tenant->id}", 'public');
                $storedPaths[] = $path;
                $banners[] = $path;
            }

            $landingPageSetting->banner_path = array_values($banners);
            $landingPageSetting->save();
        } catch (\Throwable $e) {
            if ($storedPaths !== []) {
                Storage::disk('public')->delete($storedPaths);
            }

            throw $e;
        }

        return redirect()
            ->to(route('settings.index').'#landing-page')
            ->with('success', lang('Banner images uploaded successfully.'))
            ->with('settings_section', 'landing-page');
    }

    public function deleteBanner(Request $request): RedirectResponse
    {
        $user = currentUser();
        $tenant = $this->resolveEditableTenant($user);
        abort_if($tenant === null || ! ($user instanceof User), 403);

        $validated = $request->validate([
            'banner_path' => ['required', 'string'],
        ]);

        $landingPageSetting = LandingPageSetting::query()
            ->where('tenant_id', $tenant->id)
            ->first();

        $banners = $landingPageSetting?->banners() ?? [];
        $targetPath = $validated['banner_path'];

        abort_if($landingPageSetting === null || ! in_array($targetPath, $banners, true), 404);

        $remaining = array_values(array_filter(
            $banners,
            fn (string $path): bool => $path !== $targetPath
        ));

        $landingPageSetting->banner_path = $remaining;
        $landingPageSetting->save();

        Storage::disk('public')->delete($targetPath);

        return redirect()
            ->to(route('settings.index').'#landing-page')
            ->with('success', lang('Banner image deleted successfully.'))
            ->with('settings_section', 'landing-page');
    }

    private function resolveEditableTenant(Staff|User $user): ?Tenant
    {
        return $user->tenant;
    }
}
