@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0B1F3A;">Leave Management</h3>
            <p class="text-muted mb-0">View and manage employee leave requests.</p>
        </div>
        <a href="{{ route('leaves.create') }}" class="btn btn-warning fw-semibold">
            + Add Leave
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Employee / User</th>
                            <th>Leave Type</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Days</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaves as $leave)
                            <tr>
                                <td class="fw-semibold">
                                    @if($leave->employee)
                                        {{ $leave->employee->name }}
                                        @if(!empty($leave->employee->employee_id))
                                            <span class="badge bg-secondary font-monospace ms-1">{{ $leave->employee->employee_id }}</span>
                                        @endif
                                        @if(!empty($leave->employee->designation ?? $leave->employee->role))
                                            <br><small class="text-muted">{{ $leave->employee->designation ?? $leave->employee->role }}</small>
                                        @endif
                                    @elseif($leave->user)
                                        {{ $leave->user->name }}
                                        <span class="badge bg-secondary font-monospace ms-1">{{ $leave->user->userCode() }}</span>
                                        <br><small class="text-muted">{{ $leave->user->roleName() }} (User)</small>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="text-capitalize">{{ $leave->leave_type }}</td>
                                <td>{{ $leave->start_date }}</td>
                                <td>{{ $leave->end_date }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $leave->total_days }} {{ $leave->total_days == 1 ? 'day' : 'days' }}
                                    </span>
                                </td>
                                <td>{{ $leave->reason ?: '-' }}</td>
                                <td>
                                    @if($leave->status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($leave->status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($leave->status === 'pending')
                                        @if(Auth::user()->isAdmin())
                                            <div class="d-flex gap-1">
                                                <form action="{{ route('leaves.status', $leave->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                                </form>
                                                <form action="{{ route('leaves.status', $leave->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-muted small">Pending Admin Approval</span>
                                        @endif
                                    @else
                                        <span class="text-muted small">Reviewed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No leave requests recorded yet.
                                    <a href="{{ route('leaves.create') }}">Add the first leave request</a>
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
