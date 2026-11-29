<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;

class AbsensiStaffController extends Controller
{
    public function filteredOrders(Request $request, Staff | User $user)
    {
        $staffs = Staff::query()->where("tenant_id", $user->tenant->id)->where('deleted_at', NULL);
        if ($request->filled('branch_id')) $staffs->where("branch_id", $request->branch_id);
        if ($request->filled("cashier_id")) $staffs->where("cashier_id", $request->cashier_id);
        if ($request->filled("payment_type")) $staffs->where("payment_type", $request->payment_type);
        if ($request->filled("assigned_in")) $staffs->where("branch_id", $request->assigned_in);
        if ($request->filled("start_date")) $staffs->whereDate("created_at", ">=", $request->start_date);
        if ($request->filled("end_date")) $staffs->whereDate("created_at", "<=", $request->end_date);

        return $staffs;
    }

    public function index(Request $request)
    {
        $user = currentUser();

        $staffs = $this->filteredOrders($request, $user)->where("role_id", 4);

        if ($request->filled("per_page"))
            $staffs = $staffs->paginate($request->per_page == "All" ? $staffs->count() : $request->per_page)->withQueryString();
        else $staffs = $staffs->paginate(10)->withQueryString();

        $branches = Branch::all()->whereNull("deleted_at");

        return view("page.staff.absensi.index", [
            "staffs" => $staffs,
            "branches" => $branches
        ]);
    }
}
