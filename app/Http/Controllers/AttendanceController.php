<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;

class AttendanceController extends Controller
{
    
    public function index(Request $request)
    {
        $date = $request->get('date', date('Y-m-d'));

        
        $attendances = Attendance::with(['employee', 'site'])
            ->where('date', $date)
            ->latest('updated_at')
            ->get();

        // Summary Counters
        $totalEmployees = Employee::where('status', 'active')->count();
        $presentToday = $attendances->count();
        $checkedOutToday = $attendances->whereNotNull('check_out')->count();
        $absentToday = max(0, $totalEmployees - $presentToday);

        return view('attendance.index', compact(
            'attendances',
            'date',
            'totalEmployees',
            'presentToday',
            'checkedOutToday',
            'absentToday'
        ));
    }

    // QR Code Scanner Page 
    public function scanner()
    {
        $sites = Site::all();
        return view('attendance.scanner', compact('sites'));
    }

    
    public function recordAttendance(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        
        $employee = Employee::with('site')
            ->where('employee_id', $request->qr_code)
            ->orWhere('qr_id', $request->qr_code)
            ->first();

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid QR Code! Employee not found.'
            ], 404);
        }

        $today = date('Y-m-d');
        $currentTime = date('H:i:s');
        $displayTime = date('h:i A');

        
        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        
        if (!$attendance) {
            Attendance::create([
                'employee_id' => $employee->id,
                'site_id' => $employee->site_id,
                'date' => $today,
                'check_in' => $currentTime,
                'status' => 'present',
            ]);

            return response()->json([
                'status' => 'success',
                'type' => 'check_in',
                'title' => 'Check-in Recorded!',
                'message' => "Welcome, {$employee->name}!",
                'employee' => $employee,
                'time' => $displayTime,
            ]);
        }

        
        if ($attendance && is_null($attendance->check_out)) {
            $attendance->update([
                'check_out' => $currentTime,
            ]);

            return response()->json([
                'status' => 'success',
                'type' => 'check_out',
                'title' => 'Check-out Recorded!',
                'message' => "Goodbye, {$employee->name}!",
                'employee' => $employee,
                'time' => $displayTime,
            ]);
        }

        // 3. Check-in , Check-out 
        return response()->json([
            'status' => 'info',
            'type' => 'completed',
            'title' => 'Already Completed!',
            'message' => "{$employee->name} has already checked in and out today.",
            'employee' => $employee,
            'time' => $displayTime,
        ]);
    }
}