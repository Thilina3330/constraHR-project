@extends('layouts.app')

@section('content')
<div class="container-fluid py-3 px-4">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">📋 Daily Attendance Report</h4>
            <small class="text-muted">Date: <strong class="text-dark">{{ date('l, d F Y', strtotime($date)) }}</strong></small>
        </div>
        <div class="d-flex gap-2">
            <!-- Filter by Date Form -->
            <form action="{{ route('attendance.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm" onchange="this.form.submit()">
            </form>
            <a href="{{ route('attendance.scanner') }}" class="btn fw-semibold px-4 text-white" style="background-color: #F59E0B;">
                📷 Open QR Scanner
            </a>
        </div>
    </div>

    <!-- Summary Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <span class="text-muted small fw-semibold">Total Workers</span>
                <h3 class="fw-bold mt-2 text-dark">{{ $totalEmployees }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <span class="text-muted small fw-semibold">Present Today</span>
                <h3 class="fw-bold mt-2 text-success">{{ $presentToday }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <span class="text-muted small fw-semibold">Checked Out</span>
                <h3 class="fw-bold mt-2 text-primary">{{ $checkedOutToday }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <span class="text-muted small fw-semibold">Absent</span>
                <h3 class="fw-bold mt-2 text-danger">{{ $absentToday }}</h3>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-0 pt-3 px-4">
            <h5 class="fw-bold mb-0">Attendance Log ({{ $date }})</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Emp ID</th>
                            <th>Employee Name</th>
                            <th>Role / Designation</th>
                            <th>Site Location</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendances as $att)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>
                                <td><span class="badge bg-secondary font-monospace">{{ $att->employee->employee_code }}</span></td>
                                <td class="fw-bold">{{ $att->employee->name }}</td>
                                <td><span class="badge bg-warning text-dark">{{ $att->employee->role ?? $att->employee->designation ?? 'N/A' }}</span></td>
                                <td>{{ $att->site ? ($att->site->Site_name ?? $att->site->site_name) : 'Not Assigned' }}</td>
                                <td class="text-success fw-bold">{{ date('h:i A', strtotime($att->check_in)) }}</td>
                                <td>
                                    @if ($att->check_out)
                                        <span class="text-primary fw-bold">{{ date('h:i A', strtotime($att->check_out)) }}</span>
                                    @else
                                        <span class="badge bg-secondary">On-Site</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-success">Present</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <p class="mb-2 fs-5">No attendance records found for this date.</p>
                                    <a href="{{ route('attendance.scanner') }}" class="btn btn-warning fw-semibold">+ Start Scanning QR Codes</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection