@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0B1F3A;">Add Site Expense</h3>
            <p class="text-muted mb-0">Record a new site expense and upload or capture the bill photo.</p>
        </div>
        <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary btn-sm">
            ← View Expenses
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
            <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Select Site</label>
                        <select name="site_id" class="form-select" required>
                            <option value="" disabled {{ old('site_id') ? '' : 'selected' }}>-- Select Site --</option>
                            @foreach($sites as $site)
                                <option value="{{ $site->Site_id }}" {{ old('site_id') == $site->Site_id ? 'selected' : '' }}>
                                    {{ $site->Site_name ?? $site->site_name }} ({{ $site->location }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Date</label>
                        <input type="date" name="expense_date" value="{{ old('expense_date', date('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category" class="form-select" required>
                            @foreach(['Materials', 'Transport', 'Equipment', 'Labor', 'Utilities', 'Other'] as $cat)
                                <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Amount (Rs.)</label>
                        <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount') }}" class="form-control" placeholder="e.g. 15000" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Description (Optional)</label>
                        <input type="text" name="description" value="{{ old('description') }}" class="form-control" placeholder="Short description">
                    </div>
                </div>

                @include('expenses._bill_photo_input')

                <div class="text-end">
                    <button type="submit" class="btn btn-warning fw-semibold px-4">Save Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
