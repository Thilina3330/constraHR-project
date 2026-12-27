<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Leave;
use App\Models\User;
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
        $user = Auth::user();
        $leavesQuery = Leave::with(['employee', 'user'])->latest();
        if ($user && !$user->isAdmin()) {
            $assignedSiteIds = $user->assignedSiteIds();
            $leavesQuery->where(function ($query) use ($assignedSiteIds, $user) {
                $query->whereHas('employee', fn ($q) => $q->whereIn('site_id', $assignedSiteIds))
                    ->orWhereHas('user', fn ($q) => $q->whereIn('site_id', $assignedSiteIds))
                    ->orWhere('user_id', $user->id);
            });
        }

        $leaves = $leavesQuery->get();
        return view('leaves.index', compact('leaves'));
    }

    /**
     * Show the form to submit a new leave request.
     */
    public function create()
    {
        $user = Auth::user();
        $employeesQuery = Employee::orderBy('name');
        if ($user && !$user->isAdmin()) {
            $employeesQuery->whereIn('site_id', $user->assignedSiteIds());
        }

        $usersQuery = User::where(function ($query) {
            $query->where('status', 'approved')
                ->orWhereNull('status');
        })->orderBy('name');

        if ($user && !$user->isAdmin()) {
            $assignedSiteIds = $user->assignedSiteIds();
            $usersQuery->where(function ($query) use ($assignedSiteIds, $user) {
                $query->whereIn('site_id', $assignedSiteIds)
                    ->orWhere('id', $user->id);
            });
        }

        $employees = $employeesQuery->get();
        $users = $usersQuery->get();

        return view('leaves.create', compact('employees', 'users'));
    }

    /**
     * Validate and store a new leave request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'nullable|required_without:user_id|exists:employees,id',
            'user_id' => 'nullable|required_without:employee_id|exists:users,id',
            'leave_type' => 'required|in:casual,sick,annual,unpaid',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:1000',
        ], [
            'employee_id.required_without' => 'Please select or search a valid Employee ID or User ID.',
            'user_id.required_without' => 'Please select or search a valid Employee ID or User ID.',
        ]);

        if ($request->filled('employee_id') && $request->filled('user_id')) {
            return redirect()->back()->withInput()->withErrors([
                'employee_id' => 'Please select either an Employee or a User, not both.',
            ]);
        }

        if ($request->filled('employee_id')) {
            $employee = Employee::findOrFail($request->employee_id);
            if (!Auth::user()->canAccessSite($employee->site_id)) {
                abort(403, 'Unauthorized access to this employee.');
            }
        } else {
            $targetUser = User::findOrFail($request->user_id);
            $currentUser = Auth::user();
            if (!$currentUser->isAdmin() && $targetUser->id !== $currentUser->id && !$currentUser->canAccessSite($targetUser->site_id)) {
                abort(403, 'Unauthorized access to this user.');
            }
        }

        // Inclusive day count between start_date and end_date
        $totalDays = Carbon::parse($request->start_date)
            ->diffInDays(Carbon::parse($request->end_date)) + 1;

        Leave::create([
            'employee_id' => $request->filled('employee_id') ? $request->employee_id : null,
            'user_id' => $request->filled('user_id') ? $request->user_id : null,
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
