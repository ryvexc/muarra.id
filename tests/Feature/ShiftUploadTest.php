<?php

use App\Models\Branch;
use App\Models\Order;
use App\Models\Role;
use App\Models\ShiftUpload;
use App\Models\Staff;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function seedShiftEnvironment(): array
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
    $owner->email = 'owner1@example.test';
    $owner->password = 'password';
    $owner->role_id = $ownerRole->id;
    $owner->save();

    $otherOwner = new User;
    $otherOwner->name = 'Owner Two';
    $otherOwner->email = 'owner2@example.test';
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

    $branch = new Branch;
    $branch->tenant_id = $tenant->id;
    $branch->name = 'Branch A';
    $branch->address = 'Address A';
    $branch->save();

    $otherBranch = new Branch;
    $otherBranch->tenant_id = $tenant->id;
    $otherBranch->name = 'Branch B';
    $otherBranch->address = 'Address B';
    $otherBranch->save();

    $otherTenantBranch = new Branch;
    $otherTenantBranch->tenant_id = $otherTenant->id;
    $otherTenantBranch->name = 'Other Tenant Branch';
    $otherTenantBranch->address = 'Address C';
    $otherTenantBranch->save();

    $manager = Staff::create([
        'name' => 'Manager A',
        'email' => 'manager-a@example.test',
        'password' => 'password',
        'tenant_id' => $tenant->id,
        'branch_id' => $branch->id,
        'role_id' => $managerRole->id,
    ]);

    $cashier = Staff::create([
        'name' => 'Cashier A',
        'email' => 'cashier-a@example.test',
        'password' => 'password',
        'tenant_id' => $tenant->id,
        'branch_id' => $branch->id,
        'role_id' => $cashierRole->id,
    ]);

    $otherBranchCashier = Staff::create([
        'name' => 'Cashier B',
        'email' => 'cashier-b@example.test',
        'password' => 'password',
        'tenant_id' => $tenant->id,
        'branch_id' => $otherBranch->id,
        'role_id' => $cashierRole->id,
    ]);

    return compact(
        'owner',
        'otherOwner',
        'tenant',
        'otherTenant',
        'branch',
        'otherBranch',
        'otherTenantBranch',
        'manager',
        'cashier',
        'otherBranchCashier'
    );
}

function createOrder(
    int $tenantId,
    int $branchId,
    int $cashierId,
    string $custName,
    int $total = 25000,
    string $paymentType = 'cash',
    string $paymentStatus = 'paid',
    bool $isAudited = false,
    ?int $shiftUploadId = null
): Order {
    $order = new Order;
    $order->tenant_id = $tenantId;
    $order->branch_id = $branchId;
    $order->cashier_id = $cashierId;
    $order->cust_name = $custName;
    $order->subtotal = $total;
    $order->total = $total;
    $order->payment_type = $paymentType;
    $order->payment_status = $paymentStatus;
    $order->is_audited = $isAudited;
    $order->shift_upload_id = $shiftUploadId;
    $order->save();

    return $order;
}

test('shift status returns false when cashier has no shift yet', function () {
    $env = seedShiftEnvironment();

    Sanctum::actingAs($env['cashier']);

    $this->postJson('/api/v1/shift/status')
        ->assertOk()
        ->assertJson([
            'success' => true,
            'is_open' => false,
            'shift' => null,
        ]);
});

test('closing a shift attaches matching unaudited orders and marks them audited', function () {
    $env = seedShiftEnvironment();

    Sanctum::actingAs($env['cashier']);

    $createResponse = $this->postJson('/api/v1/shift/create')->assertOk();
    $shiftId = $createResponse->json('data.id');

    $matchingOrder = createOrder($env['tenant']->id, $env['branch']->id, $env['cashier']->id, 'Budi', 30000);
    $otherBranchOrder = createOrder($env['tenant']->id, $env['otherBranch']->id, $env['otherBranchCashier']->id, 'Sari', 40000);
    $otherTenantOrder = createOrder($env['otherTenant']->id, $env['otherTenantBranch']->id, $env['cashier']->id, 'Tono', 50000);

    $this->postJson('/api/v1/shift/status')
        ->assertOk()
        ->assertJson(['is_open' => true]);

    $this->postJson('/api/v1/shift/close')
        ->assertOk()
        ->assertJson([
            'success' => true,
            'data' => [
                'audited_count' => 1,
            ],
        ]);

    $matchingOrder->refresh();
    $otherBranchOrder->refresh();
    $otherTenantOrder->refresh();
    $shift = ShiftUpload::findOrFail($shiftId);

    expect($shift->isOpen())->toBeFalse()
        ->and($matchingOrder->is_audited)->toBeTrue()
        ->and($matchingOrder->shift_upload_id)->toBe($shift->id)
        ->and($otherBranchOrder->is_audited)->toBeFalse()
        ->and($otherBranchOrder->shift_upload_id)->toBeNull()
        ->and($otherTenantOrder->is_audited)->toBeFalse()
        ->and($otherTenantOrder->shift_upload_id)->toBeNull();
});

test('auditing orders attaches them to the open shift and closes it', function () {
    $env = seedShiftEnvironment();

    Sanctum::actingAs($env['cashier']);

    $createResponse = $this->postJson('/api/v1/shift/create')->assertOk();
    $shiftId = $createResponse->json('data.id');

    $orderOne = createOrder($env['tenant']->id, $env['branch']->id, $env['cashier']->id, 'Andi', 15000);
    $orderTwo = createOrder($env['tenant']->id, $env['branch']->id, $env['cashier']->id, 'Dina', 20000, 'qris');

    $this->postJson('/api/v1/orders/audit')
        ->assertOk()
        ->assertJson([
            'data' => [
                'audited_count' => 2,
                'shift_upload_id' => $shiftId,
            ],
        ]);

    $shift = ShiftUpload::findOrFail($shiftId);

    expect($shift->isOpen())->toBeFalse()
        ->and($orderOne->fresh()->shift_upload_id)->toBe($shiftId)
        ->and($orderOne->fresh()->is_audited)->toBeTrue()
        ->and($orderTwo->fresh()->shift_upload_id)->toBe($shiftId)
        ->and($orderTwo->fresh()->is_audited)->toBeTrue();
});

test('shift web table lists shifts with linked orders and respects branch scoping', function () {
    $env = seedShiftEnvironment();

    $shiftA = new ShiftUpload;
    $shiftA->tenant_id = $env['tenant']->id;
    $shiftA->branch_id = $env['branch']->id;
    $shiftA->cashier_id = $env['cashier']->id;
    $shiftA->save();

    $orderA = createOrder($env['tenant']->id, $env['branch']->id, $env['cashier']->id, 'Pelanggan A', 35000);
    $shiftA->closeAndAttachOrders();

    $shiftB = new ShiftUpload;
    $shiftB->tenant_id = $env['tenant']->id;
    $shiftB->branch_id = $env['otherBranch']->id;
    $shiftB->cashier_id = $env['otherBranchCashier']->id;
    $shiftB->save();

    $orderB = createOrder($env['tenant']->id, $env['otherBranch']->id, $env['otherBranchCashier']->id, 'Pelanggan B', 45000);
    $shiftB->closeAndAttachOrders();

    $this->actingAs($env['owner'], 'web')
        ->get(route('shift.index'))
        ->assertOk()
        ->assertSee($shiftA->normalizedId())
        ->assertSee($orderA->normalizedId())
        ->assertSee('Pelanggan A')
        ->assertSee($shiftB->normalizedId())
        ->assertSee($orderB->normalizedId());

    $this->actingAs($env['owner'], 'web')
        ->get(route('shift.view', $shiftA->id))
        ->assertOk()
        ->assertSee($orderA->normalizedId())
        ->assertSee('Pelanggan A');

    $openShift = new ShiftUpload;
    $openShift->tenant_id = $env['tenant']->id;
    $openShift->branch_id = $env['branch']->id;
    $openShift->cashier_id = $env['cashier']->id;
    $openShift->save();

    $this->actingAs($env['owner'], 'web')
        ->get(route('shift.index', ['status' => 'open']))
        ->assertOk()
        ->assertSee($openShift->normalizedId())
        ->assertDontSee($shiftA->normalizedId());

    Auth::guard('web')->logout();

    $this->actingAs($env['manager'], 'staff')
        ->get(route('shift.index'))
        ->assertOk()
        ->assertSee($shiftA->normalizedId())
        ->assertDontSee($shiftB->normalizedId());

    $this->actingAs($env['manager'], 'staff')
        ->get(route('shift.view', $shiftB->id))
        ->assertNotFound();
});
