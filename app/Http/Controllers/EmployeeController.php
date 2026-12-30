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
        $request->merge([
            'phone' => trim((string) $request->phone),
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'max:20', 'regex:/^(?:0\d{2}[\s-]?\d{3}[\s-]?\d{4}|\+94[\s-]?\d{2}[\s-]?\d{3}[\s-]?\d{4})$/'],
            'designation' => 'required|string',
            'site_id' => 'required|exists:sites,Site_id',
        ], [
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Enter a valid 10-digit phone number (e.g. 0771234567 or 077 123 4567).',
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

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $sites = Site::all();

        return view('employe.edit', compact('employee', 'sites'));
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->merge([
            'phone' => trim((string) $request->phone),
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'max:20', 'regex:/^(?:0\d{2}[\s-]?\d{3}[\s-]?\d{4}|\+94[\s-]?\d{2}[\s-]?\d{3}[\s-]?\d{4})$/'],
            'designation' => 'required|string',
            'site_id' => 'required|exists:sites,Site_id',
            'status' => 'required|in:active,inactive',
        ], [
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Enter a valid 10-digit phone number (e.g. 0771234567 or 077 123 4567).',
        ]);

        $employee->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'role' => $request->designation,
            'designation' => $request->designation,
            'site_id' => $request->site_id,
            'status' => $request->status,
        ]);

        return redirect()->route('employee.index')->with('success', 'Employee updated successfully!');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('employee.index')->with('success', 'Employee deleted successfully!');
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