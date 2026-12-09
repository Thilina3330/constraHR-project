<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Site;
use App\Models\SiteExpense;

class SiteExpenseController extends Controller
{
    // Desktop - 22: Site Expenses Screen
    public function index()
    {
        // සියලුම Expenses අලුත්ම ඒවා මුලින් එන සේ ලබා ගැනීම
        $recentExpenses = SiteExpense::with('site')->latest()->get();
        
        // මුළු වියදම (Total Expenses)
        $totalExpenses = SiteExpense::sum('amount');

        // එක් එක් Site එක අනුව වියදම් එකතුව (Kegalle, Colombo cards සඳහා)
        $sitesWithExpenses = Site::withSum('expenses', 'amount')->get();

        return view('expenses.index', compact('recentExpenses', 'totalExpenses', 'sitesWithExpenses'));
    }

    /**
     * Show the form to add a new site expense with optional bill photo.
     */
    public function create()
    {
        $sites = Site::all();
        return view('expenses.create', compact('sites'));
    }

    // අලුත් Expense එකක් Save කිරීම
    public function store(Request $request)
    {
        $request->validate([
            'site_id' => 'required|exists:sites,Site_id',
            'expense_date' => 'required|date',
            'category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'bill_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $data = $request->only(['site_id', 'expense_date', 'category', 'amount', 'description']);

        if ($request->hasFile('bill_photo')) {
            $data['bill_photo'] = $request->file('bill_photo')->store('expense_bills', 'public');
        }

        SiteExpense::create($data);

        return redirect()->route('expenses.index')->with('success', 'Expense recorded successfully!');
    }
}