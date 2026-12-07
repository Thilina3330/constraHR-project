@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0B1F3A;">Daily Progress Update</h3>
            <p class="text-muted mb-0">Record today's work and site progress.</p>
        </div>
        <a href="{{ route('progress.index') }}" class="btn btn-outline-secondary btn-sm">
            ← View Progress History
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('progress.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Site</label>
                        <select name="site_id" class="form-select" required>
                            <option value="">Select site</option>
                            @foreach($sites as $site)
                                <option value="{{ $site->Site_id }}" {{ old('site_id') == $site->Site_id ? 'selected' : '' }}>
                                    {{ $site->Site_name ?? $site->site_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Progress (%)</label>
                        <input type="number" name="progress_percentage" class="form-control" min="0" max="100" value="{{ old('progress_percentage') }}" placeholder="75" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Workers Present</label>
                        <input type="number" name="workers_present" class="form-control" min="0" value="{{ old('workers_present') }}" placeholder="14">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Completed Work</label>
                    <input type="text" name="completed_work" class="form-control" value="{{ old('completed_work') }}" placeholder="e.g. Foundation work completed" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Issues / Remarks</label>
                    <textarea name="issues" class="form-control" rows="3" placeholder="Enter issues or remarks">{{ old('issues') }}</textarea>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-warning fw-semibold">Save Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection