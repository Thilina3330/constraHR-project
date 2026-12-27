<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();
        $assignedSiteIds = $isAdmin ? [] : ($user ? $user->assignedSiteIds() : []);

        $totalWorkers = 0;
        if (Schema::hasTable('employees')) {
            $workersQuery = DB::table('employees');
            if (!$isAdmin) {
                $workersQuery->whereIn('site_id', $assignedSiteIds);
            }
            $totalWorkers = $workersQuery->count();
        }

        $totalSites = 0;
        if (Schema::hasTable('sites')) {
            $sitesCountQuery = DB::table('sites');
            if (!$isAdmin) {
                $sitesCountQuery->whereIn('Site_id', $assignedSiteIds);
            }
            $totalSites = $sitesCountQuery->count();
        }

        $presentToday = 0;
        $lateToday = 0;
        if (Schema::hasTable('attendances')) {
            $presentQuery = DB::table('attendances')
                ->join('employees', 'attendances.employee_id', '=', 'employees.id')
                ->whereDate('attendances.date', $today)
                ->where('attendances.status', 'present');

            $lateQuery = DB::table('attendances')
                ->join('employees', 'attendances.employee_id', '=', 'employees.id')
                ->whereDate('attendances.date', $today)
                ->where('attendances.status', 'late');

            if (!$isAdmin) {
                $presentQuery->whereIn('employees.site_id', $assignedSiteIds);
                $lateQuery->whereIn('employees.site_id', $assignedSiteIds);
            }

            $presentToday = $presentQuery->count();
            $lateToday = $lateQuery->count();
        }

        $absentToday = max(0, $totalWorkers - ($presentToday + $lateToday));

        $sites = collect();
        if (Schema::hasTable('sites')) {
            $sitesQuery = Site::with('tasks');
            if (!$isAdmin) {
                $sitesQuery->whereIn('Site_id', $assignedSiteIds);
            }
            $sites = $sitesQuery->limit(5)->get();
        }

        if (Schema::hasTable('sites') && Schema::hasColumn('sites', 'progress')) {
            $avgProgressQuery = DB::table('sites');
            if (!$isAdmin) {
                $avgProgressQuery->whereIn('Site_id', $assignedSiteIds);
            }
            $avgProgress = round((float) ($avgProgressQuery->avg('progress') ?? 0));
        } else {
            $avgProgress = $sites->count() > 0
                ? round((float) $sites->avg('progress_percentage'))
                : 0;
        }

        $monthlyExpenses = 0.0;
        if (Schema::hasTable('site_expenses')) {
            $expensesQuery = DB::table('site_expenses')
                ->whereDate('expense_date', '>=', $monthStart);
            if (!$isAdmin) {
                $expensesQuery->whereIn('site_id', $assignedSiteIds);
            }
            $monthlyExpenses = (float) $expensesQuery->sum('amount');
        } elseif (Schema::hasTable('expenses')) {
            $expensesQuery = DB::table('expenses')
                ->whereDate('expense_date', '>=', $monthStart);
            if (!$isAdmin && Schema::hasColumn('expenses', 'site_id')) {
                $expensesQuery->whereIn('site_id', $assignedSiteIds);
            }
            $monthlyExpenses = (float) $expensesQuery->sum('amount');
        }

        $recentActivities = collect();
        if (Schema::hasTable('activity_logs')) {
            $activitiesQuery = DB::table('activity_logs');
            if (!$isAdmin && Schema::hasColumn('activity_logs', 'site_id')) {
                $activitiesQuery->whereIn('site_id', $assignedSiteIds);
            }
            $recentActivities = $activitiesQuery->orderByDesc('created_at')->limit(5)->get();
        }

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
