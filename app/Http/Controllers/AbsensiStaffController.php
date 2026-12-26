<?php

namespace App\Http\Controllers;

use App\Models\AbsensiStaff;
use App\Models\Branch;
use App\Models\Staff;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class AbsensiStaffController extends Controller
{
    private const ALLOWED_PER_PAGE = [10, 25, 50, 100];

    private function resolveTenantId(Staff|User $user): ?int
    {
        return $user instanceof Staff ? $user->tenant_id : $user->tenant?->id;
    }

    private function resolveBranchRestriction(Staff|User $user): ?int
    {
        return $user instanceof Staff ? $user->branch_id : null;
    }

    /**
     * @return Builder<Staff>
     */
    private function scopedStaff(Staff|User $user): Builder
    {
        $tenantId = $this->resolveTenantId($user);
        $query = Staff::query()->whereNull('deleted_at')->where('role_id', 4);

        if ($tenantId === null) {
            return $query->whereRaw('1 = 0');
        }

        $query->where('tenant_id', $tenantId);

        $branchId = $this->resolveBranchRestriction($user);
        if ($branchId !== null) {
            $query->where('branch_id', $branchId);
        }

        return $query;
    }

    /**
     * @return Builder<AbsensiStaff>
     */
    private function scopedLogs(Staff|User $user): Builder
    {
        $tenantId = $this->resolveTenantId($user);
        $query = AbsensiStaff::query();

        if ($tenantId === null) {
            return $query->whereRaw('1 = 0');
        }

        $query->where('tenant_id', $tenantId);

        $branchId = $this->resolveBranchRestriction($user);
        if ($branchId !== null) {
            $query->where('branch_id', $branchId);
        }

        return $query;
    }

    /**
     * @return Collection<int, Branch>
     */
    private function scopedBranches(Staff|User $user): Collection
    {
        $tenantId = $this->resolveTenantId($user);
        if ($tenantId === null) {
            return new Collection;
        }

        $query = Branch::query()
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at');

        $branchId = $this->resolveBranchRestriction($user);
        if ($branchId !== null) {
            $query->where('id', $branchId);
        }

        return $query->orderBy('name')->get();
    }

    private function parseDate(?string $value): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            $date = Carbon::createFromFormat('Y-m-d', $value, config('app.timezone'));
        } catch (\Throwable) {
            return null;
        }

        if ($date === false || $date->format('Y-m-d') !== $value) {
            return null;
        }

        return $date->startOfDay();
    }

    private function paginateQuery(Builder $query, Request $request): LengthAwarePaginator
    {
        $perPageParam = $request->input('per_page');

        if ($perPageParam === 'All') {
            $perPage = max(1, (clone $query)->count());
        } elseif (in_array((int) $perPageParam, self::ALLOWED_PER_PAGE, true)) {
            $perPage = (int) $perPageParam;
        } else {
            $perPage = 10;
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function index(Request $request): View
    {
        $user = currentUser();
        $selectedDate = $this->parseDate($request->query('date')) ?? Carbon::today(config('app.timezone'));
        $dayStart = $selectedDate->copy()->startOfDay();
        $dayEnd = $selectedDate->copy()->endOfDay();

        $baseQuery = $this->scopedStaff($user);

        if ($request->filled('assigned_in')) {
            $baseQuery->where('branch_id', $request->input('assigned_in'));
        } elseif ($request->filled('branch_id')) {
            $baseQuery->where('branch_id', $request->input('branch_id'));
        }

        $totalStaff = (clone $baseQuery)->count();
        $checkedInCount = (clone $baseQuery)
            ->whereHas('absensiLogs', fn (Builder $query) => $query->whereBetween('created_at', [$dayStart, $dayEnd]))
            ->count();
        $notCheckedInCount = max(0, $totalStaff - $checkedInCount);

        $summary = [
            'total_staff' => $totalStaff,
            'checked_in' => $checkedInCount,
            'not_checked_in' => $notCheckedInCount,
            'attendance_rate' => $totalStaff > 0 ? (int) round(($checkedInCount / $totalStaff) * 100) : 0,
        ];

        $staffQuery = (clone $baseQuery)
            ->with([
                'branch',
                'role',
                'absensiLogs' => fn ($query) => $query
                    ->whereBetween('created_at', [$dayStart, $dayEnd])
                    ->orderBy('created_at'),
            ])
            ->withCount([
                'absensiLogs as day_check_ins_count' => fn (Builder $query) => $query->whereBetween('created_at', [$dayStart, $dayEnd]),
            ])
            ->orderBy('name');

        $status = $request->query('status');
        if ($status === 'checked_in') {
            $staffQuery->whereHas('absensiLogs', fn (Builder $query) => $query->whereBetween('created_at', [$dayStart, $dayEnd]));
        } elseif ($status === 'not_checked_in') {
            $staffQuery->whereDoesntHave('absensiLogs', fn (Builder $query) => $query->whereBetween('created_at', [$dayStart, $dayEnd]));
        }

        $today = Carbon::today(config('app.timezone'));

        return view('page.staff.absensi.index', [
            'staffs' => $this->paginateQuery($staffQuery, $request),
            'branches' => $this->scopedBranches($user),
            'summary' => $summary,
            'selectedDate' => $selectedDate,
            'prevDate' => $selectedDate->copy()->subDay()->toDateString(),
            'nextDate' => $selectedDate->copy()->addDay()->toDateString(),
            'todayDate' => $today->toDateString(),
            'isToday' => $selectedDate->isSameDay($today),
        ]);
    }

    public function logs(Request $request): View
    {
        $user = currentUser();
        $startDate = $this->parseDate($request->query('start_date'));
        $endDate = $this->parseDate($request->query('end_date'));

        $baseQuery = $this->scopedLogs($user);

        if ($request->filled('assigned_in')) {
            $baseQuery->where('branch_id', $request->input('assigned_in'));
        } elseif ($request->filled('branch_id')) {
            $baseQuery->where('branch_id', $request->input('branch_id'));
        }

        if ($request->filled('staff_id')) {
            $baseQuery->where('staff_id', $request->input('staff_id'));
        }

        if ($startDate !== null) {
            $baseQuery->where('created_at', '>=', $startDate->copy()->startOfDay());
        }

        if ($endDate !== null) {
            $baseQuery->where('created_at', '<=', $endDate->copy()->endOfDay());
        }

        $summary = [
            'total_logs' => (clone $baseQuery)->count(),
            'unique_staff' => (clone $baseQuery)->distinct()->count('staff_id'),
            'days_recorded' => (clone $baseQuery)->selectRaw('COUNT(DISTINCT DATE(created_at)) as total')->value('total') ?? 0,
        ];

        $logsQuery = (clone $baseQuery)
            ->with(['staff.role', 'branch'])
            ->orderByDesc('created_at');

        $staffOptions = $this->scopedStaff($user)->orderBy('name')->get();

        return view('page.staff.absensi.logs', [
            'logs' => $this->paginateQuery($logsQuery, $request),
            'branches' => $this->scopedBranches($user),
            'staffOptions' => $staffOptions,
            'summary' => $summary,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }
}
