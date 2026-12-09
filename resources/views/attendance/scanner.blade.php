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

    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Attendance count</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="border rounded-3 p-3">
                        <div class="text-muted small">Present</div>
                        <div class="fs-2 fw-bold text-success">{{ $presentCount }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border rounded-3 p-3">
                        <div class="text-muted small">Late</div>
                        <div class="fs-2 fw-bold text-warning">{{ $lateCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4 text-center">
            <h6 class="fw-bold mb-3">Scan QR Code</h6>
            <div id="reader" class="mx-auto" style="max-width: 400px;"></div>
            <div id="scan-result" class="mt-3"></div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    let isProcessing = false;

    function onScanSuccess(decodedText) {
        if (isProcessing) return;
        isProcessing = true;

        fetch("{{ route('attendance.scan') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ qr_code: decodedText })
        })
        .then(res => res.json())
        .then(data => {
            const resultDiv = document.getElementById('scan-result');
            if (data.success) {
                resultDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            } else {
                resultDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            }
            setTimeout(() => { isProcessing = false; }, 2500);
        })
        .catch(() => {
            document.getElementById('scan-result').innerHTML = `<div class="alert alert-danger">Error processing scan.</div>`;
            setTimeout(() => { isProcessing = false; }, 2500);
        });
    }

    const html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
    html5QrcodeScanner.render(onScanSuccess);
</script>
@endsection
