@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-0">📱 QR Attendance Scanner</h4>
                    <small class="text-muted">Scan employee QR code badge to mark daily attendance</small>
                </div>
                <a href="{{ route('attendance.index') }}" class="btn btn-outline-dark btn-sm fw-semibold">
                    📋 View Today's Attendance
                </a>
            </div>

            <!-- Scanner Main Card -->
            <div class="card shadow-sm border-0 rounded-4 p-4 text-center mb-4">
                
                <!-- Live Camera Viewport -->
                <div class="mx-auto border rounded-4 overflow-hidden shadow-sm position-relative mb-3" 
                     style="max-width: 420px; background-color: #000; min-height: 320px;">
                    <div id="reader" style="width: 100%;"></div>
                </div>

                <p class="text-muted small mb-3">
                    📷 Point camera at the employee's QR badge. Attendance will be recorded automatically.
                </p>

                <!-- Status / Alert Message Box -->
                <div id="scanResultCard" class="alert d-none text-start p-3 rounded-3 shadow-sm" role="alert">
                    <div class="d-flex align-items-center gap-3">
                        <span id="resultIcon" class="fs-2"></span>
                        <div>
                            <h6 id="resultTitle" class="fw-bold mb-1"></h6>
                            <p id="resultMessage" class="mb-0 small text-muted"></p>
                        </div>
                    </div>
                </div>

                <hr class="my-3">

                <!-- Manual Input Fallback 
                <div class="p-3 bg-light rounded-3 text-start">
                    <label class="form-label fw-semibold small">Or Enter Employee ID Manually:</label>
                    <div class="input-group">
                        <input type="text" id="manualEmpId" class="form-control" placeholder="e.g. EMP-0001">
                        <button class="btn btn-warning fw-semibold px-4" type="button" onclick="submitManualAttendance()">
                            Record
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- HTML5 QR Code Scanner Library (Free CDN) -->
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    let isProcessing = false;

    
    function playBeep() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.value = 880; // A5 note
            gain.gain.value = 0.2;
            osc.start();
            osc.stop(ctx.currentTime + 0.15);
        } catch(e) {}
    }

    
    function processQRCode(qrData) {
        if (isProcessing) return;
        isProcessing = true;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch("{{ route('attendance.record') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ qr_code: qrData })
        })
        .then(res => res.json())
        .then(data => {
            playBeep();
            displayResult(data);
            
            
            setTimeout(() => {
                isProcessing = false;
            }, 3000);
        })
        .catch(err => {
            displayResult({
                status: 'error',
                title: 'Error!',
                message: 'Failed to record attendance. Please try again.'
            });
            setTimeout(() => { isProcessing = false; }, 3000);
        });
    }

    
    function displayResult(data) {
        const resultCard = document.getElementById('scanResultCard');
        const resultTitle = document.getElementById('resultTitle');
        const resultMessage = document.getElementById('resultMessage');
        const resultIcon = document.getElementById('resultIcon');

        resultCard.classList.remove('d-none', 'alert-success', 'alert-info', 'alert-danger');

        if (data.status === 'success') {
            resultCard.classList.add('alert-success');
            resultIcon.innerHTML = '✅';
            resultTitle.innerText = `${data.title} (${data.time})`;
            resultMessage.innerText = `${data.message} | Site: ${data.employee.site.Site_name || data.employee.site.site_name}`;
        } else if (data.status === 'info') {
            resultCard.classList.add('alert-info');
            resultIcon.innerHTML = 'ℹ️';
            resultTitle.innerText = data.title;
            resultMessage.innerText = data.message;
        } else {
            resultCard.classList.add('alert-danger');
            resultIcon.innerHTML = '⚠️';
            resultTitle.innerText = 'Scan Failed!';
            resultMessage.innerText = data.message || 'Invalid QR code.';
        }
    }

    // Manual Input Button
    function submitManualAttendance() {
        const inputVal = document.getElementById('manualEmpId').value.trim();
        if (!inputVal) {
            alert('Please enter an Employee ID (e.g. EMP-0001)');
            return;
        }
        processQRCode(inputVal);
        document.getElementById('manualEmpId').value = '';
    }

    // Camera Scanner strt
    document.addEventListener('DOMContentLoaded', function () {
        const html5QrCode = new Html5Qrcode("reader");
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };

        html5QrCode.start(
            { facingMode: "environment" }, // Back Camera if available
            config,
            (decodedText) => {
                processQRCode(decodedText);
            },
            (errorMessage) => {
                // scanning...
            }
        ).catch(err => {
            console.log("Camera access error:", err);
            document.getElementById('reader').innerHTML = `
                <div class="p-4 text-white">
                    <p class="mb-1">📷 Camera access unavailable or permission denied.</p>
                    <small class="text-white-50">You can still record attendance using the manual input below.</small>
                </div>
            `;
        });
    });
</script>
@endsection