<?php

use App\Models\Branch;
use App\Models\Order;
use App\Models\Role;
use App\Models\Staff;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

afterEach(function (): void {
    Carbon::setTestNow();
});

function seedDashboardData(): array
{
    Carbon::setTestNow(Carbon::create(2026, 12, 19, 12, 0, 0));

    $ownerRole = new Role;
    $ownerRole->id = 2;
    $ownerRole->name = 'Owner';
    $ownerRole->save();

    $cashierRole = new Role;
    $cashierRole->id = 4;
    $cashierRole->name = 'Cashier';
    $cashierRole->save();

    $owner = new User;
    $owner->name = 'Owner Dash';
    $owner->email = 'owner-dash@example.test';
    $owner->password = 'password';
    $owner->role_id = $ownerRole->id;
    $owner->save();

    $otherOwner = new User;
    $otherOwner->name = 'Other Owner';
    $otherOwner->email = 'other-owner@example.test';
    $otherOwner->password = 'password';
    $otherOwner->role_id = $ownerRole->id;
    $otherOwner->save();

    $tenant = new Tenant;
    $tenant->name = 'Dash Tenant';
    $tenant->user_id = $owner->id;
    $tenant->save();

    $otherTenant = new Tenant;
    $otherTenant->name = 'Other Dash Tenant';
    $otherTenant->user_id = $otherOwner->id;
    $otherTenant->save();

    $branch = new Branch;
    $branch->tenant_id = $tenant->id;
    $branch->name = 'Main Branch';
    $branch->address = 'Main Street';
    $branch->save();

    $otherBranch = new Branch;
    $otherBranch->tenant_id = $otherTenant->id;
    $otherBranch->name = 'Other Branch';
    $otherBranch->address = 'Other Street';
    $otherBranch->save();

    $cashier = Staff::create([
        'name' => 'Cashier Dash',
        'email' => 'cashier-dash@example.test',
        'password' => 'password',
        'tenant_id' => $tenant->id,
        'branch_id' => $branch->id,
        'role_id' => $cashierRole->id,
    ]);

    $makeOrder = function (int $tenantId, int $branchId, int $total, string $createdAt) use ($cashier): Order {
        $order = new Order;
        $order->tenant_id = $tenantId;
        $order->branch_id = $branchId;
        $order->cashier_id = $cashier->id;
        $order->cust_name = 'Customer';
        $order->subtotal = $total;
        $order->total = $total;
        $order->payment_type = 'cash';
        $order->payment_status = 'paid';
        $order->is_audited = false;
        $order->created_at = Carbon::parse($createdAt);
        $order->updated_at = Carbon::parse($createdAt);
        $order->save();

        return $order;
    };

    $makeOrder($tenant->id, $branch->id, 10000, '2026-12-19 10:00:00');
    $makeOrder($tenant->id, $branch->id, 20000, '2026-12-16 10:00:00');
    $makeOrder($tenant->id, $branch->id, 30000, '2026-12-03 10:00:00');
    $makeOrder($tenant->id, $branch->id, 40000, '2026-08-10 10:00:00');
    $makeOrder($otherTenant->id, $otherBranch->id, 99000, '2026-12-19 10:00:00');

    return compact('owner', 'tenant', 'branch', 'cashier');
}

test('dashboard defaults to today and scopes to owner tenant', function () {
    $env = seedDashboardData();

    $this->actingAs($env['owner'], 'web')
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertViewHas('period', 'today')
        ->assertViewHas('totalTransactions', 1)
        ->assertViewHas('totalGrossRevenue', 10000)
        ->assertViewHas('revenueLabels', fn (array $labels): bool => count($labels) === 7);
});

test('dashboard filters by this week, this month, and this year', function () {
    $env = seedDashboardData();

    $this->actingAs($env['owner'], 'web')
        ->get(route('dashboard.index', ['period' => 'week']))
        ->assertOk()
        ->assertViewHas('period', 'week')
        ->assertViewHas('totalTransactions', 2)
        ->assertViewHas('totalGrossRevenue', 30000);

    $this->actingAs($env['owner'], 'web')
        ->get(route('dashboard.index', ['period' => 'month']))
        ->assertOk()
        ->assertViewHas('period', 'month')
        ->assertViewHas('totalTransactions', 3)
        ->assertViewHas('totalGrossRevenue', 60000);

    $this->actingAs($env['owner'], 'web')
        ->get(route('dashboard.index', ['period' => 'year']))
        ->assertOk()
        ->assertViewHas('period', 'year')
        ->assertViewHas('totalTransactions', 4)
        ->assertViewHas('totalGrossRevenue', 100000)
        ->assertViewHas('revenueLabels', fn (array $labels): bool => count($labels) === 12);
});

test('dashboard filters by custom date range and swaps reversed dates', function () {
    $env = seedDashboardData();

    $this->actingAs($env['owner'], 'web')
        ->get(route('dashboard.index', [
            'start_date' => '2026-12-16',
            'end_date' => '2026-12-01',
        ]))
        ->assertOk()
        ->assertViewHas('period', 'custom')
        ->assertViewHas('startDateInput', '2026-12-01')
        ->assertViewHas('endDateInput', '2026-12-16')
        ->assertViewHas('totalTransactions', 2)
        ->assertViewHas('totalGrossRevenue', 50000);
});
