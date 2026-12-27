@extends('layouts.app')

@section('content')
<div class="container-fluid py-3 px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">{{ $site->Site_name ?? $site->site_name }}</h4>
            <small class="text-muted">Site ID: #S-{{ str_pad($site->Site_id, 3, '0', STR_PAD_LEFT) }} | Status: <span class="badge bg-success-subtle text-success fw-bold">In Progress</span></small>
        </div>
        <a href="{{ route('site.view') }}" class="btn btn-outline-secondary btn-sm">← Back to Sites</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Project Overview Card -->
    <div class="card shadow-sm border-0 p-4 mb-4">
        <h6 class="fw-bold mb-3">Project Overview</h6>
        
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="progress flex-grow-1" style="height: 12px; background-color: #E5E7EB;">
                <div class="progress-bar rounded" role="progressbar" 
                     style="width: {{ $site->progress_percentage }}%; background-color: #F59E0B;"></div>
            </div>
            <span class="fw-bold text-muted">{{ $site->progress_percentage }}%</span>
        </div>

        <div class="row text-center border-top pt-3">
            <div class="col-md-4 border-end">
                <small class="text-muted d-block">Start Date</small>
                <strong class="fs-6">{{ $site->start_date }}</strong>
            </div>
            <div class="col-md-4 border-end">
                <small class="text-muted d-block">End Date</small>
                <strong class="fs-6">{{ $site->end_date }}</strong>
            </div>
            <div class="col-md-4">
                <small class="text-muted d-block">Budget</small>
                <strong class="fs-6 text-dark">Rs. {{ number_format($site->budget, 2) }}</strong>
            </div>
        </div>

        <div class="row text-center border-top mt-3 pt-3">
            <div class="col-md-6 border-end">
                <small class="text-muted d-block">Site Engineer</small>
                <strong class="fs-6">{{ $site->siteEngineer->name ?? 'Not Assigned' }}</strong>
            </div>
            <div class="col-md-6">
                <small class="text-muted d-block">Site Supervisor</small>
                <strong class="fs-6">{{ $site->siteSupervisor->name ?? 'Not Assigned' }}</strong>
            </div>
        </div>
    </div>

    <!-- Activities / Tasks Breakdown -->
    <div class="card shadow-sm border-0 p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h6 class="fw-bold mb-0">Site Activities / Tasks</h6>
            <button type="button" class="btn btn-sm text-white fw-semibold px-3" style="background-color: #F59E0B;" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                + Add Activity
            </button>
        </div>

        <div class="row">
            <!-- Completed -->
            <div class="col-md-6 mb-3">
                <h6 class="fw-bold mb-3 text-success">Completed Activities</h6>
                <ul class="list-unstyled">
                    @forelse($completedTasks as $task)
                        <li class="mb-2 d-flex justify-content-between align-items-center">
                            <span>
                                <span class="badge rounded-circle bg-success me-2" style="padding: 5px;"> </span> 
                                {{ $task->task_name }}
                            </span>
                            <form action="{{ route('site.tasks.status', $task->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="in_progress">
                                <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 11px;">Reopen</button>
                            </form>
                        </li>
                    @empty
                        <li class="text-muted small">No completed activities yet.</li>
                    @endforelse
                </ul>
            </div>

            <!-- In Progress / Pending -->
            <div class="col-md-6 mb-3">
                <h6 class="fw-bold mb-3 text-warning">In Progress / Pending Activities</h6>
                <ul class="list-unstyled">
                    @foreach($inProgressTasks as $task)
                        <li class="mb-2 d-flex justify-content-between align-items-center">
                            <span>
                                <span class="badge rounded-circle bg-warning me-2" style="padding: 5px;"> </span> 
                                {{ $task->task_name }} <small class="text-muted">(In Progress)</small>
                            </span>
                            <form action="{{ route('site.tasks.status', $task->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-sm btn-outline-success py-0 px-2" style="font-size: 11px;">✓ Complete</button>
                            </form>
                        </li>
                    @endforeach
                    @foreach($pendingTasks as $task)
                        <li class="mb-2 d-flex justify-content-between align-items-center">
                            <span>
                                <span class="badge rounded-circle bg-secondary me-2" style="padding: 5px;"> </span> 
                                {{ $task->task_name }} <small class="text-muted">(Pending)</small>
                            </span>
                            <div class="d-flex gap-1">
                                <form action="{{ route('site.tasks.status', $task->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="in_progress">
                                    <button type="submit" class="btn btn-sm btn-outline-warning text-dark py-0 px-2" style="font-size: 11px;">Start</button>
                                </form>
                                <form action="{{ route('site.tasks.status', $task->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="btn btn-sm btn-outline-success py-0 px-2" style="font-size: 11px;">✓ Complete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                    @if($inProgressTasks->isEmpty() && $pendingTasks->isEmpty())
                        <li class="text-muted small">No pending activities recorded.</li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <!-- Recent Expenses Table -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-0 pt-3 px-4">
            <h6 class="fw-bold mb-0">Recent Expenses</h6>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Category</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentExpenses as $exp)
                        <tr>
                            <td class="ps-4">{{ $exp->expense_date }}</td>
                            <td>{{ $exp->category }}</td>
                            <td class="fw-semibold">Rs. {{ number_format($exp->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-3 text-muted">No expenses recorded for this site yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bottom Stats (Real Data) -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 text-center">
                <span class="text-muted small fw-semibold">Assigned Workers</span>
                <h4 class="fw-bold mt-2">{{ $workersCount }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 text-center">
                <span class="text-muted small fw-semibold">Present Today</span>
                <h4 class="fw-bold mt-2 text-success">{{ $presentToday }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 text-center">
                <span class="text-muted small fw-semibold">Total Expense</span>
                <h4 class="fw-bold mt-2 text-danger">Rs. {{ number_format($totalSiteExpense, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Add Activity Modal -->
<div class="modal fade" id="addActivityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Site Activity / Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('site.tasks.store', $site->Site_id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Activity Name</label>
                        <input type="text" name="task_name" class="form-control" placeholder="e.g. Foundation, 1st Floor Slab, Roofing" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #F59E0B;">Save Activity</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection