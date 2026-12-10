<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Leave;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Handles employee leave listing, creation, and approval workflow.
 */
class LeaveController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display all leave requests in the leave table.
     */
    public function index()
    {
        $leaves = Leave::with('employee')->latest()->get();
        return view('leaves.index', compact('leaves'));
    }

    /**
     * Show the form to submit a new leave request.
     */
    public function create()
    {
        $employees = Employee::orderBy('name')->get();
        return view('leaves.create', compact('employees'));
    }

    /**
     * Validate and store a new leave request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type' => 'required|in:casual,sick,annual,unpaid',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:1000',
        ]);

        // Inclusive day count between start_date and end_date
        $totalDays = Carbon::parse($request->start_date)
            ->diffInDays(Carbon::parse($request->end_date)) + 1;

        Leave::create([
            'employee_id' => $request->employee_id,
            'leave_type' => $request->leave_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $totalDays,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('leaves.index')->with('success', 'Leave request submitted successfully!');
    }

    /**
     * Update a pending leave request status to approved or rejected.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $leave = Leave::findOrFail($id);
        $leave->update([
            'status' => $request->status,
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('leaves.index')->with('success', 'Leave request ' . $request->status . '.');
    }
}
