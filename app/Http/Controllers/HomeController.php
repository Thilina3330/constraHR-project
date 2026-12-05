<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $today = Carbon::today()->toDateString();
        $monthStart = Carbon::now()->startOfMonth()->toDateString();

        $totalWorkers = DB::table('employees')->count();
        $totalSites = DB::table('sites')->count();

        $presentToday = DB::table('attendances')
            ->whereDate('date', $today)
            ->where('status', 'present')
            ->count();

        $lateToday = DB::table('attendances')
            ->whereDate('date', $today)
            ->where('status', 'late')
            ->count();

        $absentToday = max(0, $totalWorkers - ($presentToday + $lateToday));

        $avgProgress = round((float) (DB::table('sites')->avg('progress') ?? 0));

        $monthlyExpenses = (float) DB::table('expenses')
            ->whereDate('expense_date', '>=', $monthStart)
            ->sum('amount');

        $recentActivities = DB::table('activity_logs')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $sites = DB::table('sites')->limit(5)->get();

        return view('home', compact(
            'totalWorkers',
            'totalSites',
            'presentToday',
            'lateToday',
            'absentToday',
            'avgProgress',
            'monthlyExpenses',
            'recentActivities',
            'sites'
        ));
    }
}
