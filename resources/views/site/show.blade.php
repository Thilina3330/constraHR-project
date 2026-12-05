@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0B1F3A;">{{ $site->site_name }}</h3>
            <p class="text-muted mb-0">{{ $site->location }} &bull; Active Project</p>
        </div>
        <a href="{{ url('/view-site') }}" class="btn btn-outline-secondary btn-sm">Back to Sites</a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Project Overview</h6>
                    <h2 class="fw-bold mb-2" style="color: #0B1F3A;">{{ $site->progress ?? 0 }}%</h2>
                    <div class="progress mb-2" style="height: 10px;">
                        <div class="progress-bar bg-warning" style="width: {{ $site->progress ?? 0 }}%;"></div>
                    </div>
                    <small class="text-muted">{{ $workers->count() }} Workers Assigned</small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Site Information</h6>
                    <div class="small mb-1"><strong>Start:</strong> {{ $site->start_date }}</div>
                    <div class="small mb-1"><strong>End:</strong> {{ $site->end_date }}</div>
                    <div class="small"><strong>Budget:</strong> Rs. {{ number_format($site->budget ?? 0, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Workers on Site</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($workers as $worker)
                            <tr>
                                <td>{{ str_pad($worker->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="fw-semibold">{{ $worker->name }}</td>
                                <td>{{ $worker->role }}</td>
                                <td>{{ $worker->phone }}</td>
                                <td>
                                    <a href="{{ route('employees.show', $worker->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No workers assigned to this site.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
