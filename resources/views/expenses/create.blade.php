@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0" style="color: #0B1F3A;">Record Site Expense</h3>
        <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary btn-sm">Back to Expenses</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('expenses.store') }}" method="POST">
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
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category" class="form-select" required>
                            <option value="">Select category</option>
                            <option value="Materials">Materials</option>
                            <option value="Transport">Transport</option>
                            <option value="Equipment">Equipment</option>
                            <option value="Labor">Labor</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Amount (Rs.)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Date</label>
                        <input type="date" name="expense_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Reference / Receipt</label>
                        <input type="text" name="reference" class="form-control" placeholder="Optional reference">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Description</label>
                        <input type="text" name="description" class="form-control" placeholder="Expense details">
                    </div>
                </div>
                <div class="text-end">
                    <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-warning fw-semibold">Save Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
