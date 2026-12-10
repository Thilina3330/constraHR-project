@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
        <div>
            <h4 class="fw-bold mb-1">Paysheet</h4>
            <p class="text-muted small mb-0">
                Employee salary statement for {{ \Carbon\Carbon::create()->month($payroll->month)->format('F') }} {{ $payroll->year }}
            </p>
        </div>
        <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary btn-sm">← Back to Pay Roll</a>
    </div>

    <!-- Part 1: Employee Information -->
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div><small class="text-muted d-block">Employee</small><strong>{{ $payroll->employee->name }}</strong></div>
            <div><small class="text-muted d-block">Employee ID</small><strong>{{ $payroll->employee->employee_code }}</strong></div>
            <div><small class="text-muted d-block">Role</small><strong>{{ $payroll->employee->role }}</strong></div>
            <div><small class="text-muted d-block">Site</small><strong>{{ $payroll->employee->site->Site_name ?? 'N/A' }}</strong></div>
            <div>
                <span class="badge {{ $payroll->status === 'Paid' ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2">
                    {{ strtoupper($payroll->status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Part 2: Earnings & Deductions + Net Salary -->
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between border-bottom pb-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-0">CONSTRAHR</h5>
                    <small class="text-muted">Construction Human Resource System (CHRS)</small>
                </div>
                <div class="text-end">
                    <div class="fw-bold">EMPLOYEE PAYSLIP</div>
                    <small class="text-muted">{{ \Carbon\Carbon::create()->month($payroll->month)->format('F') }} {{ $payroll->year }}</small>
                </div>
            </div>

            @php
                $totalEarnings = $payroll->basic_salary + $payroll->overtime_pay + $payroll->site_allowance + $payroll->transport_allowance + $payroll->attendance_bonus;
                $totalDeductions = $payroll->epf + $payroll->etf + $payroll->no_pay_deduction + $payroll->advance_deduction + $payroll->other_deductions;
            @endphp

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <h6 class="fw-bold mb-3">Earnings</h6>
                        <div class="d-flex justify-content-between mb-2"><span>Basic Salary</span><span>Rs. {{ number_format($payroll->basic_salary, 2) }}</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Overtime Pay</span><span>Rs. {{ number_format($payroll->overtime_pay, 2) }}</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Site Allowance</span><span>Rs. {{ number_format($payroll->site_allowance, 2) }}</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Transport Allowance</span><span>Rs. {{ number_format($payroll->transport_allowance, 2) }}</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Attendance Bonus</span><span>Rs. {{ number_format($payroll->attendance_bonus, 2) }}</span></div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold"><span>Total Earnings</span><span>Rs. {{ number_format($totalEarnings, 2) }}</span></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <h6 class="fw-bold mb-3">Deductions</h6>
                        <div class="d-flex justify-content-between mb-2"><span>EPF</span><span>Rs. {{ number_format($payroll->epf, 2) }}</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>ETF</span><span>Rs. {{ number_format($payroll->etf, 2) }}</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>No Pay Deduction</span><span>Rs. {{ number_format($payroll->no_pay_deduction, 2) }}</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Advance Deduction</span><span>Rs. {{ number_format($payroll->advance_deduction, 2) }}</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Other Deductions</span><span>Rs. {{ number_format($payroll->other_deductions, 2) }}</span></div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold"><span>Total Deductions</span><span>Rs. {{ number_format($totalDeductions, 2) }}</span></div>
                    </div>
                </div>
            </div>

            <div class="bg-light rounded-3 p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold">NET SALARY</div>
                    <small class="text-muted">Final payable amount</small>
                </div>
                <div class="fs-4 fw-bold">Rs. {{ number_format($payroll->net_salary, 2) }}</div>
                <span class="badge {{ $payroll->status === 'Paid' ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2">{{ strtoupper($payroll->status) }}</span>
            </div>
        </div>
    </div>

    @if(Auth::user()->isAdmin())
        <div class="text-center d-print-none">
            <button onclick="window.print()" class="btn btn-warning text-dark fw-semibold px-4">Print / Download</button>
        </div>
    @else
        <style>
            @media print {
                body { display: none !important; }
            }
        </style>
        <div class="text-center d-print-none">
            <span class="badge bg-secondary px-3 py-2">View Only (Printing is restricted to Admin)</span>
        </div>
    @endif
</div>
@endsection
