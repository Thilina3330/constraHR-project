@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Employee Attendance</h4>
        <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-outline-secondary btn-sm">← Back to Profile</a>
    </div>

    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-body p-4 d-flex align-items-center gap-4">
            <div class="rounded-circle bg-light text-dark fw-bold d-flex align-items-center justify-content-center border"
                 style="width: 64px; height: 64px; font-size: 1.25rem;">
                {{ strtoupper(substr($employee->name, 0, 2)) }}
            </div>
            <div>
                <h5 class="fw-bold mb-1">{{ $employee->name }}</h5>
                <div class="text-muted small">{{ $employee->employee_code }} &bull; {{ $employee->qr_code }}</div>
                <div class="text-primary small fw-semibold">
                    {{ $employee->role }} &bull; {{ $employee->site ? ($employee->site->Site_name ?? $employee->site->site_name) : 'Unassigned' }}
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body">
                    <div class="text-muted small">Present</div>
                    <div class="fs-2 fw-bold text-success">{{ $presentCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body">
                    <div class="text-muted small">Absent</div>
                    <div class="fs-2 fw-bold text-danger">{{ $absentCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body">
                    <div class="text-muted small">Late</div>
                    <div class="fs-2 fw-bold text-warning">{{ $lateCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="fw-bold mb-0">Attendance History</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendances as $record)
                            <tr>
                                <td class="ps-4">{{ \Carbon\Carbon::parse($record->date)->format('Y/m/d') }}</td>
                                <td>{{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('H:i') : '—' }}</td>
                                <td>{{ $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('H:i') : '—' }}</td>
                                <td>
                                    @if($record->status === 'Present')
                                        <span class="badge bg-success bg-opacity-10 text-success">Present</span>
                                    @elseif($record->status === 'Late')
                                        <span class="badge bg-warning bg-opacity-10 text-warning">Late</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger">Absent</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No attendance records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
