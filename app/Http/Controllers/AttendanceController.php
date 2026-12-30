<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    private const WORK_START = '08:00';
    private const WORK_END = '17:00';
    private const CHECKOUT_COOLDOWN_MINUTES = 2;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $today = Carbon::today()->toDateString();
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();
        $assignedSiteIds = $isAdmin ? [] : ($user ? $user->assignedSiteIds() : []);

        $workersQuery = DB::table('employees')
            ->where(function ($query) {
                $query->where('status', 'active')
                    ->orWhereNull('status');
            });
        if (!$isAdmin) {
            $workersQuery->whereIn('site_id', $assignedSiteIds);
        }
        $totalWorkers = $workersQuery->count();

        $presentQuery = DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->whereDate('attendances.date', $today)
            ->where('attendances.status', 'present');

        $lateQuery = DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->whereDate('attendances.date', $today)
            ->where('attendances.status', 'late');

        $recordsQuery = DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->select(
                'attendances.*',
                'employees.name as employee_name',
                'employees.role',
                'employees.designation'
            )
            ->whereDate('attendances.date', $today)
            ->orderByDesc('attendances.updated_at');

        if (!$isAdmin) {
            $presentQuery->whereIn('employees.site_id', $assignedSiteIds);
            $lateQuery->whereIn('employees.site_id', $assignedSiteIds);
            $recordsQuery->whereIn('employees.site_id', $assignedSiteIds);
        }

        $presentCount = $presentQuery->count();
        $lateCount = $lateQuery->count();
        $absentCount = max(0, $totalWorkers - ($presentCount + $lateCount));
        $records = $recordsQuery->get();

        return view('Attendence.attendance', compact('presentCount', 'absentCount', 'lateCount', 'records'));
    }

    public function scanner()
    {
        $today = Carbon::today()->toDateString();
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();
        $assignedSiteIds = $isAdmin ? [] : ($user ? $user->assignedSiteIds() : []);

        $presentQuery = DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->whereDate('attendances.date', $today)
            ->where('attendances.status', 'present');

        $lateQuery = DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->whereDate('attendances.date', $today)
            ->where('attendances.status', 'late');

        if (!$isAdmin) {
            $presentQuery->whereIn('employees.site_id', $assignedSiteIds);
            $lateQuery->whereIn('employees.site_id', $assignedSiteIds);
        }

        $presentCount = $presentQuery->count();
        $lateCount = $lateQuery->count();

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

        if (strtolower((string) ($employee->status ?? 'active')) === 'inactive') {
            return redirect()->back()->with('error', $employee->name . ' is inactive and cannot mark attendance.');
        }

        if (!Auth::user()->canAccessSite($employee->site_id)) {
            return redirect()->back()->with('error', 'This worker is not assigned to your site.');
        }

        $today = Carbon::today()->toDateString();
        $now = Carbon::now();

        $existing = DB::table('attendances')
            ->where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        
        if (!$existing) {
            $status = $now->format('H:i') > self::WORK_START ? 'late' : 'present';

            DB::table('attendances')->insert([
                'employee_id' => $employee->id,
                'site_id' => $employee->site_id,
                'date' => $today,
                'check_in' => $now->format('H:i:s'),
                'status' => $status,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return redirect()->back()->with('success', 'Check-in marked (' . $status . ') for ' . $employee->name . ' at ' . $now->format('h:i A'));
        }

        
        if (is_null($existing->check_out)) {
            $checkInTime = Carbon::parse($today . ' ' . $existing->check_in);
            $secondsSinceCheckIn = $checkInTime->diffInSeconds($now, false);

            if ($secondsSinceCheckIn < self::CHECKOUT_COOLDOWN_MINUTES * 60) {
                return redirect()->back()->with(
                    'info',
                    $employee->name . ' already checked in at ' . $checkInTime->format('h:i A') . '. Please wait at least ' . self::CHECKOUT_COOLDOWN_MINUTES . ' minutes before checking out.'
                );
            }

            DB::table('attendances')
                ->where('id', $existing->id)
                ->update([
                    'check_out' => $now->format('H:i:s'),
                    'updated_at' => $now,
                ]);

            $note = $now->format('H:i') < self::WORK_END ? ' (Early leave before 05:00 PM)' : '';

            return redirect()->back()->with('success', 'Check-out marked for ' . $employee->name . ' at ' . $now->format('h:i A') . $note);
        }

        
        return redirect()->back()->with('info', $employee->name . ' has already checked in and out today.');
    }
}