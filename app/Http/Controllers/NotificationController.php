<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $notifications = DB::table('activity_logs')
            ->orderByDesc('created_at')
            ->limit(30)
            ->get();

        return view('notifications.index', compact('notifications'));
    }
}
