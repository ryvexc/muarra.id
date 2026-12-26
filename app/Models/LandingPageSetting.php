<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LandingPageSetting extends Model
{
    protected $table = 'landing_page_settings';

    protected $fillable = [
        'tenant_id',
        'logo',
        'banner_path',
        'primary_color',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'banner_path' => 'array',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Return banner paths as a clean indexed list of non-empty strings.
     *
     * @return list<string>
     */
    public function banners(): array
    {
        $raw = $this->banner_path;

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : ($raw !== '' ? [$raw] : []);
        }

        if (! is_array($raw)) {
            return [];
        }

        return array_values(array_filter(
            $raw,
            fn ($item): bool => is_string($item) && $item !== ''
        ));
    }
}
