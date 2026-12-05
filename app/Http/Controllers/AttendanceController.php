<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $today = Carbon::today()->toDateString();
        $totalWorkers = DB::table('employees')->count();

        $presentCount = DB::table('attendances')
            ->whereDate('date', $today)
            ->where('status', 'present')
            ->count();

        $lateCount = DB::table('attendances')
            ->whereDate('date', $today)
            ->where('status', 'late')
            ->count();

        $absentCount = max(0, $totalWorkers - ($presentCount + $lateCount));

        $records = DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->select('attendances.*', 'employees.name as employee_name', 'employees.role')
            ->whereDate('attendances.date', $today)
            ->orderByDesc('attendances.created_at')
            ->get();

        return view('attendance.index', compact('presentCount', 'absentCount', 'lateCount', 'records'));
    }

    public function scan(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $employee = DB::table('employees')->where('qr_code', $request->qr_code)->first();
        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid QR code. Worker not found.');
        }

        $today = Carbon::today()->toDateString();
        $existing = DB::table('attendances')
            ->where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        if ($existing) {
            return redirect()->back()->with('info', $employee->name . ' is already marked for today.');
        }

        $now = Carbon::now();
        $status = $now->hour >= 9 ? 'late' : 'present';

        DB::table('attendances')->insert([
            'employee_id' => $employee->id,
            'site_id' => $employee->site_id,
            'date' => $today,
            'check_in' => $now->format('H:i:s'),
            'status' => $status,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()->back()->with('success', 'Attendance marked (' . $status . ') for ' . $employee->name);
    }
}
