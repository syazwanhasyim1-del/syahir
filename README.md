# StayEase — Laravel Hotel Booking System

Laravel version of the supplied StayEase hotel booking prototype. The interface and room data follow the original HTML/CSS version; room, customer and booking records are stored in a local SQLite database instead of browser localStorage.

## Requirements
- PHP 8.2 or newer with PDO SQLite enabled
- Composer

## Run locally
1. Clone/download this repository and open a terminal in its root folder.
2. Install PHP dependencies: `composer install`
3. Create your environment file: copy `.env.example` to `.env` (Windows: `copy .env.example .env`; macOS/Linux: `cp .env.example .env`).
4. Generate the application key: `php artisan key:generate`
5. Create the SQLite database file: `type nul > database/database.sqlite` on Windows, or `touch database/database.sqlite` on macOS/Linux.
6. Create tables and add the sample rooms: `php artisan migrate --seed`
7. Start the server: `php artisan serve`
8. Open `http://127.0.0.1:8000` in your browser.

If you use MySQL instead, configure the `DB_*` values in `.env`, create the database, then run `php artisan migrate --seed`.

## Features
- Customer room search by dates, type and guest capacity
- Booking creation, simulated payment choice, customer booking history and cancellation
- Admin dashboard, room inventory CRUD/status, booking status management, customer records and CSV export
- Responsive StayEase interface based on the provided original template

## Prototype limitations
Customer login is a simple name/email demonstration and Admin is intentionally not protected, matching the supplied front-end prototype. Do not expose this version publicly or use it for real payment or production bookings. A production system needs proper authentication/authorization, database concurrency protection, secure deployment and a payment provider. Room photos and web fonts load from external URLs.
