<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AbsensiStaff;
use App\Models\Branch;
use App\Models\Staff;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $staffs = Staff::where("role_id", 4)->where("branch_id", $user->branch->id)->get();

        return Response::json([
            "message" => "Get staff data success",
            "data" => $staffs
        ])->setStatusCode(200);
    }

    public function submitAbsen(Request $request)
    {
        $request->validate([
            "staff_id" => "required|exists:staffs,id",
            "photo" => "required|file|image|mimes:jpg,jpeg,png,webp|max:10240",
        ]);

        $photo = $request->file('photo');
        $filename = now()->format('d-m-Y H.i.s') . ' WIB.' . $photo->getClientOriginalExtension();

        $staff = Staff::find($request->staff_id);
        $tenant = Tenant::find($request->user()->tenant->id);
        $branch = Branch::find($request->user()->branch->id);

        if (!$tenant) return Response::json([
            "message" => "Tenant not found.",
            "data" => null
        ], 404);

        if (!$branch) return Response::json([
            "message" => "Branch not found.",
            "data" => null
        ], 404);

        if (!$staff) return Response::json([
            "message" => "Staff not found.",
            "data" => null
        ], 404);

        $directory = "staff/absen/$tenant->name/$branch->name/$staff->name";

        $photoPath = $photo->storeAs(
            $directory,
            $filename,
            'public'
        );

        $absensiStaff = new AbsensiStaff();
        $absensiStaff->staff_id = $staff->id;
        $absensiStaff->tenant_id = $tenant->id;
        $absensiStaff->branch_id = $branch->id;
        $absensiStaff->pict_path = $photoPath;
        $absensiStaff->save();

        return response()->json([
            'message' => 'Absensi berhasil disimpan.',
            'data' => $absensiStaff,
        ], 201);
    }
}
