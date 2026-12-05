@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color: #0B1F3A;">Leave Management</h3>
        <p class="text-muted mb-0">Record and manage employee leave requests.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="color: #0B1F3A;">New Leave Request</h5>
            <form action="{{ route('leaves.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Worker</label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">Select worker</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->role }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Leave Type</label>
                        <select name="leave_type" class="form-select" required>
                            <option value="Annual">Annual</option>
                            <option value="Sick">Sick</option>
                            <option value="Casual">Casual</option>
                            <option value="Unpaid">Unpaid</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Reason</label>
                    <input type="text" name="reason" class="form-control" placeholder="Optional reason">
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-warning fw-semibold">Submit Request</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Leave Requests</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Worker</th>
                            <th>Type</th>
                            <th>Dates</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaves as $leave)
                            <tr>
                                <td class="fw-semibold">{{ $leave->employee_name }}</td>
                                <td>{{ $leave->leave_type }}</td>
                                <td>{{ $leave->start_date }} to {{ $leave->end_date }}</td>
                                <td>
                                    <span class="badge bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning text-dark') }} text-capitalize">
                                        {{ $leave->status }}
                                    </span>
                                </td>
                                <td>
                                    @if($leave->status === 'pending')
                                        <form action="{{ route('leaves.status', $leave->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                        <form action="{{ route('leaves.status', $leave->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button class="btn btn-sm btn-danger">Reject</button>
                                        </form>
                                    @else
                                        <span class="text-muted small">Processed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No leave requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
