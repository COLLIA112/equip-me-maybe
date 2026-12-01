import { prepareZXingModule, readBarcodes } from 'zxing-wasm/reader';
import wasmUrl from 'zxing-wasm/reader/zxing_reader.wasm?url';

const overrides = { locateFile: (path, prefix) => path.endsWith('.wasm') ? wasmUrl : prefix + path };

export async function createQrReader() {
    await prepareZXingModule({ overrides, fireImmediately: true });
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d', { willReadFrequently: true });
    if (!context) throw new Error('Canvas unavailable');

    return async (video) => {
        if (!video.videoWidth || !video.videoHeight) return [];
        const scale = Math.min(1, 1280 / Math.max(video.videoWidth, video.videoHeight));
        const width = Math.max(1, Math.round(video.videoWidth * scale));
        const height = Math.max(1, Math.round(video.videoHeight * scale));
        if (canvas.width !== width || canvas.height !== height) {
            canvas.width = width;
            canvas.height = height;
        }
        context.drawImage(video, 0, 0, width, height);
        const results = await readBarcodes(context.getImageData(0, 0, width, height), { formats: ['QRCode'] });
        return results.filter((result) => result.isValid).map((result) => result.text);
    };
}
