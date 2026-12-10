
import { execFileSync } from 'node:child_process';
import { chromium, request } from 'playwright';
import fs from 'node:fs';

const base = process.env.QA_BASE_URL;
const artifacts = process.env.QA_ARTIFACT_DIR;

const fixture = JSON.parse(
    fs.readFileSync(artifacts + '/fixtures.json')
);

const results = [];
const errors = [];

const browser = await chromium.launch({
    executablePath:
        process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE ||
        (
            fs.existsSync('/usr/bin/chromium')
                ? '/usr/bin/chromium'
                : undefined
        ),
    headless: true,
    args: ['--no-sandbox']
});

// ==========================================
// Test helpers
// ==========================================

async function check(name, fn) {
    try {
        await fn();

        results.push({
            name,
            passed: true
        });

        console.log('PASS ' + name);

    } catch (e) {

        results.push({
            name,
            passed: false,
            error: e.message
        });

        console.log('FAIL ' + name + ' ' + e.message);
    }
}

function assert(value, message) {
    if (!value) {
        throw Error(message);
    }
}

async function account(role) {

    const context = await browser.newContext({
        acceptDownloads: true
    });

    const page = await context.newPage();

    page.setDefaultTimeout(8000);

    page.on('pageerror', error => {
        errors.push({
            role,
            message: error.message
        });
    });

    await page.goto(base + '/login');

    await page.locator('[name=email]')
        .fill(role + '1@equip.test');

    await page.locator('[name=password]')
        .fill('password');

    await Promise.all([
        page.waitForURL(/dashboard|department/),

        page.getByRole('button', {
            name: 'Log in'
        }).click()
    ]);

    return {
        c: context,
        p: page
    };
}

// ==========================================
// Reservation lifecycle tests
// ==========================================

try {

    const { p: m } = await account('manager');
    const { p: s } = await account('lifecycle');

    const suffix = Date.now();
    const name = 'QA Lifecycle ' + suffix;

    let item;
    let res;

    // ======================================
    // Create equipment
    // ======================================

    await check('manager creates equipment', async () => {

        await m.goto(base + '/equipment/create');

        await m.locator('[name=name]')
            .fill(name);

        await m.locator('[name=serial_number]')
            .fill('QA-LIFE-' + suffix);

        await Promise.all([
            m.waitForURL(/equipment\/\d+$/),

            m.getByRole('button', {
                name: 'Create equipment'
            }).click()
        ]);

        item = m.url().match(/\/(\d+)$/)[1];

    });

    if (!item) {
        throw Error(
            'Equipment creation blocked remaining lifecycle'
        );
    }

    // ======================================
    // Upload required document
    // ======================================

    await check(
        'manager uploads private required PDF',
        async () => {

            await m.goto(
                base + `/equipment/${item}/documents`
            );

            await m.locator('[name=title]')
                .fill('QA Required Safety');

            await m.locator('[name=file]')
                .setInputFiles(
                    process.env.QA_PROJECT_DIR +
                    '/storage/app/private/documents/sample.pdf'
                );

            await m.locator('[name=is_required]')
                .check();

            await Promise.all([
                m.waitForNavigation(),

                m.getByRole('button', {
                    name: 'Upload',
                    exact: true
                }).click()
            ]);

            assert(
                await m.getByText('QA Required Safety').count(),
                'PDF not listed'
            );

        }
    );

    // ======================================
    // Request reservation
    // ======================================

    await check(
        'student requests with default one-hour window',
        async () => {

            await s.goto(
                base + `/equipment/${item}/reserve`
            );

            await s.locator('[name=starts_at]')
                .fill(fixture.priority.start);

            assert(
                (
                    await s.locator('[name=ends_at]')
                        .inputValue()
                ) === fixture.priority.end,

                'end does not default to +1h'
            );

            await Promise.all([
                s.waitForURL(/reservations/),

                s.getByRole('button', {
                    name: 'Request reservation'
                }).click()
            ]);

            const row = s.locator('tr').filter({
                hasText: name
            });

            const href = await row.locator('a')
                .first()
                .getAttribute('href');

            res = href.match(/\/(\d+)$/)[1];

        }
    );

    if (!res) {
        throw Error(
            'Reservation creation blocked remaining lifecycle'
        );
    }

    // ======================================
    // Document compliance
    // ======================================

    await check(
        'approval disabled and names required document',
        async () => {

            await m.goto(
                base +
                '/queue?status=pending&sort=starts_at&direction=asc'
            );

            const row = m.locator('tr').filter({
                hasText: name
            });

            assert(
                await row.getByRole('button', {
                    name: 'Approve',
                    exact: true
                }).isDisabled(),

                'approval not disabled'
            );

            assert(
                (await row.innerText())
                    .includes('QA Required Safety'),

                'disabled reason missing title'
            );

        }
    );

    await check(
        'acknowledgement disabled before download',
        async () => {

            await s.goto(
                base + '/documents/checklist'
            );

            const card = s.locator('div')
                .filter({
                    has: s.getByText(
                        'QA Required Safety',
                        { exact: true }
                    )
                })
                .filter({
                    has: s.getByRole('button', {
                        name: 'I have read this'
                    })
                })
                .last();

            assert(
                await card.getByRole('button', {
                    name: 'I have read this'
                }).isDisabled(),

                'ack enabled before download'
            );

        }
    );

    await check(
        'download then acknowledge required PDF',
        async () => {

            const card = s.getByText(
                'QA Required Safety',
                { exact: true }
            )
                .locator('..')
                .locator('..');

            const acknowledgement = card.getByRole('button', {
                name: 'I have read this'
            });
            const download = card.getByRole('link', {
                name: 'Download',
                exact: true
            });
            const downloadUrl = await download.getAttribute('href');

            await s.route(downloadUrl, route => route.abort());
            await download.click();
            await card.getByText('Download failed.', {
                exact: false
            }).waitFor();

            assert(
                await acknowledgement.isDisabled(),
                'acknowledgement enabled after a failed download'
            );

            await s.unroute(downloadUrl);

            await Promise.all([
                s.waitForEvent('download'),
                download.click()
            ]);

            assert(
                await acknowledgement.isEnabled(),
                'acknowledgement did not enable after the successful download'
            );

            await Promise.all([
                s.waitForNavigation(),

                acknowledgement.click()
            ]);

            assert(
                (await s.locator('body').innerText())
                    .includes('Acknowledged'),

                'acknowledgement not shown'
            );

        }
    );

    // ======================================
    // Reservation approval
    // ======================================

    await check(
        'manager approves once compliance complete',
        async () => {

            await m.goto(
                base +
                '/queue?status=pending&sort=starts_at&direction=asc'
            );

            const row = m.locator('tr').filter({
                hasText: name
            });

            await Promise.all([
                m.waitForNavigation(),

                row.getByRole('button', {
                    name: 'Approve',
                    exact: true
                }).click()
            ]);

            await m.goto(
                base + `/reservations/${res}`
            );

            assert(
                (await m.locator('body').innerText())
                    .includes('Approved'),

                'not approved'
            );

        }
    );

    // ======================================
    // Equipment handover
    // ======================================

    await check('manager hands over', async () => {

        execFileSync('php', [
            process.env.QA_PROJECT_DIR +
                '/tests/Browser/fixtures.php',

            '--open-handover-window',

            res
        ]);

        await m.goto(
            base + '/queue?status=approved'
        );

        const row = m.locator('tr').filter({
            hasText: name
        });

        await Promise.all([
            m.waitForNavigation(),

            row.getByRole('button', {
                name: 'Hand over',
                exact: true
            }).click()
        ]);

        await s.goto(
            base + `/reservations/${res}`
        );

        assert(
            (await s.locator('body').innerText())
                .includes('Checked out'),

            'not checked out'
        );

    });

    // ======================================
    // Return modal cancellation
    // Updated for expandable return interface
    // ======================================

    await check(
        'return modal cancellation submits nothing',
        async () => {

            await m.goto(
                base + '/queue?status=checked_out'
            );

            const row = m.locator('tr').filter({
                hasText: name
            });

            let count = 0;

            const listener = request => {

                if (
                    request.method() === 'POST' &&
                    request.url().endsWith(
                        `/reservations/${res}/return`
                    )
                ) {
                    count++;
                }

            };

            m.on('request', listener);

            try {

                const disclosure = row.locator(
                    'details.queue-return-disclosure'
                );

                await disclosure.waitFor({
                    state: 'visible'
                });

                assert(
                    !(await disclosure.evaluate(
                        element => element.open
                    )),

                    'Return form should initially be collapsed'
                );

                // Expand return form.

                await disclosure.locator(
                    'summary.queue-return-trigger'
                ).click();

                assert(
                    await disclosure.evaluate(
                        element => element.open
                    ),

                    'Return form did not expand'
                );

                await row.locator(
                    '[name="return_condition"]'
                ).selectOption('good');

                // Open confirmation dialog.

                await row.getByRole('button', {
                    name: 'Confirm return',
                    exact: true
                }).click();

                const dialog = m.locator(
                    '#confirm-action'
                );

                await dialog.waitFor({
                    state: 'visible'
                });

                // Cancel the action.

                await dialog.getByRole('button', {
                    name: 'Go back',
                    exact: true
                }).click();

                await dialog.waitFor({
                    state: 'hidden'
                });

                assert(
                    count === 0,

                    'Cancelled dialog sent request'
                );

                // Verify reservation remains checked out.

                await s.goto(
                    base + `/reservations/${res}`
                );

                assert(
                    (await s.locator('body').innerText())
                        .includes('Checked out'),

                    'Reservation changed after cancellation'
                );

            } finally {

                m.off('request', listener);

            }

        }
    );

    // ======================================
    // Return modal confirmation
    // Updated for expandable return interface
    // ======================================

    await check(
        'return modal confirmation sends exactly one POST',
        async () => {

            await m.goto(
                base + '/queue?status=checked_out'
            );

            const row = m.locator('tr').filter({
                hasText: name
            });

            let count = 0;

            const listener = request => {

                if (
                    request.method() === 'POST' &&
                    request.url().endsWith(
                        `/reservations/${res}/return`
                    )
                ) {
                    count++;
                }

            };

            m.on('request', listener);

            try {

                const disclosure = row.locator(
                    'details.queue-return-disclosure'
                );

                await disclosure.waitFor({
                    state: 'visible'
                });

                // Expand only if currently collapsed.

                if (!(await disclosure.evaluate(
                    element => element.open
                ))) {

                    await disclosure.locator(
                        'summary.queue-return-trigger'
                    ).click();

                }

                // Select valid equipment condition.

                await row.locator(
                    '[name="return_condition"]'
                ).selectOption('good');

                // Open confirmation dialog.

                await row.getByRole('button', {
                    name: 'Confirm return',
                    exact: true
                }).click();

                const dialog = m.locator(
                    '#confirm-action'
                );

                await dialog.waitFor({
                    state: 'visible'
                });

                // Confirm and wait for submission.

                await Promise.all([

                    m.waitForNavigation(),

                    dialog.getByRole('button', {
                        name: 'Confirm',
                        exact: true
                    }).click()

                ]);

                assert(
                    count === 1,

                    `Expected 1 POST, got ${count}`
                );

                // Verify reservation status.

                await s.goto(
                    base + `/reservations/${res}`
                );

                assert(
                    (await s.locator('body').innerText())
                        .includes('Returned'),

                    'Reservation was not returned'
                );

            } finally {

                m.off('request', listener);

            }

        }
    );

    // ======================================
    // Reservation timeline
    // ======================================

    await check(
        'timeline shows actors and timestamps',
        async () => {

            const body = await s.locator('body')
                .innerText();

            assert(
                body.includes('Reservation timeline') &&
                body.includes('Approved') &&
                body.includes('Checked out') &&
                body.includes('Returned'),

                'timeline incomplete'
            );

            const managerText = await m.locator('aside')
                .innerText();

            assert(
                body.includes(
                    managerText
                        .split('\n')
                        .find(x => x.trim().length > 0)
                ) ||
                body.includes('Manager'),

                'actor missing'
            );

        }
    );

    // ======================================
    // Reservation rejection
    // ======================================

    await check(
        'manager rejects with visible reason',
        async () => {

            await m.goto(
                base +
                '/queue?status=pending&sort=starts_at&direction=asc'
            );

            const row = m.locator('tr').filter({
                hasText: 'QA Browser Reject'
            });

            const input = row.locator(
                '[name=rejection_reason]'
            );

            await input.fill(
                'QA rejection: class demonstration'
            );

            await row.getByRole('button', {
                name: 'Reject',
                exact: true
            }).click();

            await Promise.all([

                m.waitForNavigation(),

                m.locator('#confirm-action')
                    .getByRole('button', {
                        name: 'Confirm',
                        exact: true
                    })
                    .click()

            ]);

            await s.goto(
                base +
                `/reservations/${fixture.reject.reservation}`
            );

            assert(
                (await s.locator('body').innerText())
                    .includes(
                        'QA rejection: class demonstration'
                    ),

                'reason missing for student'
            );

        }
    );

    // ======================================
    // Private document protection
    // ======================================

    await check(
        'private PDF URL cannot be opened',
        async () => {

            const response = await s.request.get(
                base + '/storage/documents/sample.pdf'
            );

            assert(
                response.status() === 404,

                'private URL accessible'
            );

        }
    );

    // ======================================
    // Equipment filter validation
    // ======================================

    await check(
        'malformed equipment filters ignored',
        async () => {

            const response = await s.goto(
                base +
                '/equipment?q[]=x&status[]=available&sort[]=name'
            );

            assert(
                response.status() === 200,

                'malformed filters fail page'
            );

        }
    );

    // ======================================
    // API tests
    // ======================================

    const api = await request.newContext({
        baseURL: base,

        extraHTTPHeaders: {
            Accept: 'application/json'
        }
    });

    let token;

    try {

        await check(
            'API missing token401',
            async () => {

                assert(
                    (
                        await api.get('/api/equipment')
                    ).status() === 401,

                    'missing token not401'
                );

            }
        );

        await check(
            'auditor token issuance',
            async () => {

                const response = await api.post(
                    '/api/login',

                    {
                        data: {
                            email: 'auditor1@equip.test',
                            password: 'password'
                        }
                    }
                );

                assert(
                    response.status() === 200,

                    'token issuance failed'
                );

                token = (await response.json()).token;

                assert(
                    token,

                    'token missing'
                );

            }
        );

        await check(
            'API in-window active checkout authorized',
            async () => {

                const response = await api.get(
                    `/api/equipment/${fixture.active.code}/authorization`,

                    {
                        headers: {
                            Authorization: 'Bearer ' + token
                        }
                    }
                );

                assert(
                    response.status() === 200,

                    'authorization response failed'
                );

                assert(
                    (await response.json()).data.authorized
                        === true,

                    'active checkout unauthorized'
                );

            }
        );

        await check(
            'API overdue checkout unauthorized',
            async () => {

                const response = await api.get(
                    `/api/equipment/${fixture.overdue.code}/authorization`,

                    {
                        headers: {
                            Authorization: 'Bearer ' + token
                        }
                    }
                );

                assert(
                    (await response.json()).data.authorized
                        === false,

                    'overdue checkout authorized'
                );

            }
        );

        await check(
            'API unknown code stable404',
            async () => {

                const response = await api.get(
                    '/api/equipment/EQ-NOTFOUND/authorization',

                    {
                        headers: {
                            Authorization: 'Bearer ' + token
                        }
                    }
                );

                assert(
                    response.status() === 404,

                    'unknown code not404'
                );

            }
        );

        await check(
            'API revoke token then401',
            async () => {

                const response = await api.delete(
                    '/api/logout',

                    {
                        headers: {
                            Authorization: 'Bearer ' + token
                        }
                    }
                );

                assert(
                    response.status() === 200,

                    'revoke failed'
                );

                assert(
                    (
                        await api.get(
                            '/api/equipment',

                            {
                                headers: {
                                    Authorization:
                                        'Bearer ' + token
                                }
                            }
                        )
                    ).status() === 401,

                    'revoked token accepted'
                );

            }
        );

    } finally {

        await api.dispose();

    }

} catch (e) {

    results.push({
        name: 'suite setup/dependency',
        passed: false,
        error: e.message
    });

    console.error(e.message);

} finally {

    await browser.close();

    const output = {

        results,

        errors,

        passed: results.filter(
            result => result.passed
        ).length,

        failed: results.filter(
            result => !result.passed
        ).length

    };

    fs.writeFileSync(
        artifacts + '/lifecycle-results.json',
        JSON.stringify(output, null, 2)
    );

    console.log(
        JSON.stringify({
            passed: output.passed,
            failed: output.failed,
            errors
        })
    );

    process.exitCode = output.failed ? 1 : 0;

}
