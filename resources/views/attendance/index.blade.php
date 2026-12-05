@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color: #0B1F3A;">QR Attendance</h3>
        <p class="text-muted mb-0">Scan employee QR code to mark attendance.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Scan Employee QR</h5>
                    <div id="qr-reader" class="mx-auto mb-3" style="max-width: 320px;"></div>
                    <form id="qr-form" action="{{ route('attendance.scan') }}" method="POST" class="d-flex gap-2 justify-content-center">
                        @csrf
                        <input type="text" name="qr_code" id="qr_code_input" class="form-control" placeholder="Or enter QR code (e.g. EMP-...)" required style="max-width: 260px;">
                        <button type="submit" class="btn btn-warning fw-semibold">Mark</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Today's Attendance</h5>
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span>Present</span>
                        <span class="fw-bold text-success fs-5">{{ $presentCount }}</span>
                    </div>
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span>Absent</span>
                        <span class="fw-bold text-danger fs-5">{{ $absentCount }}</span>
                    </div>
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span>Late</span>
                        <span class="fw-bold text-warning fs-5">{{ $lateCount }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Today's Attendance Log</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Role</th>
                            <th>Check In</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $record)
                            <tr>
                                <td class="fw-semibold">{{ $record->employee_name }}</td>
                                <td>{{ $record->role }}</td>
                                <td>{{ $record->check_in }}</td>
                                <td>
                                    <span class="badge bg-{{ $record->status === 'present' ? 'success' : ($record->status === 'late' ? 'warning text-dark' : 'danger') }} text-capitalize">
                                        {{ $record->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No attendance marked today.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Html5QrcodeScanner !== 'undefined') {
            const scanner = new Html5QrcodeScanner("qr-reader", { fps: 10, qrbox: 200 });
            scanner.render(function (decodedText) {
                document.getElementById('qr_code_input').value = decodedText;
                document.getElementById('qr-form').submit();
            });
        }
    });
</script>
@endsection
