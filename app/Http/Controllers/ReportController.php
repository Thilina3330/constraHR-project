<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalEmployees = DB::table('employees')->count();
        $totalSites = DB::table('sites')->count();
        $totalExpenses = DB::table('site_expenses')->sum('amount');
        $totalPayroll = Payroll::sum('net_salary');
        $todayAttendance = DB::table('attendances')->whereDate('date', now()->toDateString())->count();

        $siteExpenses = DB::table('site_expenses')
            ->join('sites', 'site_expenses.site_id', '=', 'sites.Site_id')
            ->select('sites.Site_name', DB::raw('SUM(site_expenses.amount) as total_amount'))
            ->groupBy('sites.Site_name')
            ->get();

        return view('reports.index', compact(
            'totalEmployees',
            'totalSites',
            'totalExpenses',
            'totalPayroll',
            'todayAttendance',
            'siteExpenses'
        ));
    }
}
