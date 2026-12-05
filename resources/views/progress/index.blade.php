@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color: #0B1F3A;">Daily Progress Update</h3>
        <p class="text-muted mb-0">Record today's work and site progress.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('progress.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Site</label>
                        <select name="site_id" class="form-select" required>
                            <option value="">Select site</option>
                            @foreach($sites as $site)
                                <option value="{{ $site->Site_id }}">{{ $site->site_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Progress (%)</label>
                        <input type="number" name="progress_percentage" class="form-control" min="0" max="100" placeholder="75" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Workers Present</label>
                        <input type="number" name="workers_present" class="form-control" min="0" placeholder="14">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Completed Work</label>
                    <input type="text" name="completed_work" class="form-control" placeholder="e.g. Foundation work completed" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Issues / Remarks</label>
                    <textarea name="issues" class="form-control" rows="2" placeholder="Enter issues or remarks"></textarea>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-warning fw-semibold">Save Update</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Recent Progress Updates</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Site</th>
                            <th>Progress</th>
                            <th>Completed Work</th>
                            <th>Workers</th>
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No progress updates recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
