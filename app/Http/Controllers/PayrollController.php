<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $user = Auth::user();

        $payrollsQuery = Payroll::with('employee.site')
            ->where('month', $month)
            ->where('year', $year);

        if ($user && !$user->isAdmin()) {
            $assignedSiteIds = $user->assignedSiteIds();
            $payrollsQuery->whereHas('employee', fn ($query) => $query->whereIn('site_id', $assignedSiteIds));
        }

        $payrolls = $payrollsQuery->get();

        return view('payroll.index', compact('payrolls', 'month', 'year'));
    }

    public function generate(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $employees = Employee::where('status', 'active')->get();

        foreach ($employees as $emp) {
            $daysWorked = Attendance::where('employee_id', $emp->id)
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->whereIn('status', ['present', 'late', 'Present', 'Late'])
                ->count();

            $basicSalary = $daysWorked * $emp->daily_wage;
            $epf = $basicSalary * 0.08;
            $etf = $basicSalary * 0.03;
            $netSalary = max(0, $basicSalary - ($epf + $etf));

            Payroll::updateOrCreate(
                ['employee_id' => $emp->id, 'month' => $month, 'year' => $year],
                [
                    'days_worked'  => $daysWorked,
                    'daily_wage'   => $emp->daily_wage,
                    'basic_salary' => $basicSalary,
                    'epf'          => $epf,
                    'etf'          => $etf,
                    'net_salary'   => $netSalary,
                ]
            );
        }

        return redirect()->route('payroll.index', ['month' => $month, 'year' => $year])
            ->with('success', 'Payroll generated successfully!');
    }

    public function paysheet($id)
    {
        $payroll = Payroll::with('employee.site')->findOrFail($id);
        if (!Auth::user()->canAccessSite($payroll->employee?->site_id)) {
            abort(403, 'Unauthorized access to this paysheet.');
        }

        return view('payroll.paysheet', compact('payroll'));
    }

    public function markAsPaid($id)
    {
        $payroll = Payroll::findOrFail($id);
        $payroll->update(['status' => 'Paid', 'paid_at' => Carbon::now()]);

        return redirect()->back()->with('success', 'Marked as Paid!');
    }
}
