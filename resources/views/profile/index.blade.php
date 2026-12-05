@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <h3 class="fw-bold mb-4" style="color: #0B1F3A;">My Profile</h3>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 64px; height: 64px;">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <h4 class="fw-bold mb-1" style="color: #0B1F3A;">{{ $user->name }}</h4>
                <div class="text-warning small fw-semibold">{{ $user->role ?? 'Supervisor' }}</div>
                <div class="text-muted small">{{ $user->email }}</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Profile Information</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small">Full Name</div>
                    <div class="fw-semibold">{{ $user->name }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Phone</div>
                    <div class="fw-semibold">{{ $user->phone ?? 'Not set' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Role</div>
                    <div class="fw-semibold">{{ $user->role ?? 'Supervisor' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Assigned Sites</div>
                    <div class="fw-semibold">{{ $assignedSites }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
