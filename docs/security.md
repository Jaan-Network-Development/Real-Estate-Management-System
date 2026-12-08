# Security design

Standard: OWASP ASVS 5.0.0. Target: **Level 2** (multi-tenant SaaS holding personal and financial data).
Level 3 controls (hardware MFA, HSM, WAF-grade anomaly detection) are deliberately not applied.
This is a design record and self-assessment, not a certification or an independent test.

## Data classification (V14.1)

| Class | Data | Who may access | Protection |
|---|---|---|---|
| Secret | Password hashes, MFA seeds, recovery codes, app and DB keys | Nobody through the UI | bcrypt; seeds encrypted; recovery codes hashed; keys only in the environment |
| Restricted | Sick leave (health related) | The person, agency admins | Others only see "on leave" |
| Restricted | Property owner name, number, address | Admins, assigned agent, agents granted `owners.view` | Field-level checks on read and write |
| Restricted | Commissions, income and expenses | Agency admins | Admin-only (MFA mandatory); entries immutable, corrected by reversal; audit log |
| Confidential | Client contacts, requirements, budgets, inquiries, bookings, calls | Members of the owning agency, by permission | Tenant isolation, TLS, audit log |
| Confidential | Staff photos, company ID, annual leave, report comments | The agency (comments: person and admins) | Photos stored privately, re-encoded |
| Internal | Listings, locations, settings, subscription status | The agency; super admin sees subscription and counts only | Tenant isolation |

Retention: an agency may set a period (6 to 120 months, 24 suggested) after which inquiries are deleted daily; the default is to keep them.
Nothing else is deleted automatically. Periods for customers, leave, finance entries and audit logs are still to be decided,
as are obligations under Sri Lanka's Personal Data Protection Act (confirm with a lawyer).

## Roles and authorization (V8)

| Role | Scope |
|---|---|
| Super admin | Agencies, plans, subscription status, platform audit log. No access to agency business data. |
| Agency admin | Everything inside one agency, including users, permissions, settings, audit log. |
| Agent | What the admin grants (`app/Support/Permissions.php`). Own profile, leave and month-end figures only. |

* Every tenant table has `agency_id`; `BelongsToAgency` filters all queries and stamps new rows.
* `User` is not globally scoped: use `User::inCurrentAgency()`.
* Validation rules `exists`/`unique` bypass Eloquent scopes: always add `->where('agency_id', Tenancy::id())`.
* Console commands and queued jobs are **not** scoped. Wrap tenant work in `Tenancy::run()`.

## Subscription rules

Suspended agency: signed out. Expired subscription: read-only (data stays readable). Plan limits on users and
properties are checked under a row lock.

## Authentication and sessions (V6, V7)

* No public registration; the super admin creates agencies and the admin sets a password from an emailed link.
* Passwords: 12+ characters, no composition rules, banned context words, breached-password check in production.
* TOTP MFA mandatory for super admins and agency admins; recovery codes single use; codes cannot be replayed.
* Inactivity timeout 60 minutes, absolute 12 hours, no "remember me". Password change, deactivation or role change ends sessions.
* Login, reset and MFA endpoints are rate limited.

## Other controls

CSP without inline scripts, HSTS on HTTPS, frame blocking, no-store for signed-in pages (V3). Encrypted sessions.
CSV import and photo upload limits (V5). Append-only audit log of sign-ins, denials and data changes, field names only (V16).

## Documented deviations and gaps against Level 2

| Item | Decision / gap |
|---|---|
| 6.3.3 MFA | Optional for agents. Mitigations: least privilege, rate limits, short sessions, audit. Revisit before agents touch accounting. |
| 6.5.5 TOTP lifetime | One 30 s step of clock drift accepted either side. |
| 3.4.3 CSP | `unsafe-eval` (Alpine.js) and inline styles allowed. |
| 3.3.1 / 3.3.3 | Set `SESSION_COOKIE=__Host-...` in production. |
| 5.4.3 | Uploads are not virus scanned; images are re-encoded, CSV is parsed and not stored. |
| 7.4.3, 7.5.2 | Users can list their sessions and end all others after re-entering their password; not one at a time. |
| 16.4 | Audit log is append-only in the application only. Ship it to a separate system and revoke UPDATE/DELETE in the database. |
| 6.3.7 | No email notice when sign-in details change (Level 3). |

## Public inquiry form

The only unauthenticated write. Signed per-agency URL, CSRF token, 5 submissions a minute per address, honeypot field,
closed for suspended or expired agencies, and it reveals no property data. No CAPTCHA.

## Before full accounting is built

Today's module records commissions, income and expenses only. It has no export, ledger or second approver.

1. Separate permissions for viewing, entering and approving; MFA mandatory for anyone holding them.
2. Posted journal entries are immutable; corrections are reversing entries (2.3.3: database transactions).
3. Money as `decimal`, never float; balanced-entry and period-lock checks on the server.
4. Re-authentication and a second approver for large or irreversible actions.
5. Exports: escape CSV/spreadsheet formulas, log every export.
6. Any bank or tax identifiers are encrypted at column level.

## Before a mobile app / API

Token authentication with expiry and revocation, the same tenancy, permission, MFA and subscription checks, and rate limits.
Current checks are attached to web routes and do not automatically cover API routes.

## Production checklist

* `APP_ENV=production`, `APP_DEBUG=false`, HTTPS with TLS 1.2+, `SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true`, `SESSION_LIFETIME=60`.
* New `APP_KEY` and database password; non-root database user; secrets in a secrets manager. Changing `APP_KEY` later breaks MFA enrolments unless `APP_PREVIOUS_KEYS` is set.
* Configure trusted proxies if behind a load balancer; real mail transport; scheduled encrypted backups.
* Never run the demo seeders. Create the operator with `php artisan app:create-super-admin`.
* `composer audit` and `npm audit` on every release; set patch deadlines (15.1.1): critical 7 days, high 30, others 90.
