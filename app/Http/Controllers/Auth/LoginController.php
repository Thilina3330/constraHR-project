<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Enforce single-email Admin lock and Admin approval for other roles.
     */
    protected function authenticated(Request $request, $user)
    {
        $rawRole = strtolower(trim((string) ($user->job_role ?: $user->role)));

        if ($rawRole === 'admin') {
            if (!$user->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('error', 'Access denied: Only the authorized Admin account can sign in as Admin.');
            }

            return redirect()->intended($this->redirectPath());
        }

        if (!$user->isApproved()) {
            $status = strtolower(trim((string) $user->status));
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = $status === 'rejected'
                ? 'Your registration request was rejected by the Admin.'
                : 'Your account is pending Admin approval. Please wait until the Admin approves your account.';

            return redirect()->route('login')->with('error', $message);
        }

        return redirect()->intended($this->redirectPath());
    }
}
