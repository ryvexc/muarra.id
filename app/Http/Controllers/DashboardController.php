<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Staff;
use App\Models\Inventory;
use App\Models\AbsensiStaff;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = currentUser();

        $tenantId = $user?->tenant_id;
        $branchId = $user?->branch_id;

        $scopeOrders = function ($query) use ($tenantId, $branchId) {
            if ($tenantId !== null) {
                $query->where('tenant_id', $tenantId);
            }

            if ($branchId !== null) {
                $query->where('branch_id', $branchId);
            }

            return $query;
        };

        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $todayOrders = $scopeOrders(
            Order::query()->where('payment_status', 'paid')
        )->whereDate('created_at', $today);

        $yesterdayOrders = $scopeOrders(
            Order::query()->where('payment_status', 'paid')
        )->whereDate('created_at', $yesterday);

        $totalGrossRevenue = (clone $todayOrders)->sum('total');
        $previousGrossRevenue = (clone $yesterdayOrders)->sum('total');

        $totalTransactions = (clone $todayOrders)->count();
        $previousTransactions = (clone $yesterdayOrders)->count();

        $grossProfitQuery = function ($start, $end) use ($tenantId, $branchId) {
            $query = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->join('products', 'products.id', '=', 'order_items.product_id')
                ->where('orders.payment_status', 'paid')
                ->whereBetween('orders.created_at', [$start, $end]);

            if ($tenantId !== null) {
                $query->where('orders.tenant_id', $tenantId);
            }

            if ($branchId !== null) {
                $query->where('orders.branch_id', $branchId);
            }

            return $query->sum(
                DB::raw('(order_items.total_price - (order_items.quantity * products.harga_modal))')
            );
        };

        $totalRevenue = $grossProfitQuery(
            $today->copy()->startOfDay(),
            $today->copy()->endOfDay()
        );

        $previousRevenue = $grossProfitQuery(
            $yesterday->copy()->startOfDay(),
            $yesterday->copy()->endOfDay()
        );

        $percentageChange = function ($current, $previous) {
            if ($previous == 0) {
                return $current > 0 ? 100 : 0;
            }

            return round((($current - $previous) / $previous) * 100, 1);
        };

        $revenueChange = $percentageChange($totalRevenue, $previousRevenue);

        $grossRevenueChange = $percentageChange(
            $totalGrossRevenue,
            $previousGrossRevenue
        );

        $transactionChange = $percentageChange(
            $totalTransactions,
            $previousTransactions
        );

        $attendanceTable = (new AbsensiStaff())->getTable();
        $staffTable = (new Staff())->getTable();

        $activeCashiersQuery = DB::table($attendanceTable . ' as attendance')
            ->join($staffTable . ' as staff', 'staff.id', '=', 'attendance.staff_id')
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

        $chartStart = $today->copy()->subDays(6)->startOfDay();
        $chartEnd = $today->copy()->endOfDay();

        $revenueData = $scopeOrders(
            Order::query()->where('payment_status', 'paid')
        )
            ->whereBetween('created_at', [$chartStart, $chartEnd])
            ->selectRaw('DATE(created_at) as date, SUM(total) as revenue')
            ->groupByRaw('DATE(created_at)')
            ->pluck('revenue', 'date');

        $revenueLabels = [];
        $revenueValues = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $chartStart->copy()->addDays($i);
            $key = $date->toDateString();

            $revenueLabels[] = $date->format('D');
            $revenueValues[] = (float) ($revenueData[$key] ?? 0);
        }

        $paymentData = $scopeOrders(
            Order::query()->where('payment_status', 'paid')
        )
            ->whereDate('created_at', $today)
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
            ->whereBetween('orders.created_at', [$chartStart, $chartEnd])
            ->when($tenantId !== null, fn($query) => $query->where('orders.tenant_id', $tenantId))
            ->when($branchId !== null, fn($query) => $query->where('orders.branch_id', $branchId))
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
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', compact(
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
}
