<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProgressController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Page 1: Daily Progress Table View
    public function index()
    {
        $updates = DB::table('site_progress')
            ->join('sites', 'site_progress.site_id', '=', 'sites.Site_id')
            ->select('site_progress.*', 'sites.Site_name as site_name')
            ->orderByDesc('site_progress.date')
            ->orderByDesc('site_progress.created_at')
            ->get();

        return view('progress.index', compact('updates'));
    }

    // Page 2: Daily Progress Update Form
    public function create()
    {
        $sites = DB::table('sites')->get();

        return view('progress.create', compact('sites'));
    }

    // Save Daily Progress Update
    public function store(Request $request)
    {
        $request->validate([
            'site_id' => 'required|exists:sites,Site_id',
            'progress_percentage' => 'required|integer|min:0|max:100',
            'completed_work' => 'required|string|max:255',
            'issues' => 'nullable|string',
            'workers_present' => 'nullable|integer|min:0',
        ]);

        $now = Carbon::now();

        DB::table('site_progress')->insert([
            'site_id' => $request->site_id,
            'progress_percentage' => $request->progress_percentage,
            'completed_work' => $request->completed_work,
            'issues' => $request->issues,
            'workers_present' => $request->workers_present ?? 0,
            'date' => $now->toDateString(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('sites')
            ->where('Site_id', $request->site_id)
            ->update(['progress' => $request->progress_percentage]);

        return redirect()->route('progress.index')->with('success', 'Daily progress update saved!');
    }
}
