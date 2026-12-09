<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Site;
use App\Models\Employee;
use App\Models\SiteTask;

class SiteController extends Controller
{
    public function index()
    {
        return view("site.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'location' => 'required|string|max:50',
            'budget' => 'nullable|numeric',
            'site_engineer_id' => 'required',
        ]);

        Site::create($request->all());
        return redirect()->route('site.view')->with('success', 'Site created successfully!');
    }

    // Desktop - 17: My Construction Sites List (Real Worker Counts)
    public function viewSite()
    {
        $sites = Site::with('tasks')->withCount('employees')->get();

        $activeSitesCount = $sites->count();
        $totalWorkers = Employee::count();
        $avgProgress = $sites->count() > 0 ? $sites->avg(fn($s) => $s->progress_percentage) : 0;

        return view('site.view', compact('sites', 'activeSitesCount', 'totalWorkers', 'avgProgress'));
    }

    // Desktop - 18: Site Details View (Real Workers & Today's Attendance)
    public function show($id)
    {
        $site = Site::with(['tasks', 'expenses', 'employees'])->findOrFail($id);

        $completedTasks = $site->tasks->where('status', 'completed');
        $inProgressTasks = $site->tasks->where('status', 'in_progress');
        $pendingTasks = $site->tasks->where('status', 'pending');

        $recentExpenses = $site->expenses()->latest()->take(5)->get();
        $totalSiteExpense = $site->expenses()->sum('amount');

        $workersCount = $site->employees->count();
        $presentToday = DB::table('attendances')
            ->where('site_id', $site->Site_id)
            ->whereDate('date', Carbon::today()->toDateString())
            ->count();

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
        $task->update(['status' => $request->status]);

        $this->syncSiteProgress($task->site_id);

        return redirect()->back()->with('success', 'Activity status updated!');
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