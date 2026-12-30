@extends('layouts.app')

@section('content')
<style>
    .card-header{
       background-color: #082544;
       color:white;

    }

    .logo_1{
        text-align: center;
        margin-top: 15px;
    }
</style>


<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 ">
            <div class="card">

                <div class="card-header" >{{ __('Sign Up') }}</div>

            <div class='logo_1'>
                <img src="{{asset('images/logo_1.png')}}" alt="Logo" class="img-fluid" style="max-height: 140px;">
            </div>
               
               <h1 class="text-center mt-2">Welcome to ConstraHR</h1> 


                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="phone" class="col-md-4 col-form-label text-md-end">{{ __('Phone Number') }}</label>

                            <div class="col-md-6">
                                <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="07X XXX XXXX" pattern="(0[0-9]{2}[\s-]?[0-9]{3}[\s-]?[0-9]{4}|\+94[\s-]?[0-9]{2}[\s-]?[0-9]{3}[\s-]?[0-9]{4})" title="Enter a valid 10-digit phone number (e.g. 0771234567)" required>

                                @error('phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="nic" class="col-md-4 col-form-label text-md-end">{{ __('NIC Number') }}</label>

                            <div class="col-md-6">
                                <input id="nic" type="text" class="form-control @error('nic') is-invalid @enderror" name="nic" value="{{ old('nic') }}" placeholder="e.g. 199512345678 or 951234567V" pattern="([0-9]{9}[vVxX]|[0-9]{12})" title="Enter a valid NIC (9 digits + V/X or 12 digits)" required>

                                @error('nic')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="job_role" class="col-md-4 col-form-label text-md-end">{{ __('Role') }}</label>

                            <div class="col-md-6">
                                <select id="job_role" name="job_role" class="form-select @error('job_role') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('job_role') ? '' : 'selected' }}>Select your role</option>
                                    <option value="Site Engineer" {{ old('job_role') == 'Site Engineer' ? 'selected' : '' }}>Site Engineer</option>
                                    <option value="Site Supervisor" {{ old('job_role') == 'Site Supervisor' ? 'selected' : '' }}>Site Supervisor</option>
                                </select>

                                @error('job_role')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                               <center> <button type="submit" class="btn btn-primary"  style="background-color:#F59A00;">
                                    {{ __('Register') }}
                                </button></center>
                            </div>
                        </div>
                        <!-- Already have an account link -->
                        <div class="text-center mt-3">
                            <span class="text-muted">Already have an account?</span> 
                            <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #0c0fbb;">Login here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
