<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayrollController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $employees = DB::table('employees')->get();
        $payrolls = DB::table('payrolls')
            ->join('employees', 'payrolls.employee_id', '=', 'employees.id')
            ->select('payrolls.*', 'employees.name as employee_name', 'employees.role')
            ->orderByDesc('payrolls.created_at')
            ->get();

        return view('payroll.index', compact('employees', 'payrolls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|string|max:20',
            'days_worked' => 'required|integer|min:0',
            'overtime_hours' => 'nullable|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
        ]);

        $employee = DB::table('employees')->where('id', $request->employee_id)->first();
        $basicPay = ($employee->daily_wage ?? 0) * $request->days_worked;
        $overtimePay = ($request->overtime_hours ?? 0) * (($employee->daily_wage ?? 0) / 8 * 1.5);
        $allowances = $request->allowances ?? 0;
        $deductions = $request->deductions ?? 0;
        $netSalary = max(0, $basicPay + $overtimePay + $allowances - $deductions);

        $now = Carbon::now();

        DB::table('payrolls')->insert([
            'employee_id' => $request->employee_id,
            'month' => $request->month,
            'days_worked' => $request->days_worked,
            'basic_salary' => $basicPay,
            'overtime_pay' => $overtimePay,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'net_salary' => $netSalary,
            'status' => 'generated',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()->back()->with('success', 'Payroll generated for ' . $employee->name . '!');
    }
}
