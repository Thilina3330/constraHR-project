@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0" style="color: #0B1F3A;">Worker Profile</h3>
        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary btn-sm">Back to Workforce</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 64px; height: 64px;">
                {{ strtoupper(substr($employee->name, 0, 2)) }}
            </div>
            <div>
                <h4 class="fw-bold mb-1" style="color: #0B1F3A;">{{ $employee->name }}</h4>
                <div class="text-muted small">{{ $employee->role }} &bull; Employee ID: {{ str_pad($employee->id, 3, '0', STR_PAD_LEFT) }}</div>
                <div class="text-primary small">{{ $employee->site->site_name ?? 'Unassigned Site' }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-3">Attendance Summary</h6>
                    <div class="d-flex gap-5">
                        <div>
                            <div class="small text-muted">Present</div>
                            <h3 class="fw-bold text-success mb-0">{{ $presentDays }} days</h3>
                        </div>
                        <div>
                            <div class="small text-muted">Absent</div>
                            <h3 class="fw-bold text-danger mb-0">{{ $absentDays }} days</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-3">Recent Activity</h6>
                    @if($lastAttendance)
                        <div class="small text-muted">Last attendance</div>
                        <div class="fw-semibold mb-2">{{ $lastAttendance->date }} &bull; {{ $lastAttendance->check_in ?? 'Recorded' }}</div>
                        <span class="badge bg-success text-capitalize">{{ $lastAttendance->status }}</span>
                    @else
                        <p class="text-muted small mb-0">No attendance records yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
