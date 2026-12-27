<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Site;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $monthStart = Carbon::now()->startOfMonth()->toDateString();

        $totalWorkers = Schema::hasTable('employees') ? DB::table('employees')->count() : 0;
        $totalSites = Schema::hasTable('sites') ? DB::table('sites')->count() : 0;

        $presentToday = 0;
        $lateToday = 0;
        if (Schema::hasTable('attendances')) {
            $presentToday = DB::table('attendances')
                ->whereDate('date', $today)
                ->where('status', 'present')
                ->count();

            $lateToday = DB::table('attendances')
                ->whereDate('date', $today)
                ->where('status', 'late')
                ->count();
        }

        $absentToday = max(0, $totalWorkers - ($presentToday + $lateToday));

        $sites = Schema::hasTable('sites')
            ? Site::with('tasks')->limit(5)->get()
            : collect();

        if (Schema::hasTable('sites') && Schema::hasColumn('sites', 'progress')) {
            $avgProgress = round((float) (DB::table('sites')->avg('progress') ?? 0));
        } else {
            $avgProgress = $sites->count() > 0
                ? round((float) $sites->avg('progress_percentage'))
                : 0;
        }

        $monthlyExpenses = 0.0;
        if (Schema::hasTable('site_expenses')) {
            $monthlyExpenses = (float) DB::table('site_expenses')
                ->whereDate('expense_date', '>=', $monthStart)
                ->sum('amount');
        } elseif (Schema::hasTable('expenses')) {
            $monthlyExpenses = (float) DB::table('expenses')
                ->whereDate('expense_date', '>=', $monthStart)
                ->sum('amount');
        }

        $recentActivities = Schema::hasTable('activity_logs')
            ? DB::table('activity_logs')->orderByDesc('created_at')->limit(5)->get()
            : collect();

        return response()
            ->view('home', compact(
                'totalWorkers',
                'totalSites',
                'presentToday',
                'lateToday',
                'absentToday',
                'avgProgress',
                'monthlyExpenses',
                'recentActivities',
                'sites'
            ))
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }
}
