<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\Site;

class EmployeeController extends Controller
{
    
    public function index()
    {
        $user = Auth::user();
        $employees = ($user && $user->isAdmin())
            ? Employee::with('site')->latest()->get()
            : Employee::with('site')->whereIn('site_id', $user ? $user->assignedSiteIds() : [])->latest()->get();

        return view('employe.employe', compact('employees'));
    }

    
    public function create()
    {
        $sites = Site::all();
        return view('employe.create', compact('sites'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'designation' => 'required|string',
            'site_id' => 'required|exists:sites,Site_id',
        ]);

        
        $nextNumber = (Employee::max('id') ?? 0) + 1;
        $employee_id = 'EMP-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        $qr_id = 'QR-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        $employee = Employee::create([
            'employee_id' => $employee_id,
            'qr_id' => $qr_id,
            'qr_code' => $employee_id,
            'name' => $request->name,
            'phone' => $request->phone,
            'role' => $request->designation,
            'designation' => $request->designation,
            'daily_wage' => 0,
            'site_id' => $request->site_id,
            'joined_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        
        return redirect()->route('employee.success', $employee->id);
    }

    // Desktop - 21: Employee Registration Successful View
    public function success($id)
    {
        $employee = Employee::with('site')->findOrFail($id);
        if (!Auth::user()->canAccessSite($employee->site_id)) {
            abort(403, 'Unauthorized access to this employee.');
        }

        return view('employe.success', compact('employee'));
    }
}