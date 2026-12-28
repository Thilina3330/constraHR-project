<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\Models\Site;
use App\Models\Employee;
use App\Models\SiteTask;
use App\Models\User;

class SiteController extends Controller
{
    public function index()
    {
        $siteEngineers = User::approvedWithRole('Site Engineer')
            ->orderBy('name')
            ->get();

        $siteSupervisors = User::approvedWithRole('Site Supervisor')
            ->orderBy('name')
            ->get();

        return view('site.create', compact('siteEngineers', 'siteSupervisors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'location' => 'required|string|max:50',
            'budget' => 'nullable|numeric',
            'site_engineer_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id'),
                $this->approvedRoleRule('Site Engineer'),
            ],
            'site_supervisor_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id'),
                $this->approvedRoleRule('Site Supervisor'),
            ],
        ]);

        $site = Site::create([
            'Site_name' => $validated['site_name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'location' => $validated['location'],
            'budget' => $validated['budget'] ?? 0,
            'site_engineer_id' => $validated['site_engineer_id'],
            'site_supervisor_id' => $validated['site_supervisor_id'] ?? null,
        ]);

        $engineer = User::find((int) $validated['site_engineer_id']);
        if ($engineer && empty($engineer->site_id)) {
            $engineer->update(['site_id' => $site->Site_id]);
        }

        if (!empty($validated['site_supervisor_id'])) {
            $supervisor = User::find((int) $validated['site_supervisor_id']);
            if ($supervisor && empty($supervisor->site_id)) {
                $supervisor->update(['site_id' => $site->Site_id]);
            }
        }

        return redirect()->route('site.view')->with('success', 'Site created successfully!');
    }

    // Desktop - 17: My Construction Sites List (Real Worker Counts)
    public function viewSite()
    {
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        $sitesQuery = Site::with(['tasks', 'siteEngineer', 'siteSupervisor'])->withCount('employees');

        if ($isAdmin) {
            $sites = $sitesQuery->get();
            $totalWorkers = Employee::count();
        } else {
            $assignedSiteIds = $user ? $user->assignedSiteIds() : [];
            $sites = $sitesQuery->whereIn('Site_id', $assignedSiteIds)->get();
            $totalWorkers = Employee::whereIn('site_id', $assignedSiteIds)->count();
        }

        $activeSitesCount = $sites->count();
        $avgProgress = $sites->count() > 0 ? $sites->avg(fn($s) => $s->progress_percentage) : 0;

        return view('site.view', compact('sites', 'activeSitesCount', 'totalWorkers', 'avgProgress'));
    }

    // Desktop - 18: Site Details View (Real Workers & Today's Attendance)
    public function show($id)
    {
        if (!Auth::user()->canAccessSite($id)) {
            abort(403, 'Unauthorized access to this site.');
        }

        $site = Site::with(['tasks', 'expenses', 'employees', 'siteEngineer', 'siteSupervisor'])->findOrFail($id);

        $completedTasks = $site->tasks->where('status', 'completed');
        $inProgressTasks = $site->tasks->where('status', 'in_progress');
        $pendingTasks = $site->tasks->where('status', 'pending');

        $recentExpenses = $site->expenses()->latest()->take(5)->get();
        $totalSiteExpense = $site->expenses()->sum('amount');

        $workersCount = $site->employees->count();
        $presentToday = Schema::hasTable('attendances')
            ? DB::table('attendances')
                ->where('site_id', $site->Site_id)
                ->whereDate('date', Carbon::today()->toDateString())
                ->count()
            : 0;

        return view('site.show', compact(
            'site',
            'completedTasks',
            'inProgressTasks',
            'pendingTasks',
            'recentExpenses',
            'totalSiteExpense',
            'workersCount',
            'presentToday'
        ));
    }

    // Site Details තුළින් අලුත් Activity / Task එකක් Save කිරීම
    public function storeTask(Request $request, $id)
    {
        if (!Auth::user()->canAccessSite($id)) {
            abort(403, 'Unauthorized access to this site.');
        }

        $site = Site::findOrFail($id);

        $request->validate([
            'task_name' => 'required|string|max:255',
            'status' => 'required|in:completed,in_progress,pending',
        ]);

        SiteTask::create([
            'site_id' => $site->Site_id,
            'task_name' => $request->task_name,
            'status' => $request->status,
        ]);

        $this->syncSiteProgress($site->Site_id);

        return redirect()->back()->with('success', 'Activity added successfully!');
    }

   
    public function updateTaskStatus(Request $request, $taskId)
    {
        $request->validate([
            'status' => 'required|in:completed,in_progress,pending',
        ]);

        $task = SiteTask::findOrFail($taskId);
        if (!Auth::user()->canAccessSite($task->site_id)) {
            abort(403, 'Unauthorized access to this site.');
        }

        $task->update(['status' => $request->status]);

        $this->syncSiteProgress($task->site_id);

        return redirect()->back()->with('success', 'Activity status updated!');
    }

    private function approvedRoleRule(string $role): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) use ($role): void {
            if ($value === null || $value === '') {
                return;
            }

            if (!User::approvedWithRole($role)->where('id', $value)->exists()) {
                $fail("The selected {$role} must be an Admin-approved {$role} account.");
            }
        };
    }

    private function syncSiteProgress($siteId)
    {
        $total = SiteTask::where('site_id', $siteId)->count();
        if ($total > 0) {
            $completed = SiteTask::where('site_id', $siteId)->where('status', 'completed')->count();
            $percentage = (int) round(($completed / $total) * 100);
            DB::table('sites')->where('Site_id', $siteId)->update(['progress' => $percentage]);
        }
    }
}