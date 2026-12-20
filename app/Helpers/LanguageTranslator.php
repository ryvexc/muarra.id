<?php

use App\Models\Setting;
use App\Models\Staff;
use App\Models\User;

if (! function_exists('lang')) {
    function lang(string $keyword, ?string $selectedLanguage = null): string
    {
        if ($selectedLanguage === null) {
            $selectedLanguage = 'id';

            if (app()->bound('request') && function_exists('currentUser')) {
                $request = request();

                if ($request->attributes->has('app_language')) {
                    $selectedLanguage = (string) $request->attributes->get('app_language');
                } else {
                    try {
                        $user = currentUser();

                        if ($user !== null) {
                            $tenantId = $user instanceof Staff ? $user->tenant_id : $user->tenant?->id;
                            $userId = $user instanceof User ? $user->id : null;
                            $saved = Setting::getValue('general.language', $tenantId, $userId, 'id');
                            $selectedLanguage = in_array($saved, ['id', 'en'], true) ? $saved : 'id';
                        }
                    } catch (Throwable) {
                        $selectedLanguage = 'id';
                    }

                    $request->attributes->set('app_language', $selectedLanguage);
                }
            }
        }

        $path = resource_path("lang/{$selectedLanguage}.json");

        if (! file_exists($path)) {
            return $keyword;
        }

        $translations = json_decode(file_get_contents($path), true);

        return $translations[$keyword] ?? $keyword;
    }
}
