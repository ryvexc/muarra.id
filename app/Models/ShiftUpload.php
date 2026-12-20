<?php

namespace App\Models;

use App\Traits\HasNormalizedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class ShiftUpload extends Model
{
    use HasNormalizedId;

    public const ID_PREFIX = 'SHF';

    public const ID_NUMBER_LENGTH = 4;

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'cashier_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'shift_upload_id');
    }

    public function isOpen(): bool
    {
        if ($this->created_at === null || $this->updated_at === null) {
            return false;
        }

        return $this->created_at->equalTo($this->updated_at);
    }

    public function closeAndAttachOrders(): int
    {
        return DB::transaction(function (): int {
            $updatedOrders = Order::query()
                ->where('tenant_id', $this->tenant_id)
                ->where('branch_id', $this->branch_id)
                ->where('is_audited', false)
                ->update([
                    'shift_upload_id' => $this->id,
                    'is_audited' => true,
                ]);

            $closedAt = now();

            if ($this->created_at !== null && $this->created_at->format('Y-m-d H:i:s') === $closedAt->format('Y-m-d H:i:s')) {
                $closedAt = $closedAt->copy()->addSecond();
            }

            $this->updated_at = $closedAt;
            $this->timestamps = false;
            $this->save();
            $this->timestamps = true;

            return $updatedOrders;
        });
    }
}
