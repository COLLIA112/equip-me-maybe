# Equip Me Maybe Checkpoint API

Start the local demo at `http://127.0.0.1:8000` and import the [Postman collection](Equip-Me-Maybe.postman_collection.json). Run the requests in order. **Auditor login** stores the token in `token`. **List equipment** fills `equipment_code` if it is empty. To verify a specific item, set `equipment_code` to the text scanned from its QR label or to an `equipment.code` from **Active checkouts**. **Revoke current token** signs out the current device, and the next request confirms the revoked token returns `401`.

## Authentication and requests

Every protected request requires `Authorization: Bearer {{token}}`. The user must currently be a security auditor and the token must allow `checkpoint:verify`. A web session alone cannot authenticate these requests. The token expires 12 hours after issuance by default. Set `CHECKPOINT_TOKEN_TTL_MINUTES` to configure the lifetime. Signing in as an auditor in the browser opens a page with checkpoint access information and a sign-out button. Protected workspace pages still return `403` for this role.

| Postman request | Method and path | Successful response |
|---|---|---|
| Auditor login | `POST /api/login` | `200` with `token` and `abilities` |
| List equipment | `GET /api/equipment` | `200` with `data`, `links`, and `meta` |
| Verify equipment authorization | `GET /api/equipment/{code}/authorization` | `200` with one `data` object |
| Active checkouts, pages 1 and 2 | `GET /api/reservations/active?page=1` | `200` with `data`, `links`, and `meta` |
| Revoke current token | `DELETE /api/logout` | `200` with `{"message":"Token revoked."}` |

Send the login request as `Content-Type: application/json`. The following credentials are for a seeded local demo. `device_name` is optional and supports up to 100 characters. The response contains the plaintext token once and returns `"abilities": ["checkpoint:verify"]`.

```json
{
  "email": "auditor1@equip.test",
  "password": "password",
  "device_name": "Postman"
}
```

## Equipment and checkout pagination

Equipment and active checkouts return 20 records per page, starting at page 1. Follow `links.next` until it is `null`. `links` contains `first`, `last`, `prev`, and `next`. `meta` includes `current_page`, `last_page`, `per_page`, and `total`. A valid page number past the end returns an empty `data` array. An invalid page number returns `422` with `errors.page`.

The equipment directory accepts optional `lab_id` and `status` filters. It orders by name and then ID. `lab_id` must be a positive integer. Supported statuses are `available`, `reserved`, and `under_repair`. Pagination links preserve valid filters. Each row includes the item ID, QR code, name, serial number, status, status label, photo URL, lab, and tags.

The active checkout list includes items that have been handed over and remain in `checked_out` status, including overdue items. It orders by due time and then reservation ID. Each row contains `id`, `status`, `starts_at`, `ends_at`, `handed_over_at`, `returned_at`, `borrower`, and an `equipment` object. Date fields use ISO 8601. Use the authorization endpoint to determine whether any individual checkout is within its permitted window.

## Authorization response

The QR payload is the equipment code, such as `EQ-ABCD1234`. Pass it as one URL-encoded path segment. The API accepts lower-case input and trims surrounding whitespace. The response returns the stored code.

```json
{
  "data": {
    "equipment": {
      "id": 42,
      "code": "EQ-ABCD1234",
      "name": "Canon EOS R6",
      "status": "reserved"
    },
    "authorized": true,
    "borrower": "Example Borrower",
    "returns_at": "2026-11-20T13:00:00+00:00"
  }
}
```

Authorization starts at `starts_at` and ends at `ends_at`. It requires a recorded checkout. An existing item without a checkout returns `200` with `authorized: false` and null `borrower` and `returns_at`. A checkout recorded before its start or held past its end still shows the borrower and due time with `authorized: false`.

## Errors

API errors are JSON, including when the client omits `Accept: application/json`. Check the HTTP status and the `message` field. Validation errors also include `errors` keyed by field name. API responses suppress server debugging details.

| Status | Meaning |
|---|---|
| `401` | The bearer token is missing, invalid, expired, or revoked |
| `403` | The token lacks the checkpoint ability or its owner no longer has the security auditor role |
| `404` | An unknown or malformed equipment code returns `{"message":"Equipment not found."}` for an authenticated auditor |
| `422` | The login details, filters, or page number failed validation. Wrong credentials and non-auditor accounts return `errors.email` |
| `429` | The client exceeded six login attempts per minute. Use the `Retry-After` header |

To include **Active checkouts — wrong ability** in a collection run, create a short-lived token in `php artisan tinker` on a disposable local demo. Keep the value local to Postman.

```php
$auditor = App\Models\User::where('email', 'auditor1@equip.test')->firstOrFail();
$limited = $auditor->createToken('postman-limited-demo', ['checkpoint:other'], now()->addMinutes(10));
$limited->plainTextToken;
```

Set `limited_token` before running the collection. Afterwards, clear the variable and revoke the token in the same Tinker session with `$limited->accessToken->delete();`.

## QR controls and verification

- On an equipment detail page, the QR graphic encodes the printed equipment code. Managers and department heads with access can open the individual print label.
- In Equipment tools, **Choose QR labels to print** lists equipment within the user's management scope. Select individual labels or choose **Select all**. **Clear selection** removes every choice. **Print selected labels** becomes available when at least one label is selected. Print preview shows only the chosen label cards.
- At the manager's handover and return counter, **Find booking** accepts an equipment code or reservation number. A keyboard scanner can enter and submit a code. **Scan QR with camera** uses an available camera on HTTPS or localhost. A valid scan looks up the equipment in the manager's lab and identifies the item even without an approved booking or checkout. **Stop camera** releases the camera. If the camera disconnects, the preview closes and the manager can restart scanning or enter the code manually.

`php artisan test --filter=CheckpointApiTest` covers real bearer-token checks, lookup and validation failures, and a 23-checkout pagination fixture. `npm run test:browser` exercises label selection, print mode, and a camera stream containing a QR label generated by the application.
