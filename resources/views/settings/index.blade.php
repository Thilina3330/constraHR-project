@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <h3 class="fw-bold mb-4" style="color: #0B1F3A;">Supervisor Settings</h3>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Account Preferences</h5>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span>Email Notifications</span>
                <span class="badge bg-success">ON</span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <span>Daily Site Reminders</span>
                <span class="badge bg-success">ON</span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1" style="color: #0B1F3A;">Session</h5>
                <div class="text-muted small">Logout from current session</div>
            </div>
            <a href="{{ route('logout') }}" class="btn btn-warning fw-semibold"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>
        </div>
    </div>
</div>
@endsection
