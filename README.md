# Laptop Asset & HelpDesk Management System

Laravel 11, Blade, Bootstrap 5, MySQL 8 and Spatie Laravel Permission.

## Ticket workflow and access rules

- **Admin:** full access to users, laptops, assignments, tickets, reports and imports/exports.
- **HelpDesk:** sees all tickets, can raise a ticket for any laptop, start work and resolve tickets.
- **User (employee):** can raise a ticket only for their currently assigned laptop and can view only tickets belonging to that currently assigned laptop. Users cannot start, assign or resolve tickets.
- Ticket details are protected by Laravel policies, not just hidden navigation links. Changing a ticket ID in the URL does not bypass the access check.
- Every ticket records its initial status and subsequent status changes. A ticket can have only one resolution.

## Requirements

- PHP 8.2+ with `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `curl`, `fileinfo` and `json` extensions
- Composer 2
- MySQL 8+

## Installation (Windows / XAMPP / Laragon)

1. Extract the ZIP and open a terminal in the `LaptopHelpDesk` folder.
2. Create a MySQL database named `laptop_helpdesk`.
3. Copy `.env.example` to `.env` and update `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD`.
4. Install dependencies and initialize the application:

   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan optimize:clear
   php artisan migrate --seed
   php artisan serve
   ```

   On macOS/Linux, use `cp .env.example .env` instead of `copy`.

5. Open `http://127.0.0.1:8000/login`.

## Demo accounts

All demo passwords are `Password@123`.

| Role | Username | Email |
|---|---|---|
| Admin | `admin` | `admin@example.com` |
| HelpDesk | `helpdesk` | `helpdesk@example.com` |
| User | `employee` | `employee@example.com` |

Change these demo credentials before using the system outside local development.

## Main ticket screens

- `/tickets`: ticket list and raise-ticket form.
- `/tickets/{id}`: ticket detail, status timeline and HelpDesk/Admin resolution form.
- `/my-laptop`: employee's currently assigned laptop.

## Notes

- The User's ticket list is scoped to their active laptop assignment. If a laptop is returned or reassigned, the former employee no longer sees tickets for that laptop.
- Bootstrap and Bootstrap Icons are loaded from CDNs, so the browser needs internet access for those assets. No frontend build is required for this Blade application.
- The supplied `.env` file is intentionally not included. Generate your own application key and configure your local database.
- Run `php artisan test` after installing the required PHP extensions. Review the remaining asset/import/report modules and complete UAT/security review before production deployment.


## OCAC Laptop Import setup

This project imports the OCAC workbook through `App\Imports\OcacLaptopImport`. Each serial number becomes one row in `laptops` and one row in `laptop_assignments`. The signing authority is used as both the user's `name` and `username`. The assignment table remains the source of truth for all assigned devices; `users.laptop_id` is only the latest/primary laptop pointer.

### Requirements

- PHP 8.2+ with `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `xml`, and `zip` enabled
- Composer 2
- MySQL 8+
- Node.js and npm (for frontend assets)

### Fresh local setup

```bash
cp .env.example .env
composer install
php artisan key:generate
# Create the database named in .env before running migrations.
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Do not run `php artisan migrate:fresh` against a database containing data you need.

### OCAC import behavior

- Upload the OCAC sheet using the Import Laptops page.
- District and delivery-location block records are created/reused because the OCAC sheet does not contain a block master column while the existing laptop schema requires `block_id`.
- The imported recipient gets the `User` role when the account has no role.
- Users can view all active laptops assigned to them and tickets associated with those assigned laptops.
- Duplicate laptop serial numbers are rejected for that Excel row; a failed row is rolled back without partially creating its laptops/assignments.
