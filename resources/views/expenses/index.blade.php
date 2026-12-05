@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0" style="color: #0B1F3A;">Site Expenses</h3>
        <a href="{{ route('expenses.create') }}" class="btn btn-warning fw-semibold">+ Add Expense</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="text-muted small mb-1">This Month Total Expenses</div>
            <h2 class="fw-bold mb-0" style="color: #0B1F3A;">Rs. {{ number_format($totalThisMonth, 2) }}</h2>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Recent Expenses</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Site</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                            <tr>
                                <td>{{ $expense->expense_date }}</td>
                                <td class="fw-semibold">{{ $expense->site_name ?? 'N/A' }}</td>
                                <td><span class="badge bg-secondary">{{ $expense->category }}</span></td>
                                <td>{{ $expense->description }}</td>
                                <td class="fw-bold">Rs. {{ number_format($expense->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No expenses recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
