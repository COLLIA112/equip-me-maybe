# Issue 8 fixes and verification

This change covers the 19 software and test items from the team checklist for GitHub revision `01277cf`. The three device checks at the end still need signoff.

## What changed

| Assigned area | Changes |
| --- | --- |
| Backend · Reimon Anton Del Rosario | **1.** A counter lookup shows the total and pages through every matching booking in the manager’s lab. **2.** The faculty-priority test uses separate borrowers so it reaches the priority decision. |
| API and QR · Jonathan Luke Ibay | **3.** Auditor email accepts mixed case. **4.** An unreadable JSON login gets HTTP 400. A readable request with missing fields gets 422. **5.** Login returns the token expiry time. **6.** The counter and checkpoint recognize mixed-case equipment codes, including older labels. **7.** Invalid equipment filters get field errors. **8.** The active-checkout list includes overdue items and offers links to each page. |
| API and QR · Jonathan Luke Ibay | **9.** Stop cancels a pending scan and releases the camera. **10.** Browsers without native QR detection load a reader bundled with the app. **11.** Overlong and unrelated labels are ignored, and scanning continues. **12.** The Postman collection signs out and verifies the revoked token gets HTTP 401. |
| Interface · Zachary Brent Ramos | **13.** The counter selects the previous code for the next keyboard scan. **14.** When two equipment labels are detected together, staff choose which booking to open. Handover and return still require their own action. **15.** Camera messages explain permission, connection, device or reader problems and keep manual entry available. **16.** Handover is disabled outside the booking window, including on a screen left open. **17.** The mobile search field and button have their own space above Notifications. |
| Integration · Colleen Margarette Jose | **18.** Fresh checkouts include the view, session and cache folders. Setup recreates missing folders and can run again on an existing installation. **19.** Three manager-permission tests use a different person’s booking for rejection, handover and return. |

The queue and notification statistics now use accessible label/value pairs. The sign-in card stays readable through its entrance animation. Browser tests use the documented Alt + / search shortcut, check filtered navigation independently, and use a fixed clock for the timezone check.

## Verification on December 1, 2026

| Check | Result on the patched build |
| --- | --- |
| Full PHP suite | 471 passed on SQLite and 471 passed on MariaDB. The real MariaDB concurrency test ran. |
| Repository browser suite | 119 passed in Chromium, including 20 lifecycle checks, 53 interface checks and 46 additional checks. |
| Camera selection | In Chromium, the app decoded two equipment labels from the same video frame. Selecting either item sent exactly one lookup. A single label opened its booking directly. Linux WebKit also decoded and selected from a pair of actual label images using the app’s bundled reader. Stop, cancel, overlong labels and manual entry were also checked. |
| Counter and mobile search | Chromium and Linux WebKit reached the 21st booking, accepted two keyboard scans in succession and showed the disabled handover state when appropriate. Both opened the correct search results when tapped at 320, 375, 390 and 414 pixels. |
| Checkpoint API | SQLite and MariaDB agreed on login, expiry, filters, case matching, pagination and sign-out. The full Postman collection passed 18 assertions across 12 requests on each. |
| Fresh setup | Setup installed the dependencies and built the frontend from source. The sign-in and health pages returned HTTP 200. Running setup a second time preserved the database. |

Use the project’s standard commands on a local development checkout. The browser runner creates its own disposable database.

```sh
npm ci
npm run build
php artisan test
npm run test:browser
```

See the README for PHP prerequisites, browser installation and the dedicated MariaDB test database used to check concurrent approvals. Checkpoint clients should follow `links.next` to read all pages of active checkouts. The new QR reader must be included in the frontend build. [Checkpoint API](API.md)

## Device checks still open

- On a real iPhone with Safari and an Android phone with Chrome, log in as a lab manager over HTTPS. Scan a single printed label, then two labels side by side. Choose each item in turn. Stop a scan and try typing after denying camera permission.
- Repeat the counter workflow in Firefox and record the browser version. The Linux test browser closed before it could open a tab.
