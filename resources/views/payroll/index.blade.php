@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color: #0B1F3A;">Payroll Management</h3>
        <p class="text-muted mb-0">Calculate salaries, overtime, allowances, and deductions.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Generate Payroll</h5>
            <form action="{{ route('payroll.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Worker</label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">Select worker</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }} (Rs. {{ number_format($emp->daily_wage, 0) }}/day)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Month</label>
                        <input type="month" name="month" class="form-control" value="{{ date('Y-m') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Days Worked</label>
                        <input type="number" name="days_worked" class="form-control" min="0" value="22" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Overtime (hrs)</label>
                        <input type="number" step="0.5" name="overtime_hours" class="form-control" min="0" value="0">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Allowances</label>
                        <input type="number" step="0.01" name="allowances" class="form-control" min="0" value="0">
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Deductions / Advances</label>
                        <input type="number" step="0.01" name="deductions" class="form-control" min="0" value="0">
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-warning fw-semibold">Generate Payroll</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Payroll Records</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Month</th>
                            <th>Worker</th>
                            <th>Days</th>
                            <th>Basic</th>
                            <th>Overtime</th>
                            <th>Allowances</th>
                            <th>Deductions</th>
                            <th>Net Salary</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payrolls as $pay)
                            <tr>
                                <td>{{ $pay->month }}</td>
                                <td class="fw-semibold">{{ $pay->employee_name }}</td>
                                <td>{{ $pay->days_worked }}</td>
                                <td>Rs. {{ number_format($pay->basic_salary, 2) }}</td>
                                <td>Rs. {{ number_format($pay->overtime_pay, 2) }}</td>
                                <td>Rs. {{ number_format($pay->allowances, 2) }}</td>
                                <td>Rs. {{ number_format($pay->deductions, 2) }}</td>
                                <td class="fw-bold text-success">Rs. {{ number_format($pay->net_salary, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">No payroll records generated yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
