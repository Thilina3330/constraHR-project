@extends('layouts.app')

@section('content')
<div class="container py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <strong>{{ session('success') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Pay Roll</h4>
        @if(Auth::user()->isAdmin())
            <form action="{{ route('payroll.generate') }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">
                <button type="submit" class="btn btn-warning text-dark fw-semibold">Generate Payroll</button>
            </form>
        @endif
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Employee</th>
                            <th>Days Worked</th>
                            <th>Basic Salary</th>
                            <th>Net Salary</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payrolls as $p)
                            <tr>
                                <td class="ps-4 fw-semibold">{{ $p->employee->name }}</td>
                                <td>{{ $p->days_worked }}</td>
                                <td>Rs. {{ number_format($p->basic_salary, 2) }}</td>
                                <td class="fw-bold">Rs. {{ number_format($p->net_salary, 2) }}</td>
                                <td>
                                    <span class="badge {{ $p->status === 'Paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('payroll.paysheet', $p->id) }}" class="btn btn-sm btn-outline-primary">Pay Sheet</a>
                                    @if($p->status !== 'Paid' && Auth::user()->isAdmin())
                                        <form action="{{ route('payroll.pay', $p->id) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">Mark Paid</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">No payroll records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
