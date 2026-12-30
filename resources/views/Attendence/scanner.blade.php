@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Attendance Management</h4>
            <p class="text-muted small mb-0">Attendance records are linked to employee QR scans.</p>
        </div>
        <a href="{{ route('attendance.index') }}" class="btn btn-warning text-dark fw-semibold px-4">View Attendance</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-3 p-3">
                <div class="text-muted small">Present</div>
                <div class="fs-2 fw-bold text-success">{{ $presentCount }}</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-3 p-3">
                <div class="text-muted small">Late</div>
                <div class="fs-2 fw-bold text-warning">{{ $lateCount }}</div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4 text-center">
            <h6 class="fw-bold mb-3">Scan QR Code</h6>
            <div id="reader" class="mx-auto" style="max-width: 400px;"></div>
            <form id="scanForm" action="{{ route('attendance.scan') }}" method="POST" class="d-none">
                @csrf
                <input type="hidden" name="qr_code" id="qr_code_input">
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    let isSubmitting = false;
    let html5QrcodeScanner;

    function onScanSuccess(decodedText) {
        if (isSubmitting) {
            return;
        }
        isSubmitting = true;

        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear().catch(() => {});
        }

        document.getElementById('qr_code_input').value = decodedText;
        document.getElementById('scanForm').submit();
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Html5QrcodeScanner !== 'undefined') {
            html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
            html5QrcodeScanner.render(onScanSuccess);
        }
    });
</script>
@endsection
