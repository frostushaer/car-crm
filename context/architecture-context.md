# Architecture Context

## System Summary

Car Rental CRM is a Laravel-based internal admin system for managing customer registration, document verification, bookings, vehicle assignment, reporting, and notifications for a car rental business.

## Recommended Stack

| Layer               | Technology                                | Purpose                          |
| ------------------- | ----------------------------------------- | -------------------------------- |
| Backend Framework   | Laravel 11                                | Core application framework       |
| Language            | PHP 8.2+                                  | Backend language                 |
| Frontend Templating | Blade                                     | Server-rendered admin UI         |
| Styling             | Bootstrap 5                               | Admin UI styling                 |
| JavaScript          | Vanilla JS / small modular JS             | Form and UI interactions         |
| Database            | SQLite                                    | Relational database              |
| ORM                 | Eloquent ORM                              | Data access                      |
| Auth                | Laravel Auth / Breeze / custom admin auth | Authentication                   |
| File Storage        | Laravel Storage                           | Document upload handling         |
| Queue               | Laravel Queues                            | Email and notification jobs      |
| Mail                | Laravel Mail                              | Booking confirmations and alerts |
| Hosting             | AWS / DigitalOcean                        | Deployment                       |
| Admin Panel         | Custom CRM dashboard                      | Business operations UI           |

## Recommended Project Structure

```txt
car-rental-crm/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Auth/
│   │   │   ├── CustomerController.php
│   │   │   ├── VehicleController.php
│   │   │   ├── BookingController.php
│   │   │   ├── DocumentController.php
│   │   │   └── ReportController.php
│   │   ├── Requests/
│   │   └── Middleware/
│   ├── Models/
│   ├── Services/
│   ├── Actions/
│   ├── Policies/
│   └── Mail/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── public/
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   ├── customers/
│   │   ├── vehicles/
│   │   ├── bookings/
│   │   ├── documents/
│   │   └── reports/
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php
│   └── auth.php
├── storage/
├── tests/
└── context/
```

## Core Domain Models

### Branch

Rental location such as Sydney or Brisbane.

### Customer

Stores customer identity, contact details, address, and licence information.

### CustomerDocument

Stores uploaded identity and licence files and their verification status.

### Vehicle

Stores vehicle inventory, category, branch assignment, and current operational status.

### Booking

Represents a rental booking for a customer over a date range.

### Agreement

Represents agreement approval and confirmation state for a booking.

### VehicleAssignment

Tracks which vehicle was assigned to which booking.

### NotificationLog

Tracks outgoing notifications and email events.

## Suggested Database Tables

- branches
- users
- customers
- customer_documents
- vehicles
- bookings
- agreements
- vehicle_assignments
- notification_logs
- audit_logs

## Key Relationships

- A branch has many customers, vehicles, and bookings.
- A customer has many documents and bookings.
- A booking belongs to one customer and one branch.
- A booking may have one agreement.
- A booking may have one assigned vehicle record.
- A vehicle can have many assignment records over time.

## Architecture Rules

1. The system is single-company, multi-branch.
2. Branch-level separation must be enforced in queries for non-admin users.
3. Vehicle availability must be calculated using booking date overlap checks.
4. Soft deletes should be used on business-critical tables.
5. File metadata is stored in SQLite; uploaded files are stored via Laravel Storage.
6. All create, update, delete actions should be auditable.
7. Business logic should not live directly inside Blade templates.
8. Controllers should remain thin; use Form Requests, Services, or Actions.

## Booking Status Flow

Draft → Pending Verification → Pending Agreement → Confirmed → Active Rental → Completed → Cancelled

## Vehicle Status Flow

Available → Reserved → Rented → Maintenance → Inactive

## Auth and RBAC

### Roles

- Admin
- Location Manager
- Staff

### Rules

- Admin can access all branches and settings.
- Location Manager can manage records within assigned branch.
- Staff can handle customer, document, and booking operations within permission scope.

## Backend Patterns

- Use Form Request classes for validation.
- Use Eloquent scopes for common filters.
- Use Service classes for booking availability, vehicle assignment, and document verification flows.
- Use Policies/Gates for access control.
- Use queued jobs for email notifications.

## Performance Guidance

- Index branch_id, customer_id, vehicle_id, status, pickup_date, return_date.
- Use eager loading to avoid N+1 queries.
- Paginate all admin lists.
- Offload heavy exports and email sending to queues.
