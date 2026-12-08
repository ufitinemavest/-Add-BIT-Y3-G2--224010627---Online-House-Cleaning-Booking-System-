# SparkClean Cleaning Booking

A vanilla PHP, MySQL, HTML5, CSS3 and JavaScript cleaning appointment system built for the BIT Year 3 project.

## Features

- Registration and login with `password_hash()` / `password_verify()`
- Session authentication and role-based authorization (admin/client)
- Full CRUD for bookings, cleaners and services
- Any signed-in user can manage cleaner and service records; bookings are owner/admin-managed
- User CRUD for account administration
- Prepared PDO statements and server-side validation
- CSRF protection and output escaping
- Booking overlap prevention and live JSON search
- Responsive mobile-first interface

## Requirements

- XAMPP or PHP 8.1+
- MySQL/MariaDB
- Modern web browser

## Setup

1. Copy the project to `C:\xampp\htdocs\cleaning_booking`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. For a fresh install, import `database/schema.sql` in phpMyAdmin, then import `database/seed.sql`. The schema creates the `cleaning_booking` database and tables; the seed file adds the demo accounts, cleaners, services and bookings. Importing the schema drops and recreates its tables, so do not run it on a database with data you want to keep.
5. If needed, update database credentials in `app/config/config.php`.
6. Open `http://localhost/cleaning_booking/public/index.php`.

For an existing database with data you want to keep, do not re-import the schema; it drops and recreates the tables.

Default XAMPP database credentials:

```text
Host: 127.0.0.1
Database: cleaning_booking
Username: root
Password: (empty)
```

## Demo Accounts

Seeded accounts:

```text
Admin:  admin@gmail.com / Admin123
Client: client@gmail.com / Client123
```

Both demo passwords are stored as bcrypt hashes in `users.password_hash`. New users can also register as clients.

## Routes

| Route | Purpose | Access |
|---|---|---|
| `home/index` | Public landing page | Public |
| `home/dashboard` | Statistics dashboard | Login |
| `auth/register` | Create client account | Public |
| `auth/login` | Login | Public |
| `auth/logout` | Logout | Login |
| `booking/index` | List visible bookings | Login |
| `booking/create` | Create booking | Login |
| `booking/edit?id=X` | Edit booking | Owner or admin |
| `booking/delete` | Delete booking | Owner or admin |
| `cleaner/index` | List cleaners | Login |
| `cleaner/create` | Add cleaner | Login |
| `cleaner/edit?id=X` | Edit cleaner | Login |
| `cleaner/delete` | Delete cleaner | Login |
| `service/index` | List services | Login |
| `service/create` | Add service | Login |
| `service/edit?id=X` | Edit service | Login |
| `service/delete` | Delete service | Login |
| `user/index` | User administration | Admin |
| `user/role` | Change user role | Admin |
| `user/delete` | Delete user | Admin |
| `api/bookings?q=term` | JSON live booking search | Login |

## Database Design

The schema contains four entities: `users`, `cleaners`, `services`, and `bookings`. Primary keys, foreign keys, uniqueness constraints and rating/price/duration checks are included. `bookings.user_id` links each appointment to its account owner, keeping ownership in 3NF.

## Test Evidence

Execute the cases in `docs/TEST_PLAN.md`. Record browser screenshots, database screenshots and PHP error-log results in a submitted demo or PDF.
## INVALID LOGIN VALIDATION

 <img width="959" height="427" alt="email error on login" src="https://github.com/user-attachments/assets/25986415-b4c7-4585-a121-2b6c72465f67" />
 ## CSS PATH ERRORS
 
 <img width="605" height="476" alt="css error" src="https://github.com/user-attachments/assets/3914419f-a25e-4629-a90f-050a98a4345c" />
 ## REGISTER FAILED PATH
 <img width="356" height="356" alt="register failed" src="https://github.com/user-attachments/assets/db9b7d29-188b-465f-bb85-6179a501ba9e" />

 ## LOGIN  HAPPY PATH OR SUCCESS
 <img width="736" height="366" alt="login succes ful" src="https://github.com/user-attachments/assets/39d94db6-a8bb-466a-b8c0-f55f982370f1" />

 
 ##SERVICES FAILED PATH
 <img width="362" height="322" alt="service failed" src="https://github.com/user-attachments/assets/234ff4e1-6a95-48dd-ba14-261a5679b61b" />


## SERVICES  HAPPY PATH
 <img width="794" height="346" alt="sevice added" src="https://github.com/user-attachments/assets/2a53a1c1-b708-4798-a0d8-b8fd67bd5117" />

 CLEANERS FAILED PATH
 <img width="375" height="340" alt="cleaners fail" src="https://github.com/user-attachments/assets/0afa0e5d-675d-491d-8e29-835bb9e6b36f" />

 
CLEANER HAPPY PATH
<img width="845" height="346" alt="cleaner added" src="https://github.com/user-attachments/assets/639af12c-ab8c-4dd6-96ca-0fe17f834605" />


BOOKING HAPPY PATH
<img width="923" height="373" alt="booking success ful" src="https://github.com/user-attachments/assets/9ae0def8-0f9b-4feb-aa32-fc85e3848df3" />

BOOKING FAILED PATH
<img width="353" height="416" alt="booking failure" src="https://github.com/user-attachments/assets/31112b74-e0bd-44b7-a5b9-524ba8f81c57" />











## Submission

GitHub repository name format:

```text
BIT-Y3-G1-<REGNO>-CleaningBooking
```
