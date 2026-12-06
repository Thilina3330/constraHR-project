<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Site;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('site')->latest()->get();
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
            'name'              => 'required|string|max:255',
            'phone'             => 'required|string|max:15',
            'nic'               => 'required|string|max:15|unique:employees,nic',
            'role'              => 'required|string',
            'daily_wage'        => 'required|numeric|min:0',
            'site_id'           => 'nullable|exists:sites,Site_id',
            'joined_date'       => 'required|date',
            'emergency_contact' => 'nullable|string|max:15',
            'address'           => 'nullable|string',
        ]);

        $nextNumber = (Employee::max('id') ?? 0) + 1;
        $employee_id = 'EMP-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        $qr_id = 'QR-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        $data = $request->all();
        $data['employee_id'] = $employee_id;
        $data['qr_id'] = $qr_id;
        $data['qr_code'] = $employee_id;
        $data['designation'] = $request->role;
        $data['status'] = 'active';

        $employee = Employee::create($data);

        return redirect()->route('employee.success', $employee->id);
    }

    public function success($id)
    {
        $employee = Employee::with('site')->findOrFail($id);
        return view('employe.success', compact('employee'));
    }
}