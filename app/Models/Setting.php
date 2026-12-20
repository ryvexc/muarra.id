<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'tenant_id', 'key', 'value'])]
class Setting extends Model
{
    /**
     * Retrieve all settings as a key-value map for the given tenant or user.
     *
     * @return array<string, string>
     */
    public static function mapFor(?int $tenantId, ?int $userId = null): array
    {
        $query = static::query();

        if ($tenantId !== null) {
            $query->where('tenant_id', $tenantId);
        } elseif ($userId !== null) {
            $query->whereNull('tenant_id')->where('user_id', $userId);
        } else {
            return [];
        }

        return $query->pluck('value', 'key')->toArray();
    }

    /**
     * Retrieve a single setting value with a default fallback.
     */
    public static function getValue(string $key, ?int $tenantId, ?int $userId = null, string $default = ''): string
    {
        $query = static::query()->where('key', $key);

        if ($tenantId !== null) {
            $query->where('tenant_id', $tenantId);
        } elseif ($userId !== null) {
            $query->whereNull('tenant_id')->where('user_id', $userId);
        } else {
            return $default;
        }

        $value = $query->value('value');

        return $value !== null ? (string) $value : $default;
    }

    /**
     * Create or update a setting value for the given tenant or user.
     */
    public static function setValue(string $key, string $value, ?int $tenantId, ?int $userId = null): self
    {
        $attributes = $tenantId !== null
            ? ['tenant_id' => $tenantId, 'key' => $key]
            : ['tenant_id' => null, 'user_id' => $userId, 'key' => $key];

        return static::query()->updateOrCreate(
            $attributes,
            [
                'value' => $value,
                'user_id' => $userId,
            ]
        );
    }
}
