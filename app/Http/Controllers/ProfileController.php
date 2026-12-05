<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $assignedSites = DB::table('sites')->count();
        return view('profile.index', compact('user', 'assignedSites'));
    }

    public function settings()
    {
        $user = Auth::user();
        return view('settings.index', compact('user'));
    }
}
