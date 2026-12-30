<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        $data['phone'] = trim((string) ($data['phone'] ?? ''));
        $data['nic'] = strtoupper(trim((string) ($data['nic'] ?? '')));

        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (strtolower(trim((string) $value)) === strtolower(trim((string) config('app.admin_email')))) {
                        $fail('This email is reserved for the system Admin.');
                    }
                },
            ],
            'job_role' => ['required', 'in:Site Engineer,Site Supervisor'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(?:0\d{2}[\s-]?\d{3}[\s-]?\d{4}|\+94[\s-]?\d{2}[\s-]?\d{3}[\s-]?\d{4})$/'],
            'nic' => ['required', 'string', 'max:20', 'regex:/^(?:\d{9}[vVxX]|\d{12})$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Enter a valid 10-digit phone number (e.g. 0771234567 or 077 123 4567).',
            'nic.required' => 'NIC number is required.',
            'nic.regex' => 'Enter a valid NIC number (9 digits + V/X or 12 digits).',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @return User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => trim((string) $data['phone']),
            'nic' => strtoupper(trim((string) $data['nic'])),
            'role' => $data['job_role'],
            'job_role' => $data['job_role'],
            'joined_date' => now()->toDateString(),
            'status' => 'pending',
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Register a Site Engineer / Site Supervisor account and hold login until Admin approves.
     */
    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered($this->create($request->all())));

        return redirect()->route('login')
            ->with('status', 'Registration successful! Please wait for Admin approval before logging in.');
    }
}
