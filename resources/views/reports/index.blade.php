@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <h3 class="fw-bold mb-4" style="color: #0B1F3A;">Reports & Analytics</h3>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1" style="color: #0B1F3A;">Attendance Report</h5>
                    <p class="text-muted small mb-3">Monthly &bull; {{ $attendanceCount }} records</p>
                    <a href="{{ route('reports.index', ['type' => 'attendance']) }}" class="btn btn-warning btn-sm fw-semibold">Generate</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1" style="color: #0B1F3A;">Progress Report</h5>
                    <p class="text-muted small mb-3">Site-wise &bull; {{ $progressAvg }}% average</p>
                    <a href="{{ route('reports.index', ['type' => 'progress']) }}" class="btn btn-warning btn-sm fw-semibold">Generate</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1" style="color: #0B1F3A;">Expense Report</h5>
                    <p class="text-muted small mb-3">Monthly &bull; Rs. {{ number_format($totalExpenses, 0) }}</p>
                    <a href="{{ route('reports.index', ['type' => 'expense']) }}" class="btn btn-warning btn-sm fw-semibold">Generate</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-2" style="color: #0B1F3A;">Report Preview ({{ ucfirst($type) }} Summary)</h5>
            <p class="text-muted small mb-3">
                Total Sites: {{ $sites->count() }} | Average Progress: {{ $progressAvg }}% | Total Expenses: Rs. {{ number_format($totalExpenses, 2) }}
            </p>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-outline-danger btn-sm">PDF / Print</button>
            </div>
        </div>
    </div>
</div>
@endsection
