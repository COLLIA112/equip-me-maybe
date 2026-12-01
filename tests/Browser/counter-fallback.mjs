import assert from 'node:assert/strict';

export async function checkCounterFallback(manager, base, fixtures, check) {
    const page = await manager.context().newPage();
    page.setDefaultTimeout(10000);
    const { active, overdue } = fixtures;
    try {
        await check('two printed QR labels can be decoded without a native detector', async () => {
            // Feed actual label pixels into the camera stream. The app loads and runs its own QR decoder.
            await page.goto(base + '/counter');
            const assets = [];
            const posts = [];
            page.on('request', (request) => {
                if (new URL(request.url()).pathname.endsWith('.wasm')) assets.push(request.url());
                if (request.method() === 'POST') posts.push(new URL(request.url()).pathname);
            });
            await page.evaluate(async (items) => {
                Object.defineProperty(window, 'BarcodeDetector', { configurable: true, value: undefined });
                const labels = await Promise.all(items.map(async ({ equipment }) => {
                    const response = await fetch('/equipment/' + equipment + '/qr-label');
                    const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const svg = doc.querySelector('figure [role="img"] svg');
                    const image = new Image();
                    image.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(new XMLSerializer().serializeToString(svg));
                    await image.decode();
                    return image;
                }));
                const getUserMedia = async () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = 640;
                    canvas.height = 320;
                    const ctx = canvas.getContext('2d');
                    const stream = canvas.captureStream(12);
                    const track = stream.getVideoTracks()[0];
                    window.cameraTestTrack = track;
                    const draw = () => {
                        ctx.fillStyle = 'white';
                        ctx.fillRect(0, 0, canvas.width, canvas.height);
                        labels.forEach((img, i) => ctx.drawImage(img, 32 + i * 320, 32, 256, 256));
                    };
                    draw();
                    const refresh = setInterval(() => track.readyState === 'live' ? draw() : clearInterval(refresh), 80);
                    return stream;
                };
                Object.defineProperty(navigator, 'mediaDevices', { configurable: true, value: { getUserMedia } });
            }, [active, overdue]);
            await page.getByRole('button', { name: 'Scan QR with camera' }).click();
            const picker = page.getByRole('dialog', { name: 'Choose equipment' });
            for (const item of [active, overdue]) await picker.getByRole('button', { name: item.code }).waitFor();
            assert.deepEqual(posts, []);
            assert.ok(assets.length > 0 && assets.every(url => new URL(url).origin === new URL(base).origin));
            assert.equal(await page.evaluate(() => window.cameraTestTrack.readyState), 'ended');
            await picker.getByRole('button', { name: overdue.code }).click();
            await page.getByRole('link', { name: 'Reservation #' + overdue.reservation, exact: true }).waitFor();
            assert.deepEqual(posts, ['/counter/lookup']);
        });

        await check('two keyboard scans replace the previous code without a click', async () => {
            await page.goto(base + '/counter');
            await page.getByLabel('Equipment code or reservation number').focus();
            for (const item of [active, overdue]) {
                await page.keyboard.type(item.code.toLowerCase());
                await page.keyboard.press('Enter');
                await page.getByRole('link', { name: 'Reservation #' + item.reservation, exact: true }).waitFor();
                assert.equal(new URL(page.url()).searchParams.get('code'), item.code);
                await page.waitForFunction(() => {
                    const field = document.querySelector('[data-counter-code]');
                    return field === document.activeElement && field.selectionStart === 0 && field.selectionEnd === field.value.length;
                });
            }
        });
    } finally {
        await page.close();
    }
}
