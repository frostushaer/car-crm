# Car Rental CRM

Car Rental CRM is a custom internal management system built with Laravel 11. It is designed to handle customer registration, document verification, vehicle availability tracking, rental booking workflows, agreement confirmation, vehicle assignments, reporting, and notifications.

The system is designed for rental company staff to manage day-to-day operations across multiple branches from a central admin dashboard. It utilizes the Sneat template for a clean, operational UI.

## Core Features

- **Dashboard**: Real-time KPI summaries, active bookings, and pending tasks.
- **Customer Management**: Register customers and store contact/license details.
- **Document Verification**: Upload and verify Australian/Overseas driving licenses and IDs.
- **Vehicle Inventory**: Track vehicle categories, operational status, and branch assignments.
- **Booking Workflow**: Date-based availability logic to prevent double-booking.
- **Agreement & Assignment**: Finalize rental agreements and assign specific vehicles to bookings.
- **Multi-Branch Support**: Enforce branch-level separation for location managers and staff.

## Technology Stack

- **Framework**: Laravel 11
- **Language**: PHP 8.2+
- **Database**: SQLite (Development) / MySQL 8+ (Production Ready)
- **Frontend**: Blade Templating + Bootstrap 5 (Sneat Theme) + Vanilla JS
- **Storage**: Laravel local/cloud storage for uploaded customer documents.

## Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+ and npm
- Git

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/frostushaer/car-crm.git
   cd car-crm
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install NPM dependencies and build assets**
   ```bash
   npm install
   npm run build
   ```

4. **Set up the environment**
   Copy the `.env.example` file to `.env`:
   ```bash
   cp .env.example .env
   ```
   Ensure your `.env` contains the correct database connection for SQLite:
   ```env
   DB_CONNECTION=sqlite
   # Make sure DB_HOST, DB_DATABASE etc are commented out or removed
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Create the SQLite database and run migrations**
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

7. **Link Storage**
   ```bash
   php artisan storage:link
   ```

8. **Serve the application**
   Start the Laravel development server:
   ```bash
   php artisan serve
   ```
   If making frontend changes, start Vite in another terminal:
   ```bash
   npm run dev
   ```

## Development Workflow
All architectural decisions, UI context, and workflow rules are stored in the `/context` directory. Always refer to `context/progress-tracker.md` and the relevant specification files before making changes.
