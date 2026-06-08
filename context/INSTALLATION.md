# Car Rental CRM - Installation Guide

## Prerequisites

Ensure the following are installed:

- PHP 8.2 or later
- Composer
- SQLite (local development)
- Node.js 18+ and npm
- Git

## Step 1 - Clone Project

```bash
git clone https://github.com/frostushaer/car-crm.git
```

## Step 2 - Enter Project

```bash
cd car-crm
```

## Step 3 - Configure Environment

Copy environment file:

```bash
cp .env.example .env
```

Update `.env` database settings:

```env
APP_NAME="Car Rental CRM"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
```

## Step 4 - Generate App Key

```bash
php artisan key:generate
```

## Step 5 - Create Database

Create the SQLite database file:

```bash
touch database/database.sqlite
```

## Step 6 - Install Frontend Assets

```bash
npm install
```

If using Bootstrap manually:

```bash
npm install bootstrap @popperjs/core
```

## Step 7 - Run Migrations

```bash
php artisan migrate
```

## Step 8 - Start Local Server

```bash
php artisan serve
```

In another terminal, start Vite:

```bash
npm run dev
```

## Step 9 - Recommended Laravel Packages

Optional depending on implementation:

```bash
composer require laravel/breeze --dev
```

For role/permission handling:

```bash
composer require spatie/laravel-permission
```

For Excel exports:

```bash
composer require maatwebsite/excel
```

## Step 10 - Storage Link

```bash
php artisan storage:link
```

## Step 11 - Queue Setup

Use database queue driver if needed:

```bash
php artisan queue:table
php artisan migrate
```

Set in `.env`:

```env
QUEUE_CONNECTION=database
```

## Step 12 - Verify Setup

```bash
php artisan optimize:clear
php artisan route:list
php artisan migrate:status
```

## Next Step

After setup:

1. Create context files in `/context`
2. Build auth and admin layout
3. Create branch, customer, vehicle, and booking modules
