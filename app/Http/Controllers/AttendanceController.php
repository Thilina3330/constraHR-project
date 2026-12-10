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
            ->select(
                'attendances.*',
                'employees.name as employee_name',
                'employees.role',
                'employees.designation'
            )
            ->whereDate('attendances.date', $today)
            ->orderByDesc('attendances.updated_at')
            ->get();

        return view('Attendence.attendance', compact('presentCount', 'absentCount', 'lateCount', 'records'));
    }

    public function scanner()
    {
        $today = Carbon::today()->toDateString();
        $presentCount = DB::table('attendances')->whereDate('date', $today)->where('status', 'present')->count();
        $lateCount = DB::table('attendances')->whereDate('date', $today)->where('status', 'late')->count();

        return view('Attendence.scanner', compact('presentCount', 'lateCount'));
    }

    public function scan(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $code = trim($request->qr_code);

        $employee = DB::table('employees')
            ->where('qr_code', $code)
            ->orWhere('employee_id', $code)
            ->orWhere('qr_id', $code)
            ->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid QR code. Worker not found.');
        }

        $today = Carbon::today()->toDateString();
        $now = Carbon::now();

        $existing = DB::table('attendances')
            ->where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        
        if (!$existing) {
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

            return redirect()->back()->with('success', 'Check-in marked (' . $status . ') for ' . $employee->name);
        }

        
        if (is_null($existing->check_out)) {
            DB::table('attendances')
                ->where('id', $existing->id)
                ->update([
                    'check_out' => $now->format('H:i:s'),
                    'updated_at' => $now,
                ]);

            return redirect()->back()->with('success', 'Check-out marked for ' . $employee->name);
        }

        
        return redirect()->back()->with('info', $employee->name . ' has already checked in and out today.');
    }
}