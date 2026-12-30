@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <div>
            <h4 class="fw-bold mb-1">Reports & Analytics</h4>
            <p class="text-muted small mb-0">Summary of workforce, sites, attendance, expenses, and payroll.</p>
        </div>
        <button onclick="window.print()" class="btn btn-warning text-dark fw-semibold px-4">Print Report</button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3">
                <div class="text-muted small">Total Sites</div>
                <div class="fs-3 fw-bold">{{ $totalSites }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3">
                <div class="text-muted small">Total Employees</div>
                <div class="fs-3 fw-bold">{{ $totalEmployees }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3">
                <div class="text-muted small">Total Site Expenses</div>
                <div class="fs-4 fw-bold text-danger">Rs. {{ number_format($totalExpenses, 2) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3">
                <div class="text-muted small">Total Payroll</div>
                <div class="fs-4 fw-bold text-success">Rs. {{ number_format($totalPayroll, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="fw-bold mb-0">Expenses by Construction Site</h6>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Site Name</th>
                        <th class="text-end pe-4">Total Expenses</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siteExpenses as $item)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $item->Site_name }}</td>
                            <td class="text-end pe-4">Rs. {{ number_format($item->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="text-center py-4 text-muted">No expense data available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
