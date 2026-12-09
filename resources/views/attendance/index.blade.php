@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Attendance Management</h4>
            <p class="text-muted small mb-0">Attendance records are linked to employee QR scans.</p>
        </div>
        <a href="{{ route('attendance.scanner') }}" class="btn btn-warning text-dark fw-semibold px-4">Scan QR</a>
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
            <h6 class="fw-bold mb-0">Today's Attendance</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Employee</th>
                            <th>QR ID</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendances as $record)
                            <tr>
                                <td class="ps-4 fw-semibold">
                                    <a href="{{ route('employees.attendance', $record->employee_id) }}" class="text-decoration-none text-dark">
                                        {{ $record->employee->name }}
                                    </a>
                                </td>
                                <td class="text-muted small">{{ $record->employee->qr_code }}</td>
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
                                <td colspan="5" class="text-center py-4 text-muted">No attendance records for today yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
