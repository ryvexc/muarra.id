<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\ShiftUpload;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    /**
     * Build the base query scoped to the authenticated user's tenant and branch.
     *
     * @return Builder<ShiftUpload>
     */
    private function scopedShifts(Staff|User $user): Builder
    {
        $tenantId = $user instanceof Staff ? $user->tenant_id : $user->tenant?->id;

        $query = ShiftUpload::query();

        if ($tenantId === null) {
            return $query->whereRaw('1 = 0');
        }

        $query->where('tenant_id', $tenantId);

        if ($user instanceof Staff && $user->role_id === 3 && $user->branch_id !== null) {
            $query->where('branch_id', $user->branch_id);
        }

        return $query;
    }

    /**
     * Build a filtered shift upload query for the index table.
     *
     * @return Builder<ShiftUpload>
     */
    private function filteredShifts(Request $request, Staff|User $user): Builder
    {
        $query = $this->scopedShifts($user)
            ->with([
                'branch',
                'cashier',
                'orders' => fn ($orderQuery) => $orderQuery->latest(),
            ])
            ->withCount('orders')
            ->latest();

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('cashier_id')) {
            $query->where('cashier_id', $request->cashier_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'open') {
                $query->whereColumn('created_at', 'updated_at');
            } elseif ($request->status === 'closed') {
                $query->whereColumn('created_at', '!=', 'updated_at');
            }
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        return $query;
    }

    public function index(Request $request): View
    {
        $user = currentUser();
        $shiftsQuery = $this->filteredShifts($request, $user);

        if ($request->filled('per_page')) {
            $perPage = $request->per_page === 'All'
                ? max(1, (clone $shiftsQuery)->count())
                : (int) $request->per_page;

            $shifts = $shiftsQuery->paginate(max(1, $perPage))->withQueryString();
        } else {
            $shifts = $shiftsQuery->paginate(10)->withQueryString();
        }

        $tenantId = $user instanceof Staff ? $user->tenant_id : $user->tenant?->id;

        $branchesQuery = Branch::query()->where('tenant_id', $tenantId);
        $cashiersQuery = Staff::query()->where('tenant_id', $tenantId)->where('role_id', 4);

        if ($user instanceof Staff && $user->role_id === 3 && $user->branch_id !== null) {
            $branchesQuery->where('id', $user->branch_id);
            $cashiersQuery->where('branch_id', $user->branch_id);
        }

        return view('page.shift.index', [
            'shifts' => $shifts,
            'branches' => $branchesQuery->get(),
            'cashiers' => $cashiersQuery->get(),
        ]);
    }

    public function view(string $id): View
    {
        $user = currentUser();

        $shift = $this->scopedShifts($user)
            ->with([
                'branch',
                'cashier',
                'orders' => fn ($orderQuery) => $orderQuery
                    ->with(['cashier', 'discount', 'orderItems.product'])
                    ->latest(),
            ])
            ->findOrFail($id);

        $paidOrders = $shift->orders->where('payment_status', 'paid');

        $summary = [
            'total_orders' => $shift->orders->count(),
            'paid_orders' => $paidOrders->count(),
            'pending_orders' => $shift->orders->where('payment_status', 'pending')->count(),
            'cancelled_orders' => $shift->orders->where('payment_status', 'cancelled')->count(),
            'total_sales' => $paidOrders->sum('total'),
            'cash_total' => $paidOrders->where('payment_type', 'cash')->sum('total'),
            'card_total' => $paidOrders->where('payment_type', 'card')->sum('total'),
            'qris_total' => $paidOrders->where('payment_type', 'qris')->sum('total'),
        ];

        return view('page.shift.view', [
            'shift' => $shift,
            'summary' => $summary,
        ]);
    }
}
