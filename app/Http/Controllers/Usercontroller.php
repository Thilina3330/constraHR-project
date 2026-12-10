<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Site;

class Usercontroller extends Controller
{
        public function index(){

           $users = User::with('site')->latest()->get();
           $sites = Site::all();
           return view('user_management.view_user', compact('users', 'sites'));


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
                'email' => 'nullable|email|max:255|unique:users,email',
                'password' => 'nullable|string|min:8',
                'phone' => 'required|string|max:20',
                'site_id' => 'nullable|exists:sites,Site_id',
                'nic' => 'required|string|max:50',
                'job_role' => 'required|in:Site Supervisor,Site Engineer,Project Manager,Quantity Surveyor,HR Officer',
                'joined_date' => 'required|date',
            ]);

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->filled('password') ? Hash::make($request->password) : null,
                'phone' => $request->phone,
                'site_id' => $request->site_id,
                'nic' => $request->nic,
                'role' => $request->job_role,
                'job_role' => $request->job_role,
                'joined_date' => $request->joined_date,
                'status' => 'approved',
            ]);

            return redirect()->route('users.index')->with('success', 'User registered and approved successfully!');
        }

        public function approve(Request $request, $id)
        {
            $request->validate([
                'site_id' => 'nullable|exists:sites,Site_id',
            ]);

            $user = User::findOrFail($id);
            $data = ['status' => 'approved'];
            if ($request->filled('site_id')) {
                $data['site_id'] = $request->site_id;
            }
            $user->update($data);

            return redirect()->route('users.index')->with('success', $user->name . ' approved successfully!');
        }

        public function reject($id)
        {
            $user = User::findOrFail($id);
            if ($user->isAdmin()) {
                return redirect()->route('users.index')->with('error', 'You cannot reject the Admin account.');
            }

            $user->update(['status' => 'rejected']);

            return redirect()->route('users.index')->with('success', $user->name . ' has been rejected.');
        }

        public function destroy($id)
        {
            $user = User::findOrFail($id);
            if (Auth::id() == $id || $user->isAdmin()) {
                return redirect()->route('users.index')->with('error', 'You cannot delete the Admin or your own active account.');
            }

            $user->delete();

            return redirect()->route('users.index')->with('success', 'User deleted successfully!');
        }

}
