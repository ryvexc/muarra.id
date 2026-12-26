<?php

use App\Models\AbsensiStaff;
use App\Models\Branch;
use App\Models\Role;
use App\Models\Staff;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

uses(RefreshDatabase::class);

function seedAbsensiEnvironment(): array
{
    $ownerRole = new Role;
    $ownerRole->id = 2;
    $ownerRole->name = 'Owner';
    $ownerRole->save();

    $managerRole = new Role;
    $managerRole->id = 3;
    $managerRole->name = 'Manager';
    $managerRole->save();

    $cashierRole = new Role;
    $cashierRole->id = 4;
    $cashierRole->name = 'Cashier';
    $cashierRole->save();

    $owner = new User;
    $owner->name = 'Owner One';
    $owner->email = 'absensi-owner1@example.test';
    $owner->password = 'password';
    $owner->role_id = $ownerRole->id;
    $owner->save();

    $otherOwner = new User;
    $otherOwner->name = 'Owner Two';
    $otherOwner->email = 'absensi-owner2@example.test';
    $otherOwner->password = 'password';
    $otherOwner->role_id = $ownerRole->id;
    $otherOwner->save();

    $tenant = new Tenant;
    $tenant->name = 'Tenant One';
    $tenant->user_id = $owner->id;
    $tenant->save();

    $otherTenant = new Tenant;
    $otherTenant->name = 'Tenant Two';
    $otherTenant->user_id = $otherOwner->id;
    $otherTenant->save();

    $branchA = new Branch;
    $branchA->tenant_id = $tenant->id;
    $branchA->name = 'Branch A';
    $branchA->address = 'Address A';
    $branchA->save();

    $branchB = new Branch;
    $branchB->tenant_id = $tenant->id;
    $branchB->name = 'Branch B';
    $branchB->address = 'Address B';
    $branchB->save();

    $otherTenantBranch = new Branch;
    $otherTenantBranch->tenant_id = $otherTenant->id;
    $otherTenantBranch->name = 'Other Tenant Branch';
    $otherTenantBranch->address = 'Address C';
    $otherTenantBranch->save();

    $managerA = Staff::create([
        'name' => 'Manager A',
        'email' => 'absensi-manager-a@example.test',
        'password' => 'password',
        'tenant_id' => $tenant->id,
        'branch_id' => $branchA->id,
        'role_id' => $managerRole->id,
    ]);

    $cashierA1 = Staff::create([
        'name' => 'Cashier A1',
        'email' => 'absensi-cashier-a1@example.test',
        'password' => 'password',
        'tenant_id' => $tenant->id,
        'branch_id' => $branchA->id,
        'role_id' => $cashierRole->id,
    ]);

    $cashierA2 = Staff::create([
        'name' => 'Cashier A2',
        'email' => 'absensi-cashier-a2@example.test',
        'password' => 'password',
        'tenant_id' => $tenant->id,
        'branch_id' => $branchA->id,
        'role_id' => $cashierRole->id,
    ]);

    $cashierB = Staff::create([
        'name' => 'Cashier B',
        'email' => 'absensi-cashier-b@example.test',
        'password' => 'password',
        'tenant_id' => $tenant->id,
        'branch_id' => $branchB->id,
        'role_id' => $cashierRole->id,
    ]);

    $otherTenantCashier = Staff::create([
        'name' => 'Other Tenant Cashier',
        'email' => 'absensi-other-cashier@example.test',
        'password' => 'password',
        'tenant_id' => $otherTenant->id,
        'branch_id' => $otherTenantBranch->id,
        'role_id' => $cashierRole->id,
    ]);

    return compact(
        'owner',
        'otherOwner',
        'tenant',
        'otherTenant',
        'branchA',
        'branchB',
        'otherTenantBranch',
        'managerA',
        'cashierA1',
        'cashierA2',
        'cashierB',
        'otherTenantCashier'
    );
}

function createAttendance(Staff $staff, string $dateTime, string $path = 'staff/absen/test.jpg'): AbsensiStaff
{
    $attendance = new AbsensiStaff;
    $attendance->tenant_id = $staff->tenant_id;
    $attendance->branch_id = $staff->branch_id;
    $attendance->staff_id = $staff->id;
    $attendance->pict_path = $path;
    $attendance->created_at = Carbon::parse($dateTime, config('app.timezone'));
    $attendance->updated_at = Carbon::parse($dateTime, config('app.timezone'));
    $attendance->save();

    return $attendance;
}

test('daily attendance check shows who checked in on a specific date', function () {
    $env = seedAbsensiEnvironment();

    createAttendance($env['cashierA1'], '2026-12-20 08:15:00', 'staff/absen/a1-morning.jpg');
    createAttendance($env['cashierA1'], '2026-12-20 16:05:00', 'staff/absen/a1-evening.jpg');
    createAttendance($env['cashierA2'], '2026-12-21 09:00:00', 'staff/absen/a2-nextday.jpg');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.index', ['date' => '2026-12-20']))
        ->assertOk()
        ->assertViewHas('summary', [
            'total_staff' => 3,
            'checked_in' => 1,
            'not_checked_in' => 2,
            'attendance_rate' => 33,
        ])
        ->assertSee('08:15')
        ->assertSee('16:05')
        ->assertSee('2x')
        ->assertDontSee('09:00');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.index', ['date' => '2026-12-20', 'status' => 'checked_in']))
        ->assertOk()
        ->assertSee('Cashier A1')
        ->assertDontSee('Cashier A2')
        ->assertDontSee('Cashier B');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.index', ['date' => '2026-12-20', 'status' => 'not_checked_in']))
        ->assertOk()
        ->assertDontSee('Cashier A1')
        ->assertSee('Cashier A2')
        ->assertSee('Cashier B');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.index', ['date' => '2026-12-21', 'status' => 'checked_in']))
        ->assertOk()
        ->assertSee('Cashier A2')
        ->assertSee('09:00')
        ->assertDontSee('Cashier A1');
});

test('daily attendance defaults to today and handles invalid dates and empty All pagination', function () {
    $env = seedAbsensiEnvironment();
    $today = Carbon::today(config('app.timezone'))->format('Y-m-d');

    createAttendance($env['cashierA1'], "{$today} 07:45:00");

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.index', ['date' => '2026-02-31']))
        ->assertOk()
        ->assertViewHas('summary', fn (array $summary) => $summary['checked_in'] === 1 && $summary['total_staff'] === 3)
        ->assertSee('07:45');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.index', ['date' => '2026-01-01', 'status' => 'checked_in', 'per_page' => 'All']))
        ->assertOk()
        ->assertSee(lang('No data.'));
});

test('attendance logs page lists daily check-ins and filters by date range, branch, and staff', function () {
    $env = seedAbsensiEnvironment();

    createAttendance($env['cashierA1'], '2026-12-18 08:00:00');
    createAttendance($env['cashierA2'], '2026-12-19 08:30:00');
    createAttendance($env['cashierB'], '2026-12-20 09:15:00');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.logs', [
            'start_date' => '2026-12-19',
            'end_date' => '2026-12-20',
        ]))
        ->assertOk()
        ->assertViewHas('summary', [
            'total_logs' => 2,
            'unique_staff' => 2,
            'days_recorded' => 2,
        ])
        ->assertSee('Cashier A2')
        ->assertSee('Cashier B')
        ->assertDontSee('08:00:00');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.logs', ['staff_id' => $env['cashierA1']->id]))
        ->assertOk()
        ->assertViewHas('summary', fn (array $summary) => $summary['total_logs'] === 1)
        ->assertSee('08:00:00')
        ->assertDontSee('08:30:00')
        ->assertDontSee('09:15:00');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.logs', ['assigned_in' => $env['branchB']->id]))
        ->assertOk()
        ->assertViewHas('summary', fn (array $summary) => $summary['total_logs'] === 1)
        ->assertSee('09:15:00')
        ->assertDontSee('08:00:00');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.logs', ['start_date' => 'not-a-date', 'per_page' => 'All']))
        ->assertOk()
        ->assertViewHas('summary', fn (array $summary) => $summary['total_logs'] === 3);
});

test('attendance daily check and logs enforce tenant and branch isolation', function () {
    $env = seedAbsensiEnvironment();

    createAttendance($env['cashierA1'], '2026-12-20 08:00:00');
    createAttendance($env['cashierB'], '2026-12-20 08:30:00');
    createAttendance($env['otherTenantCashier'], '2026-12-20 09:00:00');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.index', ['date' => '2026-12-20', 'assigned_in' => $env['otherTenantBranch']->id]))
        ->assertOk()
        ->assertViewHas('summary', fn (array $summary) => $summary['total_staff'] === 0)
        ->assertDontSee('Other Tenant Cashier')
        ->assertDontSee('Other Tenant Branch');

    $this->actingAs($env['owner'], 'web')
        ->get(route('staff.absensi.logs', ['staff_id' => $env['otherTenantCashier']->id]))
        ->assertOk()
        ->assertViewHas('summary', fn (array $summary) => $summary['total_logs'] === 0)
        ->assertDontSee('Other Tenant Cashier');

    Auth::guard('web')->logout();

    $this->actingAs($env['managerA'], 'staff')
        ->get(route('staff.absensi.index', ['date' => '2026-12-20']))
        ->assertOk()
        ->assertViewHas('summary', fn (array $summary) => $summary['total_staff'] === 2 && $summary['checked_in'] === 1)
        ->assertSee('Cashier A1')
        ->assertSee('Cashier A2')
        ->assertDontSee('Cashier B')
        ->assertDontSee('Branch B')
        ->assertDontSee('Other Tenant Cashier');

    $this->actingAs($env['managerA'], 'staff')
        ->get(route('staff.absensi.logs', ['assigned_in' => $env['branchB']->id]))
        ->assertOk()
        ->assertViewHas('summary', fn (array $summary) => $summary['total_logs'] === 0)
        ->assertDontSee('Cashier B')
        ->assertDontSee('Other Tenant Cashier');
});
