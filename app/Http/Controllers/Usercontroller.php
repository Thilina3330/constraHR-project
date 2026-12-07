<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Site;

class Usercontroller extends Controller
{
        public function index(){

           $users = User::with('site')->get();
           return view('user_management.view_user', compact('users'));


        }

        public function create()
        {
            $sites = Site::all();
            return view('user_management.create_user', compact('sites'));
        }

        public function store(Request $request)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'site_id' => 'nullable|exists:sites,Site_id',
                'nic' => 'required|string|max:50',
                'job_role' => 'required|string|max:100',
                'joined_date' => 'required|date',
            ]);

            User::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'site_id' => $request->site_id,
                'nic' => $request->nic,
                'job_role' => $request->job_role,
                'joined_date' => $request->joined_date,
            ]);

            return redirect()->route('users.index')->with('success', 'User registered successfully!');
        }

        public function destroy($id)
        {
            if (Auth::id() == $id) {
                return redirect()->route('users.index')->with('error', 'You cannot delete your own active account.');
            }

            $user = User::findOrFail($id);
            $user->delete();

            return redirect()->route('users.index')->with('success', 'User deleted successfully!');
        }

}
