# Phase 6: Reporting and Notifications

## Goal
Establish a foundational reporting suite to monitor operational performance and a reliable notification layer to keep staff and customers informed. This phase introduces real-time generated reports (Revenue, Bookings, Utilization), basic CSV export capabilities, and standard Laravel-driven email notifications.

## User Flow
**Reporting:**
1. Admin or Branch Manager navigates to the "Reports" section via the sidebar.
2. User selects a report type (e.g., Revenue Report).
3. User applies date range and branch filters (branch filter restricted for non-admins).
4. The system calculates KPIs (total revenue, total bookings) and displays a tabular dataset for the selected period.
5. User clicks "Export CSV" to download the visible dataset synchronously.

**Notifications:**
1. A customer's booking status changes to `Confirmed` or an agreement is `Approved`.
2. The system dispatches an email notification to the customer.
3. If an important operational event occurs (e.g., a new booking is created), a database alert is logged for Admins/Branch Managers.

## Scope
### In Scope
- **Reports:**
  - Revenue Report (calculated from booking `total_price`).
  - Booking Report (volume and status distributions).
  - Vehicle Utilization Report (days booked vs days available).
- **Export Actions:** Synchronous CSV downloads for the above reports.
- **Notifications:**
  - Standard Laravel Mailables for customer emails (Booking Confirmation, Agreement Approved).
  - Database-driven internal alerts for Admins/Branch users (New Booking, Document Uploaded).

### Out of Scope
- Full advanced analytics warehouse (e.g., OLAP cubes).
- Public customer notification portal / inbox.
- SMS notifications (Future work).
- Payment receipts (Payments are out of scope).
- BI dashboards outside the internal admin app (e.g., Metabase/Tableau integrations).
- Full systemic audit-log module (Model event tracking for all tables).

## Required Existing Setup
- Users, Branches, Customers, Vehicles, Bookings, Documents, Agreements, Assignments tables.
- Shared Admin UI Layout with Bootstrap 5.
- Email configuration in `.env` (e.g., SMTP or Log driver).

## Data / Reporting Prerequisites
- **Revenue Definition:** Because actual payment processing is out of scope, "Revenue" is defined as the sum of the `total_price` field on `bookings` where the status is NOT `Cancelled`.
- **Utilization Definition:** Calculated by dividing the sum of booked days by the total days in the filtered period per vehicle.

## Modules Covered
1. **Reporting Module** (Controllers, Views, Export Services).
2. **Notification Module** (Mailables, DB Notifications).

## Report Types & KPI Definitions

### 1. Revenue Report
- **Purpose:** Track financial performance based on booked value.
- **KPIs:** Total Revenue, Average Booking Value.
- **Columns:** Booking ID, Customer, Branch, Dates, Total Price, Status.
- **Data:** Generated on demand.

### 2. Booking Report
- **Purpose:** Track operational volume and status distribution.
- **KPIs:** Total Bookings, Confirmed Bookings, Cancelled Bookings.
- **Columns:** Booking ID, Customer, Vehicle (if assigned), Branch, Status, Created At.
- **Data:** Generated on demand.

### 3. Vehicle Utilization Report
- **Purpose:** Identify which vehicles are generating value and which are sitting idle.
- **KPIs:** Fleet Average Utilization (%).
- **Columns:** Vehicle Reg, Make/Model, Branch, Days Booked, Days Idle, Utilization %.
- **Data:** Generated on demand.

## Filters
- **Date Range:** `start_date` and `end_date` (defaults to current month).
- **Branch:** Dropdown (Admin only; pre-filtered for branch staff).
- **Status:** Specific to the report (e.g., Booking Status for Booking Report).

## Export Requirements
- **Format:** CSV.
- **Delivery:** Synchronous stream download.
- **Scope:** Export matches the currently applied filters on the UI.

## Notification Types & Trigger Points
1. **Booking Confirmation Email:** Sent to Customer when booking status changes to `Confirmed`.
2. **Agreement Approved Email:** Sent to Customer when agreement status changes to `Approved`.
3. **Internal Admin Alert (Database):** Sent to branch staff when a new booking is created or a customer uploads a new document requiring verification.

## Routes / Pages
Prefix: `/admin`
- `GET /reports/revenue` - Revenue Report view
- `GET /reports/revenue/export` - CSV Export
- `GET /reports/bookings` - Bookings Report view
- `GET /reports/bookings/export` - CSV Export
- `GET /reports/utilization` - Utilization Report view
- `GET /reports/utilization/export` - CSV Export
- `GET /notifications` - Internal alerts inbox view
- `PATCH /notifications/{id}/read` - Mark alert as read

## Recommended Files
- `database/migrations/xxxx_xx_xx_create_notifications_table.php` (Laravel default)
- `app/Http/Controllers/Admin/ReportController.php`
- `app/Http/Controllers/Admin/NotificationController.php`
- `app/Mail/BookingConfirmed.php`
- `app/Mail/AgreementApproved.php`
- `app/Notifications/InternalAdminAlert.php`
- `resources/views/admin/reports/revenue.blade.php`
- `resources/views/admin/reports/bookings.blade.php`
- `resources/views/admin/reports/utilization.blade.php`
- `resources/views/admin/notifications/index.blade.php`
- `resources/views/emails/booking/confirmed.blade.php`

## Backend Pattern Requirements
- Keep complex reporting queries out of the controller. Use private methods or a small `ReportService`.
- Use Laravel's native Notification and Mail systems.
- Use `StreamedResponse` for CSV exports to keep memory usage low.

## Query / Performance Considerations
- Ensure appropriate indexes exist on `bookings.created_at`, `bookings.total_price`, and `bookings.status`.
- Avoid N+1 queries when looping through export data by eager loading `customer`, `vehicle`, and `branch`.

## UI Requirements
- Use Shared Admin Layout and Bootstrap 5.
- Reports should display KPI cards at the top (e.g., 3 columns of metrics).
- Notifications can be added to the top navbar as a bell icon with a dropdown, linking to the full index page.

## Branch Awareness and RBAC Rules
- **Admin:** Can filter reports by any branch. Receives notifications for all branches if subscribed.
- **Branch Users:** Report data strictly locked to their `branch_id`. Can only view internal notifications addressed to their branch. Backend query enforcement is mandatory.

## Validation / Business Rules
- Export actions must validate the same branch rules as the view.
- Emails must not hard-fail the application if SMTP is misconfigured; use queued jobs if possible, or handle exceptions gracefully.

## Success Criteria
- Staff can accurately view and export revenue and utilization metrics for their allowed branches.
- Customers receive a confirmation email when a booking is confirmed.
- Staff see an internal alert when action is required (e.g., new booking).

## Deliverables
1. `ReportController` with index and export methods for each report type.
2. Laravel Notification table migration and setup.
3. Mailables and Notification classes.
4. Blade views for reports and notifications.
5. Integration of the Notification bell into the existing layout.

## Notes
- **Deferred Complexity:** We are choosing synchronous CSV exports instead of background queued jobs with download links. For the expected data volume in Phase 6, `StreamedResponse` is perfectly safe and drastically reduces infrastructure complexity.
- **Revenue Assumption:** We assume `total_price` on the `bookings` table is the source of truth for revenue in this phase.
