<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShiftUpload;
use App\Models\Staff;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ShiftController extends Controller
{
    public function create_shift(Request $request): JsonResponse
    {
        $staff = Staff::findOrFail($request->user()->id);

        $created_shift = new ShiftUpload;
        $created_shift->tenant_id = $staff->tenant_id;
        $created_shift->branch_id = $staff->branch_id;
        $created_shift->cashier_id = $staff->id;
        $created_shift->save();

        return Response::json([
            'message' => 'Shift created',
            'data' => $created_shift,
        ]);
    }

    public function close_shift(Request $request): JsonResponse
    {
        $staff = Staff::findOrFail($request->user()->id);

        $shift = ShiftUpload::query()
            ->where('cashier_id', $staff->id)
            ->where('tenant_id', $staff->tenant_id)
            ->where('branch_id', $staff->branch_id)
            ->whereColumn('created_at', 'updated_at')
            ->latest()
            ->first();

        if ($shift === null) {
            return Response::json([
                'success' => false,
                'message' => 'No open shift found',
                'data' => null,
            ], 404);
        }

        $auditedCount = $shift->closeAndAttachOrders();

        return Response::json([
            'success' => true,
            'message' => 'Shift closed',
            'data' => [
                'shift' => $shift->fresh(),
                'audited_count' => $auditedCount,
            ],
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        $staff = Staff::findOrFail($request->user()->id);

        $shift = ShiftUpload::query()
            ->where('cashier_id', $staff->id)
            ->where('tenant_id', $staff->tenant_id)
            ->where('branch_id', $staff->branch_id)
            ->latest()
            ->first();

        return response()->json([
            'success' => true,
            'is_open' => $shift?->isOpen() ?? false,
            'shift' => $shift,
        ]);
    }
}
