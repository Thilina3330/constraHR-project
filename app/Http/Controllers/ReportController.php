<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $type = $request->get('type', 'attendance');
        $sites = DB::table('sites')->get();

        $attendanceCount = DB::table('attendances')->count();
        $progressAvg = round((float) (DB::table('sites')->avg('progress') ?? 0));
        $totalExpenses = (float) DB::table('expenses')->sum('amount');

        return view('reports.index', compact('type', 'sites', 'attendanceCount', 'progressAvg', 'totalExpenses'));
    }
}
