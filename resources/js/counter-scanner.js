const bundledReader = async () => (await import('./counter-qr-decoder')).createQrReader();

async function cameraReader() {
    let native;
    try {
        if (window.BarcodeDetector && (await BarcodeDetector.getSupportedFormats()).includes('qr_code')) {
            native = new BarcodeDetector({ formats: ['qr_code'] });
        }
    } catch {
        // A browser can expose BarcodeDetector without an available QR backend.
    }
    if (!native) return bundledReader();

    let fallback;
    return async (video) => {
        if (!fallback) {
            try {
                return (await native.detect(video)).map((result) => result.rawValue);
            } catch (error) {
                if (error.name !== 'NotSupportedError') throw error;
                fallback = await bundledReader();
            }
        }
        return fallback(video);
    };
}

function cameraError(error) {
    switch (error.name) {
        case 'NotAllowedError':
        case 'SecurityError': return 'Camera permission was denied. Allow camera access in your browser or enter the code.';
        case 'NotFoundError': return 'No camera was found. Connect a camera or enter the code.';
        case 'NotReadableError': return 'The camera is busy or unavailable. Close other camera apps or enter the code.';
        default: return 'Could not start the camera. Check the camera connection or enter the code.';
    }
}

// Hardware keyboard scanners use the text field without a camera dependency.
const form = document.querySelector('[data-counter-form]');
if (form) {
    const start = form.querySelector('[data-start-counter-scan]');
    const stop = form.querySelector('[data-stop-counter-scan]');
    const video = form.querySelector('[data-counter-video]');
    const status = form.querySelector('[data-counter-scan-status]');
    const input = form.querySelector('[data-counter-code]');
    const picker = document.querySelector('[data-counter-picker]');
    const options = picker.querySelector('[data-counter-options]');
    const optionTemplate = picker.querySelector('[data-counter-option]');
    let activeScan;
    if (input.value && document.activeElement === document.body) {
        input.focus({ preventScroll: true });
        input.select();
    }

    const closeCamera = () => {
        activeScan?.abort();
        activeScan = null;
        video.srcObject?.getTracks().forEach((track) => track.stop());
        video.srcObject = null;
        video.hidden = true;
        start.hidden = false;
        stop.hidden = true;
    };
    const findBooking = (code) => {
        input.value = code;
        form.requestSubmit();
    };
    const chooseEquipment = (codes) => {
        options.replaceChildren(...codes.map((code) => {
            const button = optionTemplate.content.firstElementChild.cloneNode(true);
            button.value = code;
            button.textContent = code;
            return button;
        }));
        picker.returnValue = '';
        status.textContent = 'Multiple equipment labels found.';
        picker.showModal();
    };
    picker.addEventListener('close', () => {
        if (picker.returnValue) {
            findBooking(picker.returnValue);
        } else {
            status.textContent = 'No equipment selected. Scan again or enter a code.';
            start.focus();
        }
    });
    stop.addEventListener('click', () => {
        closeCamera();
        status.textContent = 'Camera stopped. You can enter the code instead.';
        start.focus();
    });
    window.addEventListener('pagehide', () => {
        closeCamera();
        if (picker.open) picker.close('');
    });
    form.addEventListener('submit', closeCamera);
    start.addEventListener('click', async () => {
        if (activeScan || picker.open) return;
        if (!window.isSecureContext) {
            status.textContent = 'Camera access requires HTTPS or localhost. Use a secure connection or enter the code.';
            return;
        }
        if (!navigator.mediaDevices?.getUserMedia) {
            status.textContent = 'Camera scanning is unavailable in this browser. Enter the equipment code or use a keyboard scanner.';
            return;
        }
        activeScan = new AbortController();
        const { signal } = activeScan;
        start.hidden = true;
        stop.hidden = false;
        status.textContent = 'Starting camera…';
        let reading = false;
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
            if (signal.aborted) {
                stream.getTracks().forEach((track) => track.stop());
                return;
            }
            video.srcObject = stream;
            video.hidden = false;
            await video.play();
            if (signal.aborted) return;
            reading = true;
            const detect = await cameraReader();
            if (signal.aborted) return;
            status.textContent = 'Point the camera at an equipment QR code.';
            while (!signal.aborted) {
                const detections = await detect(video);
                if (signal.aborted) return;
                const codes = new Set();
                for (const rawValue of detections) {
                    if (typeof rawValue === 'string' && rawValue.length <= input.maxLength && /^EQ-[A-Z0-9-]+$/i.test(rawValue)) {
                        codes.add(rawValue.toUpperCase());
                    }
                }
                if (codes.size) {
                    closeCamera();
                    if (codes.size === 1) {
                        const [code] = codes;
                        findBooking(code);
                    } else {
                        chooseEquipment([...codes]);
                    }
                    return;
                }
                await new Promise((resolve) => setTimeout(resolve, 200));
            }
        } catch (error) {
            if (signal.aborted) return;
            closeCamera();
            status.textContent = reading ? 'The QR reader could not read the camera. Try again or enter the code.' : cameraError(error);
        }
    });
}
