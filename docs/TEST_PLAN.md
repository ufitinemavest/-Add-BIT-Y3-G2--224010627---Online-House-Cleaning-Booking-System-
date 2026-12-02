# Test Plan

Test environment: XAMPP, PHP 8+, MySQL, Google Chrome. Run all tests after importing `schema.sql` and `seed.sql`.

| # | Area | Test case | Steps | Expected result |
|---|---|---|---|---|
| 1 | Registration happy | Register valid client | Enter unique username, valid email and password with letters/numbers | Account is created; password is hashed; redirect to login |
| 2 | Registration failure | Duplicate email | Register using `admin@gmail.com` | Friendly duplicate-email error; no account inserted |
| 3 | Password failure | Weak password | Enter 7 characters or no number | Password validation error |
| 4 | Login happy | Valid admin login | Log in with seeded/admin credentials | Session starts; dashboard and admin navigation appear |
| 5 | Login failure | Wrong password | Submit valid email with wrong password | Generic invalid credentials message |
| 6 | Authorization | Client accesses user management | Register a separate client account, log in, then open `user/index` | 403 admin-only response |
| 7 | Booking create | Create valid future booking | Choose valid cleaner, service and future date | Booking created with status `pending` and linked to user |
| 8 | Booking failure | Double-book cleaner | Choose same cleaner and overlapping time | Conflict error; booking is not inserted |
| 9 | Booking edit | Owner edits own booking | Client edits their own valid booking | Booking updates; client cannot change status |
| 10 | Booking authorization | Client edits another user's booking | Change URL ID for another user's booking | 403 response; record unchanged |
| 11 | Booking delete | Delete owned booking | Confirm delete for own booking | Booking removed; CSRF-valid POST required |
| 12 | Booking CSRF | Missing CSRF token | Submit POST without token | 419/invalid-token response |
| 13 | Cleaner CRUD | Create and edit cleaner | A signed-in client adds cleaner, edits it, then deletes if unused | Correct create/update/delete behavior |
| 14 | Cleaner constraint | Duplicate cleaner phone | Add duplicate phone | Duplicate/validation error |
| 15 | Service CRUD | Create/edit/delete service | A signed-in client performs valid service operations | Correct CRUD behavior |
| 16 | Service constraint | Delete used service | Delete service referenced by booking | Deletion blocked with warning |
| 17 | Live JSON search | Search booking term | Type client, cleaner or status in search box | Debounced Fetch response updates table and count |
| 18 | JSON authorization | Search while logged out | Request `api/bookings` with no session | HTTP 401 JSON response |
| 19 | XSS | Script-like input | Enter `<script>` in a text field | Stored value is escaped and does not execute |
| 20 | SQL injection | Malicious search/login text | Enter SQL syntax in search/email fields | No SQL error or bypass; prepared statements return no access |

## Test Evidence to Attach

- phpMyAdmin table data for 4 entities
- Login success and failure screenshots
- CRUD operation screenshots
- Conflict and CSRF failure screenshots
- Live JSON search screenshot/network response
- Mobile viewport screenshot
- Demo video (2–3 minutes) or live demonstration
