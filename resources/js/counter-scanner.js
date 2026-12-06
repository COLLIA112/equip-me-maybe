const form = document.querySelector('[data-counter-form]');

if (form) {
    const start = form.querySelector('[data-start-counter-scan]');
    const stop = form.querySelector('[data-stop-counter-scan]');
    const video = form.querySelector('[data-counter-video]');
    const status = form.querySelector('[data-counter-scan-status]');
    const input = form.querySelector('[data-counter-code]');
    let currentScan;

    function closeCamera() {
        const stream = currentScan?.stream;
        currentScan = null;
        stream?.getTracks().forEach((track) => track.stop());
        video.srcObject = null;
        video.hidden = true;
        start.hidden = false;
        stop.hidden = true;
    }

    stop.addEventListener('click', () => {
        closeCamera();
        status.textContent = 'Camera stopped. You can enter the code instead.';
        start.focus();
    });
    window.addEventListener('pagehide', closeCamera);
    form.addEventListener('submit', closeCamera);

    start.addEventListener('click', async () => {
        if (!navigator.mediaDevices?.getUserMedia) {
            status.textContent = 'Camera scanning is unavailable here. Enter the equipment code or use a keyboard scanner.';
            return;
        }

        const scan = {};
        currentScan = scan;
        start.hidden = true;
        stop.hidden = false;
        stop.focus();
        status.textContent = 'Starting camera…';

        try {
            const { default: decode } = await import('jsqr');
            if (currentScan !== scan) return;

            const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
            if (currentScan !== scan) {
                stream.getTracks().forEach((track) => track.stop());
                return;
            }

            scan.stream = stream;
            const [cameraTrack] = stream.getVideoTracks();
            const handleCameraDisconnect = () => {
                if (currentScan !== scan) return;

                closeCamera();
                status.textContent = 'Camera disconnected. Reconnect it to scan again or enter the equipment code.';
                start.focus();
            };
            if (cameraTrack?.readyState !== 'live') {
                handleCameraDisconnect();
                return;
            }
            cameraTrack.addEventListener('ended', handleCameraDisconnect, { once: true });
            video.srcObject = stream;
            video.hidden = false;
            await video.play();
            if (currentScan !== scan) return;

            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d', { willReadFrequently: true });
            canvas.width = Math.min(video.videoWidth, 960);
            canvas.height = Math.round(canvas.width * video.videoHeight / video.videoWidth);
            status.textContent = 'Point the camera at an equipment QR code.';

            while (currentScan === scan) {
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                const frame = context.getImageData(0, 0, canvas.width, canvas.height);
                const code = decode(frame.data, frame.width, frame.height, { inversionAttempts: 'dontInvert' })?.data.trim();

                if (code && /^EQ-[A-Z0-9-]+$/i.test(code) && code.length <= input.maxLength) {
                    input.value = code.toUpperCase();
                    closeCamera();
                    form.requestSubmit();
                    return;
                }
                if (code) status.textContent = 'That QR code is not an equipment label. Scan an equipment QR code.';

                await new Promise((resolve) => setTimeout(resolve, 200));
            }
        } catch {
            if (currentScan === scan) {
                closeCamera();
                status.textContent = 'Could not start the camera. Check camera permission or enter the equipment code.';
                start.focus();
            }
        }
    });
}
