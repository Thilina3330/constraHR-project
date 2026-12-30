<div class="mb-3">
    <label class="form-label fw-semibold">Bill / Receipt Photo (Optional)</label>

    <div class="d-flex flex-wrap gap-2 mb-2">
        <input
            type="file"
            name="bill_photo"
            id="billPhotoInput"
            class="form-control"
            accept="image/*"
            capture="environment"
        >
        <button type="button" id="openCameraBtn" class="btn btn-outline-primary btn-sm">
            📷 Open Camera
        </button>
        <button type="button" id="removePhotoBtn" class="btn btn-outline-danger btn-sm d-none">
            ✖ Remove Photo
        </button>
    </div>

    <small class="text-muted d-block mb-2">
        Upload an image (JPG, PNG, WEBP up to 5MB) or capture directly from your camera.
    </small>

    <div id="cameraErrorBox" class="alert alert-warning py-2 small d-none"></div>

    <!-- Live Camera Stream Container -->
    <div id="cameraWrapper" class="border rounded p-2 bg-dark text-center d-none mb-2">
        <video id="cameraVideo" autoplay playsinline class="w-100 rounded mb-2" style="max-height: 280px; object-fit: cover;"></video>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" id="capturePhotoBtn" class="btn btn-warning btn-sm fw-semibold">
                📸 Capture Bill Photo
            </button>
            <button type="button" id="closeCameraBtn" class="btn btn-outline-light btn-sm">
                Cancel
            </button>
        </div>
    </div>

    <!-- Captured / Uploaded Photo Preview -->
    <div id="photoPreviewWrapper" class="d-none mt-2">
        <img id="photoPreviewImg" src="" alt="Bill preview" class="img-thumbnail" style="max-height: 200px;">
    </div>

    <canvas id="cameraCanvas" class="d-none"></canvas>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('billPhotoInput');
    const openCameraBtn = document.getElementById('openCameraBtn');
    const closeCameraBtn = document.getElementById('closeCameraBtn');
    const capturePhotoBtn = document.getElementById('capturePhotoBtn');
    const removePhotoBtn = document.getElementById('removePhotoBtn');
    const cameraWrapper = document.getElementById('cameraWrapper');
    const cameraVideo = document.getElementById('cameraVideo');
    const cameraCanvas = document.getElementById('cameraCanvas');
    const cameraErrorBox = document.getElementById('cameraErrorBox');
    const previewWrapper = document.getElementById('photoPreviewWrapper');
    const previewImg = document.getElementById('photoPreviewImg');

    if (!fileInput || fileInput.dataset.cameraInit === '1') return;
    fileInput.dataset.cameraInit = '1';

    let activeStream = null;

    function stopCameraStream() {
        if (activeStream) {
            activeStream.getTracks().forEach(track => track.stop());
            activeStream = null;
        }
        cameraVideo.srcObject = null;
        cameraWrapper.classList.add('d-none');
    }

    function showPreview(src) {
        previewImg.src = src;
        previewWrapper.classList.remove('d-none');
        removePhotoBtn.classList.remove('d-none');
    }

    function clearPhoto() {
        fileInput.value = '';
        previewImg.src = '';
        previewWrapper.classList.add('d-none');
        removePhotoBtn.classList.add('d-none');
    }

    fileInput.addEventListener('change', function () {
        if (fileInput.files && fileInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                showPreview(e.target.result);
            };
            reader.readAsDataURL(fileInput.files[0]);
        } else {
            clearPhoto();
        }
    });

    openCameraBtn.addEventListener('click', async function () {
        cameraErrorBox.classList.add('d-none');
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            cameraErrorBox.textContent = 'Camera API is not supported in this browser or requires HTTPS/localhost. Please use the file upload button above.';
            cameraErrorBox.classList.remove('d-none');
            return;
        }

        try {
            try {
                activeStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: 'environment' } },
                    audio: false
                });
            } catch (envErr) {
                activeStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            }

            cameraVideo.srcObject = activeStream;
            cameraWrapper.classList.remove('d-none');
        } catch (err) {
            cameraErrorBox.textContent = 'Camera access denied or unavailable (' + err.message + '). You can still upload a photo file above.';
            cameraErrorBox.classList.remove('d-none');
        }
    });

    capturePhotoBtn.addEventListener('click', function () {
        if (!cameraVideo.videoWidth || !cameraVideo.videoHeight) return;

        cameraCanvas.width = cameraVideo.videoWidth;
        cameraCanvas.height = cameraVideo.videoHeight;
        const ctx = cameraCanvas.getContext('2d');
        ctx.drawImage(cameraVideo, 0, 0, cameraCanvas.width, cameraCanvas.height);

        cameraCanvas.toBlob(function (blob) {
            if (!blob) return;
            const fileName = 'bill_' + Date.now() + '.jpg';
            const capturedFile = new File([blob], fileName, { type: 'image/jpeg' });
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(capturedFile);
            fileInput.files = dataTransfer.files;

            showPreview(URL.createObjectURL(blob));
            stopCameraStream();
        }, 'image/jpeg', 0.9);
    });

    closeCameraBtn.addEventListener('click', stopCameraStream);
    removePhotoBtn.addEventListener('click', clearPhoto);

    // Stop camera stream if inside a Bootstrap modal that gets closed
    const parentModal = fileInput.closest('.modal');
    if (parentModal) {
        parentModal.addEventListener('hidden.bs.modal', stopCameraStream);
    }
});
</script>
