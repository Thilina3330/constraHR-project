@extends('layouts.app')

@section('content')
<div class="container-fluid py-3 px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">👥 Users & Roles</h4>
            <small class="text-muted">Manage system users, roles, and assigned sites</small>
        </div>
        <a href="{{ route('users.create') }}" class="btn text-white fw-bold px-4" style="background-color: #F59E0B;">
            + Add New User
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Users List Table -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Full Name</th>
                            <th>Phone Number</th>
                            <th>Assigned Site</th>
                            <th>NIC / Employee ID</th>
                            <th>Job Role</th>
                            <th>Joined Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>
                                <td class="fw-bold">
                                    {{ $user->name }}
                                    @if (Auth::id() === $user->id)
                                        <span class="badge bg-warning text-dark ms-1">You</span>
                                    @endif
                                    @if ($user->email)
                                        <div class="text-muted fw-normal small">{{ $user->email }}</div>
                                    @endif
                                </td>
                                <td>{{ $user->phone ?? 'N/A' }}</td>
                                <td>{{ $user->site->Site_name ?? $user->site->site_name ?? 'N/A' }}</td>
                                <td>{{ $user->nic ?? 'N/A' }}</td>
                                <td>
                                    @if ($user->job_role)
                                        <span class="badge bg-warning text-dark">{{ $user->job_role }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ $user->joined_date ?? ($user->created_at ? $user->created_at->format('Y-m-d') : 'N/A') }}</td>
                                <td class="text-center">
                                    @if (Auth::id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold px-3">
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">Active Session</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <p class="mb-2 fs-5">No users found.</p>
                                    <a href="{{ route('users.create') }}" class="btn btn-warning fw-semibold">+ Add First User</a>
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
