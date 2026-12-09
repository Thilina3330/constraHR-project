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
        <h4 class="fw-bold mb-0">Employee Details</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-outline-warning text-dark fw-semibold btn-sm">Edit Employee</a>
        </div>
    </div>

    <!-- Header Card -->
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-body p-4 d-flex align-items-center gap-4">
            <div class="rounded-circle bg-light text-dark fw-bold d-flex align-items-center justify-content-center border"
                 style="width: 72px; height: 72px; font-size: 1.5rem;">
                {{ strtoupper(substr($employee->name, 0, 2)) }}
            </div>
            <div>
                <h4 class="fw-bold mb-1">{{ $employee->name }}</h4>
                <div class="text-muted small mb-1">{{ $employee->employee_code }} &bull; {{ $employee->qr_code }}</div>
                <div class="text-primary small fw-semibold">
                    {{ $employee->role }} &bull; {{ $employee->site ? ($employee->site->Site_name ?? $employee->site->site_name) : 'Unassigned' }}
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Employment Information -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-3 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Employment Information</h6>
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="text-muted" style="width: 40%;">Role</td>
                            <td class="fw-semibold">{{ $employee->role }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Joined</td>
                            <td class="fw-semibold">{{ \Carbon\Carbon::parse($employee->joined_date)->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Site</td>
                            <td class="fw-semibold">{{ $employee->site ? ($employee->site->Site_name ?? $employee->site->site_name) : 'Not Assigned' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Phone</td>
                            <td class="fw-semibold">{{ $employee->phone }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">NIC</td>
                            <td class="fw-semibold">{{ $employee->nic }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Daily Wage</td>
                            <td class="fw-semibold">Rs. {{ number_format($employee->daily_wage, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status</td>
                            <td>
                                @if($employee->status === 'active')
                                    <span class="text-success fw-semibold">Active</span>
                                @else
                                    <span class="text-danger fw-semibold">Inactive</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-3 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Quick Actions</h6>
                    <div class="d-flex flex-wrap gap-3 justify-content-center py-3">
                        <a href="{{ route('employees.attendance', $employee->id) }}" class="btn btn-outline-warning text-dark fw-semibold px-4">
                            Attendance
                        </a>
                        <button type="button" class="btn btn-outline-warning text-dark fw-semibold px-4" disabled title="Coming soon">
                            Leave
                        </button>
                        <button type="button" class="btn btn-outline-warning text-dark fw-semibold px-4" data-bs-toggle="modal" data-bs-target="#qrModal">
                            View QR
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Danger / Status Actions -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4 d-flex justify-content-center gap-4">
            <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this employee profile?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger px-4 fw-semibold">Delete profile</button>
            </form>

            <form action="{{ route('employees.deactivate', $employee->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-warning text-dark px-4 fw-semibold">
                    {{ $employee->status === 'active' ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="qrModalLabel">Employee QR Badge</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="fw-semibold mb-1">{{ $employee->name }}</p>
                <p class="text-muted small mb-3">{{ $employee->employee_code }} &bull; {{ $employee->qr_code }}</p>
                <div id="qrcode" class="d-inline-block p-3 bg-white border rounded"></div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-warning text-dark fw-semibold" onclick="downloadQR()">Download QR</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new QRCode(document.getElementById("qrcode"), {
            text: "{{ $employee->qr_code }}",
            width: 200,
            height: 200
        });
    });

    function downloadQR() {
        const canvas = document.querySelector('#qrcode canvas');
        if (canvas) {
            const link = document.createElement('a');
            link.download = '{{ $employee->employee_code }}-qr.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        }
    }
</script>
@endsection
