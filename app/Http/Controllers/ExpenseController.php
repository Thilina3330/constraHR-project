<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $totalThisMonth = (float) DB::table('expenses')
            ->whereDate('expense_date', '>=', $monthStart)
            ->sum('amount');

        $expenses = DB::table('expenses')
            ->leftJoin('sites', 'expenses.site_id', '=', 'sites.Site_id')
            ->select('expenses.*', 'sites.site_name')
            ->orderByDesc('expenses.expense_date')
            ->limit(25)
            ->get();

        return view('expenses.index', compact('totalThisMonth', 'expenses'));
    }

    public function create()
    {
        $sites = DB::table('sites')->get();
        return view('expenses.create', compact('sites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'site_id' => 'required|exists:sites,Site_id',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'reference' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $now = Carbon::now();

        DB::table('expenses')->insert([
            'site_id' => $request->site_id,
            'category' => $request->category,
            'amount' => $request->amount,
            'expense_date' => $request->expense_date,
            'reference' => $request->reference,
            'description' => $request->description,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Site expense recorded successfully!');
    }
}
