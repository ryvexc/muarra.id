<?php

namespace App\Models;

use App\Traits\HasNormalizedId;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasNormalizedId;

    public const ID_PREFIX = "STK";
    public const ID_NUMBER_LENGTH = 3;

    protected $appends = ['normalized_id'];

    public function getNormalizedIdAttribute(): string
    {
        return $this->normalizedId();
    }

    public function supplies()
    {
        return $this->hasMany(Supply::class, "ingredient_id", "id");
    }

    public function unit_of_measurement()
    {
        return $this->belongsTo(Unit::class, "unit_of_measurement_id");
    }

    public function inventory()
    {
        return $this->hasMany(Inventory::class);
    }

    public function inventoryHistory()
    {
        return $this->hasMany(InventoryHistory::class);
    }

    public function getSupplyInAttribute(): int
    {
        $user = currentUser();

        return $this->supplies()
            ->where('tenant_id', $user->tenant_id)
            ->where('branch_id', $user->branch_id)
            ->whereNull('stock_report_id')
            ->sum('quantity');
    }

    public function getOutgoingStockAttribute(): int
    {
        $user = currentUser();

        return $this->inventoryHistory()
            ->where("tenant_id", $user->tenant_id)
            ->where("branch_id", $user->branch_id)
            ->where("type", "out")
            ->where("reference_type", "order")
            ->whereNull("stock_report_id")
            ->sum("quantity");
    }
}
