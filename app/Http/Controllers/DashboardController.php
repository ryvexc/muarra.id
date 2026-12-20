<?php

namespace App\Http\Controllers;

use App\Models\AbsensiStaff;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = currentUser();

        $tenantId = $user instanceof Staff ? $user->tenant_id : $user?->tenant?->id;
        $branchId = $user instanceof Staff ? $user->branch_id : null;

        $scopeOrders = function ($query) use ($tenantId, $branchId) {
            if ($tenantId !== null) {
                $query->where('tenant_id', $tenantId);
            }

            if ($branchId !== null) {
                $query->where('branch_id', $branchId);
            }

            return $query;
        };

        $dateRange = $this->resolveDateRange($request);
        $period = $dateRange['period'];
        $start = $dateRange['start'];
        $end = $dateRange['end'];
        $previousStart = $dateRange['previous_start'];
        $previousEnd = $dateRange['previous_end'];
        $chartStart = $dateRange['chart_start'];
        $chartEnd = $dateRange['chart_end'];
        $chartGroup = $dateRange['chart_group'];
        $periodLabel = $dateRange['period_label'];
        $chartPeriodLabel = $dateRange['chart_period_label'];
        $chartSubtitle = $dateRange['chart_subtitle'];
        $startDateInput = $dateRange['start_date_input'];
        $endDateInput = $dateRange['end_date_input'];

        $currentOrders = $scopeOrders(
            Order::query()->where('payment_status', 'paid')
        )->whereBetween('created_at', [$start, $end]);

        $previousOrders = $scopeOrders(
            Order::query()->where('payment_status', 'paid')
        )->whereBetween('created_at', [$previousStart, $previousEnd]);

        $totalGrossRevenue = (clone $currentOrders)->sum('total');
        $previousGrossRevenue = (clone $previousOrders)->sum('total');

        $totalTransactions = (clone $currentOrders)->count();
        $previousTransactions = (clone $previousOrders)->count();

        $grossProfitQuery = function (Carbon $rangeStart, Carbon $rangeEnd) use ($tenantId, $branchId): float {
            $query = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->join('products', 'products.id', '=', 'order_items.product_id')
                ->where('orders.payment_status', 'paid')
                ->whereBetween('orders.created_at', [$rangeStart, $rangeEnd]);

            if ($tenantId !== null) {
                $query->where('orders.tenant_id', $tenantId);
            }

            if ($branchId !== null) {
                $query->where('orders.branch_id', $branchId);
            }

            return (float) $query->sum(
                DB::raw('(order_items.total_price - (order_items.quantity * products.harga_modal))')
            );
        };

        $totalRevenue = $grossProfitQuery($start, $end);
        $previousRevenue = $grossProfitQuery($previousStart, $previousEnd);

        $percentageChange = function (float|int $current, float|int $previous): float {
            if ($previous == 0) {
                return $current > 0 ? 100 : 0;
            }

            return round((($current - $previous) / $previous) * 100, 1);
        };

        $revenueChange = $percentageChange($totalRevenue, $previousRevenue);
        $grossRevenueChange = $percentageChange($totalGrossRevenue, $previousGrossRevenue);
        $transactionChange = $percentageChange($totalTransactions, $previousTransactions);

        $attendanceTable = (new AbsensiStaff)->getTable();
        $staffTable = (new Staff)->getTable();

        $activeCashiersQuery = DB::table($attendanceTable.' as attendance')
            ->join($staffTable.' as staff', 'staff.id', '=', 'attendance.staff_id')
            ->where('attendance.created_at', '>=', now()->subHours(8));

        if ($tenantId !== null) {
            $activeCashiersQuery->where('staff.tenant_id', $tenantId);
        }

        if ($branchId !== null) {
            $activeCashiersQuery->where('staff.branch_id', $branchId);
        }

        $activeCashiers = $activeCashiersQuery
            ->distinct()
            ->count('attendance.staff_id');

        $dailyRevenue = $scopeOrders(
            Order::query()->where('payment_status', 'paid')
        )
            ->whereBetween('created_at', [$chartStart, $chartEnd])
            ->selectRaw('DATE(created_at) as date, SUM(total) as revenue')
            ->groupByRaw('DATE(created_at)')
            ->pluck('revenue', 'date');

        $revenueLabels = [];
        $revenueValues = [];

        if ($chartGroup === 'month') {
            $monthlyTotals = [];

            foreach ($dailyRevenue as $dateString => $revenue) {
                $monthKey = Carbon::parse($dateString)->format('Y-m');
                $monthlyTotals[$monthKey] = ($monthlyTotals[$monthKey] ?? 0) + (float) $revenue;
            }

            $cursor = $chartStart->copy()->startOfMonth();
            $endMonth = $chartEnd->copy()->startOfMonth();

            while ($cursor->lessThanOrEqualTo($endMonth)) {
                $key = $cursor->format('Y-m');
                $revenueLabels[] = $period === 'year' ? $cursor->format('M') : $cursor->format('M Y');
                $revenueValues[] = (float) ($monthlyTotals[$key] ?? 0);
                $cursor->addMonth();
            }
        } else {
            $cursor = $chartStart->copy()->startOfDay();
            $endDay = $chartEnd->copy()->startOfDay();

            while ($cursor->lessThanOrEqualTo($endDay)) {
                $key = $cursor->toDateString();
                $revenueLabels[] = match ($period) {
                    'today' => $cursor->format('D'),
                    'week' => $cursor->format('D, d'),
                    default => $cursor->format('d M'),
                };
                $revenueValues[] = (float) ($dailyRevenue[$key] ?? 0);
                $cursor->addDay();
            }
        }

        $paymentData = $scopeOrders(
            Order::query()->where('payment_status', 'paid')
        )
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('payment_type, COUNT(*) as total')
            ->groupBy('payment_type')
            ->pluck('total', 'payment_type');

        $paymentMethods = [
            'cash' => (int) ($paymentData['cash'] ?? 0),
            'card' => (int) ($paymentData['card'] ?? 0),
            'qris' => (int) ($paymentData['qris'] ?? 0),
        ];

        $paymentTotal = array_sum($paymentMethods);
        $paymentPercentages = [];

        foreach ($paymentMethods as $method => $count) {
            $paymentPercentages[$method] = $paymentTotal > 0
                ? round(($count / $paymentTotal) * 100)
                : 0;
        }

        $bestSellingProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.created_at', [$start, $end])
            ->when($tenantId !== null, fn ($query) => $query->where('orders.tenant_id', $tenantId))
            ->when($branchId !== null, fn ($query) => $query->where('orders.branch_id', $branchId))
            ->select(
                'products.id',
                'products.name',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.total_price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $lowStockQuery = Inventory::with(['ingredient', 'branch'])
            ->where('stock', '<', 5);

        if ($tenantId !== null) {
            $lowStockQuery->where('tenant_id', $tenantId);
        }

        if ($branchId !== null) {
            $lowStockQuery->where('branch_id', $branchId);
        }

        $lowStockItems = $lowStockQuery
            ->orderBy('stock')
            ->limit(10)
            ->get();

        $recentTransactions = $scopeOrders(
            Order::with('cashier')->where('payment_status', 'paid')
        )
            ->whereBetween('created_at', [$start, $end])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'period',
            'periodLabel',
            'chartPeriodLabel',
            'chartSubtitle',
            'startDateInput',
            'endDateInput',
            'totalRevenue',
            'totalGrossRevenue',
            'totalTransactions',
            'activeCashiers',
            'revenueChange',
            'grossRevenueChange',
            'transactionChange',
            'revenueLabels',
            'revenueValues',
            'paymentMethods',
            'paymentPercentages',
            'bestSellingProducts',
            'lowStockItems',
            'recentTransactions'
        ));
    }

    /**
     * Resolve the selected dashboard filter period into current, previous, and chart ranges.
     *
     * @return array{
     *     period: string,
     *     start: Carbon,
     *     end: Carbon,
     *     previous_start: Carbon,
     *     previous_end: Carbon,
     *     chart_start: Carbon,
     *     chart_end: Carbon,
     *     chart_group: string,
     *     period_label: string,
     *     chart_period_label: string,
     *     chart_subtitle: string,
     *     start_date_input: string,
     *     end_date_input: string
     * }
     */
    private function resolveDateRange(Request $request): array
    {
        $today = Carbon::today();
        $hasCustomDates = $request->filled('start_date') || $request->filled('end_date');

        if ($hasCustomDates) {
            $start = $this->parseDateOrFallback($request->string('start_date')->toString(), $today);
            $end = $this->parseDateOrFallback($request->string('end_date')->toString(), $start);

            if ($start->greaterThan($end)) {
                [$start, $end] = [$end, $start];
            }

            $start = $start->copy()->startOfDay();
            $end = $end->copy()->endOfDay();
            $days = $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay()) + 1;

            $previousEnd = $start->copy()->subSecond();
            $previousStart = $start->copy()->subDays($days)->startOfDay();

            $rangeLabel = $start->format('d M Y').' - '.$end->format('d M Y');

            return [
                'period' => 'custom',
                'start' => $start,
                'end' => $end,
                'previous_start' => $previousStart,
                'previous_end' => $previousEnd,
                'chart_start' => $start,
                'chart_end' => $end,
                'chart_group' => $days > 62 ? 'month' : 'day',
                'period_label' => $rangeLabel,
                'chart_period_label' => $rangeLabel,
                'chart_subtitle' => lang('Revenue performance for the selected date range'),
                'start_date_input' => $start->toDateString(),
                'end_date_input' => $end->toDateString(),
            ];
        }

        $period = $request->string('period')->toString();

        return match ($period) {
            'week' => [
                'period' => 'week',
                'start' => $today->copy()->startOfWeek()->startOfDay(),
                'end' => $today->copy()->endOfWeek()->endOfDay(),
                'previous_start' => $today->copy()->subWeek()->startOfWeek()->startOfDay(),
                'previous_end' => $today->copy()->subWeek()->endOfWeek()->endOfDay(),
                'chart_start' => $today->copy()->startOfWeek()->startOfDay(),
                'chart_end' => $today->copy()->endOfWeek()->endOfDay(),
                'chart_group' => 'day',
                'period_label' => lang('This Week'),
                'chart_period_label' => lang('This Week'),
                'chart_subtitle' => lang('Revenue performance for this week'),
                'start_date_input' => $today->copy()->startOfWeek()->toDateString(),
                'end_date_input' => $today->copy()->endOfWeek()->toDateString(),
            ],
            'month' => [
                'period' => 'month',
                'start' => $today->copy()->startOfMonth()->startOfDay(),
                'end' => $today->copy()->endOfMonth()->endOfDay(),
                'previous_start' => $today->copy()->subMonthNoOverflow()->startOfMonth()->startOfDay(),
                'previous_end' => $today->copy()->subMonthNoOverflow()->endOfMonth()->endOfDay(),
                'chart_start' => $today->copy()->startOfMonth()->startOfDay(),
                'chart_end' => $today->copy()->endOfMonth()->endOfDay(),
                'chart_group' => 'day',
                'period_label' => lang('This Month'),
                'chart_period_label' => lang('This Month'),
                'chart_subtitle' => lang('Revenue performance for this month'),
                'start_date_input' => $today->copy()->startOfMonth()->toDateString(),
                'end_date_input' => $today->copy()->endOfMonth()->toDateString(),
            ],
            'year' => [
                'period' => 'year',
                'start' => $today->copy()->startOfYear()->startOfDay(),
                'end' => $today->copy()->endOfYear()->endOfDay(),
                'previous_start' => $today->copy()->subYear()->startOfYear()->startOfDay(),
                'previous_end' => $today->copy()->subYear()->endOfYear()->endOfDay(),
                'chart_start' => $today->copy()->startOfYear()->startOfDay(),
                'chart_end' => $today->copy()->endOfYear()->endOfDay(),
                'chart_group' => 'month',
                'period_label' => lang('This Year'),
                'chart_period_label' => lang('This Year'),
                'chart_subtitle' => lang('Revenue performance for this year'),
                'start_date_input' => $today->copy()->startOfYear()->toDateString(),
                'end_date_input' => $today->copy()->endOfYear()->toDateString(),
            ],
            default => [
                'period' => 'today',
                'start' => $today->copy()->startOfDay(),
                'end' => $today->copy()->endOfDay(),
                'previous_start' => $today->copy()->subDay()->startOfDay(),
                'previous_end' => $today->copy()->subDay()->endOfDay(),
                'chart_start' => $today->copy()->subDays(6)->startOfDay(),
                'chart_end' => $today->copy()->endOfDay(),
                'chart_group' => 'day',
                'period_label' => lang('Today'),
                'chart_period_label' => lang('Last 7 Days'),
                'chart_subtitle' => lang('Revenue performance over the last 7 days'),
                'start_date_input' => $today->toDateString(),
                'end_date_input' => $today->toDateString(),
            ],
        };
    }

    private function parseDateOrFallback(?string $value, Carbon $fallback): Carbon
    {
        if ($value === null || trim($value) === '') {
            return $fallback->copy();
        }

        try {
            return Carbon::parse($value);
        } catch (Throwable) {
            return $fallback->copy();
        }
    }
}
