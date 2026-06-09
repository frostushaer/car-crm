# Phase 5: Agreements and Assignment

## Goal
Establish a robust workflow for reviewing rental agreements and assigning specific vehicles to bookings. This phase introduces an approval process for agreements and a historical tracking table for vehicle assignments, ensuring that vehicles are only assigned when all prerequisites (verified documents, approved agreement) are met and the vehicle is available.

## User Flow
1. Staff navigate to a Booking that is in `Pending` or `Confirmed` status.
2. The system checks if the Customer has required verified documents (e.g., Driving Licence).
3. Staff generates or reviews a manual rental agreement and logs it in the system.
4. Staff marks the Agreement as `Approved` or `Rejected`.
5. Once the Agreement is `Approved` and Documents are `Verified`, Staff can proceed to Vehicle Assignment.
6. Staff selects an available Vehicle for the Booking's date range.
7. The system creates a `vehicle_assignments` record and updates the Booking to point to the active vehicle.
8. If a vehicle breaks down or a change is needed, Staff reassigns the vehicle, which creates a new `vehicle_assignments` record (preserving history).

## Scope
### In Scope
- `agreements` table and model.
- Agreement review and approval workflow (Pending, Approved, Rejected).
- `vehicle_assignments` table and model for historical assignment tracking.
- Assignment workflow linking eligibility to booking state, verified documents, and approved agreements.
- Enforcing vehicle availability (no overlapping active assignments for the same date range).
- Reassignment logic preserving history via new rows.

### Out of Scope
- Online signatures with external providers (e.g., DocuSign).
- Payment handling or automated invoicing.
- Reporting implementation.
- Notifications implementation.
- Public customer portal.
- OCR/KYC automation.
- Advanced global audit log system (assignment history handles vehicle history sufficiently for now).

## Required Existing Setup
- Users, Branches, Customers, Vehicles, Bookings tables.
- Customer Documents table with Verification workflow.
- Shared Admin UI Layout with Bootstrap 5.

## Data Setup Needs

### New or Updated Tables

**`agreements`**
- `id` (Primary Key)
- `branch_id` (Foreign Key, required)
- `booking_id` (Foreign Key, required, cascade on delete)
- `status` (String, default 'Pending')
- `approved_by` (Foreign Key, nullable)
- `approved_at` (DateTime, nullable)
- `notes` (Text, nullable)
- `created_by` (Foreign Key, nullable)
- `updated_by` (Foreign Key, nullable)
- `timestamps()`
- `softDeletes()`

**`vehicle_assignments`**
- `id` (Primary Key)
- `branch_id` (Foreign Key, required)
- `booking_id` (Foreign Key, required, cascade on delete)
- `vehicle_id` (Foreign Key, required)
- `assigned_by` (Foreign Key, nullable)
- `assigned_at` (DateTime, nullable)
- `unassigned_at` (DateTime, nullable)
- `notes` (Text, nullable)
- `timestamps()`
- `softDeletes()`

### Relationships
- **Agreement:** `belongsTo` Branch, `belongsTo` Booking, `belongsTo` User (approved_by), `belongsTo` User (created_by/updated_by).
- **VehicleAssignment:** `belongsTo` Branch, `belongsTo` Booking, `belongsTo` Vehicle, `belongsTo` User (assigned_by).
- **Booking:** `hasOne` Agreement, `hasMany` VehicleAssignments.
- **Vehicle:** `hasMany` VehicleAssignments.

### Agreement Statuses
- `Pending`: Agreement created, awaiting staff review.
- `Approved`: Agreement confirmed and signed manually by the customer.
- `Rejected`: Agreement voided or declined.

### Assignment Statuses / States
- **Is there only one active assignment per booking?** Yes. Only one assignment per booking should be active (where `unassigned_at` is null).
- **Can reassignment happen before rental start?** Yes, staff can change the assigned vehicle.
- **Should reassignment preserve history in new rows or overwrite the same row?** Preserve history. A reassignment will stamp `unassigned_at` on the previous record and create a new row.
- **Should a booking require approved agreement plus verified documents before assignment?** Yes, to enforce compliance, the system must check for an `Approved` agreement and at least one `Verified` Driving Licence.

## Routes / Pages
Prefix: `/admin`
- `GET /agreements` - Index (List of agreements with filters)
- `POST /bookings/{booking}/agreements` - Create a pending agreement for a booking
- `PATCH /agreements/{agreement}/approve` - Mark as Approved
- `PATCH /agreements/{agreement}/reject` - Mark as Rejected
- `GET /assignments` - Index (List of recent vehicle assignments)
- `POST /bookings/{booking}/assignments` - Assign a vehicle to a booking (handles reassignment logic)

## Recommended Files
- `database/migrations/xxxx_xx_xx_xxxxxx_create_agreements_table.php`
- `database/migrations/xxxx_xx_xx_xxxxxx_create_vehicle_assignments_table.php`
- `app/Models/Agreement.php`
- `app/Models/VehicleAssignment.php`
- `app/Http/Controllers/Admin/AgreementController.php`
- `app/Http/Controllers/Admin/VehicleAssignmentController.php`
- `resources/views/admin/agreements/index.blade.php`
- `resources/views/admin/assignments/index.blade.php`
- `resources/views/admin/bookings/partials/agreements-tab.blade.php` (if injecting into booking detail)
- `resources/views/admin/bookings/partials/assignments-tab.blade.php`

## Backend Pattern Requirements
- Validations should be isolated to `FormRequest` classes where applicable.
- Reassignment logic should be wrapped in a database transaction to ensure atomicity (unassigning the old vehicle and assigning the new one).
- Eligibility logic (checking for verified docs and approved agreements) should be encapsulated in a helper method on the `Booking` model (e.g., `isEligibleForAssignment()`).

## Availability and Assignment Rules
- A vehicle can only be assigned if its status is `Available`.
- A vehicle cannot be assigned if it has overlapping active assignments (`unassigned_at` is null) for the booking's date range.
- Assignment is mandatory before a booking can transition from `Confirmed` to `Active` (when the car is picked up).

## UI Requirements
- Use Shared Admin Layout and Bootstrap 5.
- Status badges should align with `ui-context.md` (e.g., Approved = Success, Pending = Warning).
- Avoid excessive JS; standard form submissions and redirects are preferred.
- Reassignment should be a clean modal or form selection on the Booking detail page.

## Filtering and Branch Awareness
- **Admin:** Can view and manage agreements/assignments across all branches.
- **Branch Users:** Restricted to their own branch. Backend query enforcement is mandatory using the existing `forUserBranch` scope.
- 403 Forbidden responses must be triggered if a user attempts to approve or assign a record outside their branch scope.

## Validation Rules
- **Agreements:** Can only be approved if they are currently `Pending`.
- **Assignments:** 
  - `vehicle_id` must exist, belong to the correct branch, and be available for the dates.
  - The booking must have an `Approved` agreement.
  - The booking customer must have a `Verified` driving licence.

## Workflow Rules
- **Pending -> Approved / Rejected** for Agreements.
- **Assignment Creation:**
  1. Check eligibility.
  2. If an active assignment exists, stamp `unassigned_at` with `now()`.
  3. Create new `vehicle_assignments` row.
  4. Optionally update `booking.vehicle_id` cache if the data model relies on it.

## Success Criteria
- Staff can generate a `Pending` agreement for a booking and subsequently approve it.
- Staff can only assign a vehicle if the agreement is approved and documents are verified.
- The assignment history is preserved cleanly when reassigning a vehicle.
- Branch rules are strictly enforced at the database level.

## Deliverables
1. Migrations for `agreements` and `vehicle_assignments`.
2. Eloquent models with relationships, scopes, and constants.
3. Controllers and routes for managing agreements and assignments.
4. Validation requests and transaction-safe reassignment logic.
5. Blade views or partials integrated into the admin dashboard.

## Notes
- **Phased Approach Decision:** We are treating `vehicle_assignments` as a historical log table, while the `Booking` model maintains a `vehicle_id` foreign key. The `vehicle_id` on the booking will represent the *current* target vehicle (useful for quick availability checks), while the `vehicle_assignments` table tracks *when* the assignment actually occurred and who did it. This avoids overcomplicating simple queries while maintaining an audit trail.
