@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0B1F3A;">Daily Progress Records</h3>
            <p class="text-muted mb-0">View all recorded site progress updates.</p>
        </div>
        <a href="{{ route('progress.create') }}" class="btn btn-warning fw-semibold">
            + Update Daily Progress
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
                            <th>Date</th>
                            <th>Site</th>
                            <th>Progress</th>
                            <th>Completed Work</th>
                            <th>Workers</th>
                            <th>Issues / Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($updates as $update)
                            <tr>
                                <td>{{ $update->date }}</td>
                                <td class="fw-semibold">{{ $update->site_name }}</td>
                                <td><span class="badge bg-warning text-dark">{{ $update->progress_percentage }}%</span></td>
                                <td>{{ $update->completed_work }}</td>
                                <td>{{ $update->workers_present }}</td>
                                <td>{{ $update->issues ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No progress updates recorded yet.
                                    <a href="{{ route('progress.create') }}">Add the first update</a>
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