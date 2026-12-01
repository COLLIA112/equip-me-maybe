import assert from 'node:assert/strict';
import AxeBuilder from '@axe-core/playwright';

export async function checkCounterScanner(manager, base, fixtures, check) {
    const page = await manager.context().newPage();
    await page.setViewportSize({ width: 375, height: 812 });
    page.setDefaultTimeout(8000);
    const scan = page.getByRole('button', { name: 'Scan QR with camera' });
    const picker = page.getByRole('dialog', { name: 'Choose equipment' });
    const input = page.getByLabel('Equipment code or reservation number');
    const { active, overdue } = fixtures;
    const requests = [];

    page.on('request', (request) => {
        if (request.method() === 'POST') {
            requests.push([new URL(request.url()).pathname, new URLSearchParams(request.postData()).get('code')]);
        }
    });
    // Supply detector frames on demand. Booking lookups still use the app and its test database.
    await page.addInitScript(() => {
        navigator.mediaDevices.getUserMedia = async () => new MediaStream();
        HTMLVideoElement.prototype.play = async () => {};
        window.BarcodeDetector = class {
            static async getSupportedFormats() { return ['qr_code']; }
            detect() {
                return new Promise((resolve) => {
                    window.provideScanFrame = (values) => resolve(values.map((rawValue) => ({ rawValue })));
                });
            }
        };
    });

    async function startScan() {
        await scan.click();
        await page.waitForFunction(() => typeof window.provideScanFrame === 'function');
    }
    async function openCounter() {
        await page.goto(base + '/counter');
        requests.length = 0;
        await startScan();
    }
    async function sendFrame(codes) {
        await page.evaluate((values) => {
            window.provideScanFrame(values);
            window.provideScanFrame = null;
        }, codes);
    }
    async function verifyBooking(item) {
        await page.waitForURL((url) => url.pathname === '/counter' && url.searchParams.get('code') === item.code);
        await page.getByRole('link', { name: 'Reservation #' + item.reservation, exact: true }).waitFor();
        assert.deepEqual(requests, [['/counter/lookup', item.code]]);
    }

    try {
        for (const [position, item] of [['first', active], ['second', overdue]]) {
            await check('two camera labels let the manager choose the ' + position + ' item', async () => {
                await openCounter();
                await sendFrame([active.code, 'LAB NOTICE', overdue.code, active.code.toLowerCase()]);
                await picker.waitFor();
                await page.keyboard.press('Enter');
                const buttons = picker.getByRole('button');
                assert.deepEqual((await buttons.allTextContents()).map((label) => label.trim()), [active.code, overdue.code, 'Cancel']);
                assert.equal(await input.inputValue(), '');
                assert.deepEqual(requests, []);
                if (item === overdue) {
                    await page.keyboard.press('Tab');
                    await page.keyboard.press('Tab');
                    assert.equal(await page.locator(':focus').textContent(), overdue.code);
                    await page.keyboard.press('Enter');
                } else {
                    const audit = await new AxeBuilder({ page }).include('[data-counter-picker]').withTags(['wcag2a', 'wcag2aa', 'wcag21aa']).analyze();
                    assert.deepEqual(audit.violations.map((v) => v.id), []);
                    await picker.getByRole('button', { name: item.code, exact: true }).click();
                }
                await verifyBooking(item);
            });
        }
        await check('a single distinct equipment code still opens its booking directly', async () => {
            await openCounter();
            await sendFrame(['LAB NOTICE', 'EQ-' + '9'.repeat(100)]);
            await page.waitForFunction(() => typeof window.provideScanFrame === 'function');
            assert.deepEqual(requests, []);
            await sendFrame([active.code, active.code.toLowerCase(), 'LAB NOTICE']);
            await verifyBooking(active);
        });
        await check('cancel and Escape allow a fresh scan or manual booking lookup', async () => {
            await openCounter();
            await sendFrame([active.code, overdue.code]);
            await picker.getByRole('button', { name: 'Cancel' }).click();
            await page.waitForFunction(() => document.activeElement?.matches('[data-start-counter-scan]'));
            await startScan();
            await sendFrame([fixtures.markall.code, overdue.code]);
            await picker.getByRole('button', { name: fixtures.markall.code }).waitFor();
            assert.equal(await picker.getByRole('button', { name: active.code }).count(), 0);
            await page.keyboard.press('Escape');
            await picker.waitFor({ state: 'hidden' });
            assert.deepEqual(requests, []);
            await input.fill(active.code);
            await input.press('Enter');
            await verifyBooking(active);
        });
        await check('a stopped scan cannot replace a later choice', async () => {
            await openCounter();
            const previousFrame = await page.evaluateHandle(() => {
                const pending = window.provideScanFrame;
                window.provideScanFrame = null;
                return pending;
            });
            await page.getByRole('button', { name: 'Stop camera' }).click();
            await startScan();
            await sendFrame([active.code, overdue.code, fixtures.markall.code]);
            await picker.waitFor();
            await previousFrame.evaluate((deliver, code) => deliver([code]), active.code);
            await previousFrame.dispose();
            await picker.getByRole('button', { name: overdue.code }).click();
            await verifyBooking(overdue);
        });
    } finally {
        await page.close();
    }
}
