<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $attendances = Attendance::with('employee')
            ->where('date', $today)
            ->latest('time_in')
            ->get();

        $presentCount = $attendances->where('status', 'Present')->count();
        $lateCount = $attendances->where('status', 'Late')->count();
        $totalActive = Employee::where('status', 'active')->count();
        $absentCount = max(0, $totalActive - ($presentCount + $lateCount));

        return view('attendance.index', compact('attendances', 'presentCount', 'lateCount', 'absentCount'));
    }

    public function scanner()
    {
        $today = Carbon::today()->toDateString();
        $presentCount = Attendance::where('date', $today)->where('status', 'Present')->count();
        $lateCount = Attendance::where('date', $today)->where('status', 'Late')->count();

        return view('attendance.scanner', compact('presentCount', 'lateCount'));
    }

    public function scan(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $employee = Employee::where('qr_code', $request->qr_code)
            ->where('status', 'active')
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or inactive Employee QR Code.',
            ], 404);
        }

        $now = Carbon::now();
        $today = $now->toDateString();
        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            $cutoff = Carbon::today()->setTime(8, 15, 0);
            $status = $now->greaterThan($cutoff) ? 'Late' : 'Present';

            Attendance::create([
                'employee_id' => $employee->id,
                'date'        => $today,
                'time_in'     => $now->format('H:i:s'),
                'status'      => $status,
            ]);

            return response()->json([
                'success' => true,
                'message' => "{$employee->name} checked in ({$status}) at " . $now->format('H:i'),
            ]);
        }

        if (!$attendance->time_out) {
            $attendance->update([
                'time_out' => $now->format('H:i:s'),
            ]);

            return response()->json([
                'success' => true,
                'message' => "{$employee->name} checked out at " . $now->format('H:i'),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => "{$employee->name} has already checked in and out today.",
        ], 409);
    }

    public function employeeAttendance($id)
    {
        $employee = Employee::with('site')->findOrFail($id);
        $attendances = Attendance::where('employee_id', $employee->id)
            ->orderByDesc('date')
            ->get();

        $presentCount = $attendances->where('status', 'Present')->count();
        $lateCount = $attendances->where('status', 'Late')->count();
        $absentCount = $attendances->where('status', 'Absent')->count();

        return view('attendance.employee', compact('employee', 'attendances', 'presentCount', 'lateCount', 'absentCount'));
    }
}
