# Phase 3: Booking Workflow

## Goal
Implement the core booking engine for the Car Rental CRM. This phase allows staff to create, manage, and view vehicle bookings while strictly enforcing date-based availability and preventing overlapping reservations for the same physical vehicle. 

## User Flow
1. User navigates to the Bookings section.
2. User clicks "Add Booking" and selects a Customer, a Vehicle, Pickup/Return Dates, and Locations.
3. The system validates the dates against existing bookings for that specific vehicle.
4. If the vehicle is available, the booking is saved with a `Pending` or `Confirmed` status.
5. The user is redirected to the Booking Detail page, which shows the booking schedule and placeholders for future modules (Agreements, Documents, Payments).

## Scope
### In Scope
- Bookings table and relationships.
- Booking CRUD flow (List, Create, Edit, View).
- Customer and Vehicle selection lookups.
- Branch-aware visibility and creation restrictions.
- Date/time selection for pickup and return.
- Backend logic to prevent overlapping active bookings for the same vehicle.
- Status workflow for a basic booking lifecycle.

### Out of Scope
- Document uploads and verification.
- Manual verification queues.
- Generating or signing rental agreements.
- The actual vehicle physical assignment/handover workflow (Check-in/Check-out logging).
- Payments and invoicing.
- Automated email/SMS notifications (these will be placeholders only).
- Public customer-facing portal.

## Required Existing Setup
- Users table with roles (Admin, Branch Manager/Staff).
- Branches table.
- Customers table (Foundation).
- Vehicles table (Foundation).
- Shared Admin UI Layout.

## Data Setup Needs

### New or Updated Tables
**`bookings`** table
- `id` (Primary Key)
- `branch_id` (Foreign Key, required)
- `customer_id` (Foreign Key, required)
- `vehicle_id` (Foreign Key, required)
- `pickup_date` (DateTime)
- `return_date` (DateTime)
- `pickup_location` (String, nullable)
- `return_location` (String, nullable)
- `status` (String, index)
- `notes` (Text, nullable)
- `created_by` (Foreign Key, nullable)
- `updated_by` (Foreign Key, nullable)
- `timestamps()`
- `softDeletes()`

### Suggested Booking Statuses
For this phase, use the following strictly enforced statuses:
- `Pending`: Booking created but awaiting manual confirmation/payment.
- `Confirmed`: Booking is locked in and vehicle is reserved for these dates.
- `Active`: The customer has picked up the car (Rental in progress).
- `Completed`: The car was returned and booking is closed.
- `Cancelled`: The booking was aborted.

### Relationships
- Booking `belongsTo` Branch
- Booking `belongsTo` Customer
- Booking `belongsTo` Vehicle
- Booking `belongsTo` User (creator/updater)
- Customer `hasMany` Bookings
- Vehicle `hasMany` Bookings
- Branch `hasMany` Bookings

## Routes / Pages
Prefix: `/admin/bookings` (or just `/bookings` if standard admin namespace)
- `GET /bookings` - Index (List)
- `GET /bookings/create` - Form to create
- `POST /bookings` - Store booking (with overlap validation)
- `GET /bookings/{booking}` - Show detail page
- `GET /bookings/{booking}/edit` - Form to edit
- `PUT /bookings/{booking}` - Update booking (with overlap validation)

## Recommended Files
- `database/migrations/xxxx_xx_xx_xxxxxx_create_bookings_table.php`
- `app/Models/Booking.php`
- `app/Http/Controllers/Admin/BookingController.php`
- `app/Http/Requests/Admin/StoreBookingRequest.php`
- `app/Http/Requests/Admin/UpdateBookingRequest.php`
- `resources/views/admin/bookings/index.blade.php`
- `resources/views/admin/bookings/create.blade.php`
- `resources/views/admin/bookings/edit.blade.php`
- `resources/views/admin/bookings/show.blade.php`

## Backend Pattern Requirements
- Validation must be strictly isolated to `FormRequest` classes.
- Controllers should remain thin; complex overlap logic can be placed in the `StoreBookingRequest`/`UpdateBookingRequest` via custom rules or in a lightweight service class if it gets too large.
- Enforce branch visibility via Eloquent Global Scopes or query scopes (e.g., `forUserBranch()`).

## UI Requirements
- Adhere to the existing Sneat template structures established in `01-foundation-layout.md`.
- Ensure consistent use of Bootstrap 5 forms, spacing, and cards.
- Statuses must have consistent badge colors (e.g., Pending = Warning, Confirmed = Primary, Active = Success, Completed = Secondary, Cancelled = Danger).
- Show detail page should have a 2-column layout (Left: Core Booking details, Right: Placeholders for Agreements/Payments).

## Filtering and Branch Awareness
- **Admins:** Can see all bookings, filter by branch, and select any branch/customer/vehicle combination when creating a booking.
- **Branch Users:** Can only see bookings belonging to their assigned branch. When creating a booking, the `branch_id` is locked to their branch, and they can only select customers and vehicles that belong to their branch.

## Validation Rules
- `customer_id`: Required, must exist in `customers`.
- `vehicle_id`: Required, must exist in `vehicles`.
- `pickup_date`: Required, must be a valid date/time, must be in the future (on create).
- `return_date`: Required, must be a valid date/time, must be *after* `pickup_date`.
- `status`: Required, must be one of the predefined booking statuses.

## Availability Logic Rules
- A vehicle is considered "Unavailable" for a given date range if it has an existing booking with a status of `Pending`, `Confirmed`, or `Active` where the dates overlap.
- `Cancelled` and `Completed` bookings do *not* block availability.
- Overlap checking logic:
  `Requested Pickup Date < Existing Return Date` AND `Requested Return Date > Existing Pickup Date`

## Overlap-Prevention Rules
- The system must reject the creation or update of a booking if the chosen `vehicle_id` has an overlapping reservation.
- For `UpdateBookingRequest`, the overlap query must explicitly exclude the current booking's ID to prevent the booking from blocking itself during an edit.

## Success Criteria
- A user can create a booking for a specific customer and vehicle.
- The system hard-blocks creating two overlapping bookings for the exact same physical vehicle.
- Non-admin users cannot see or manipulate bookings outside their branch.
- The UI handles the validation errors gracefully with clear user feedback.

## Deliverables
1. Bookings migration and Eloquent Model with constants/scopes.
2. Booking Controller and Form Requests handling date logic.
3. 4 Blade views integrating cleanly into the existing layout.

## Notes
- **Ambiguity Handled: Vehicle Selection:** There is often debate whether a booking reserves a "Category" or a "Specific Physical Vehicle". To prioritize the strict overlap-prevention requirement specified for Phase 3, we will mandate that `vehicle_id` is **required** at the time of booking creation. The booking immediately reserves that specific physical asset.
- If the business later requires "Category-only" reservations that are assigned to physical vehicles on the day of pickup, we can make `vehicle_id` nullable in a future phase and shift the overlap check to an `Assignment` workflow. For now, strict vehicle reservation is the safest, most concrete approach.
