# Core Master Data - Feature Spec

## Goal
Build the Phase 2 Core Master Data foundation for Car Rental CRM so authenticated staff can manage branches, customers, and vehicles inside the shared admin dashboard layout established in Phase 1. This phase should turn the current placeholder pages into working CRUD foundations for the three master data areas that all later booking, document, agreement, and assignment modules depend on. [file:6][file:7][file:5]

## User Flow
1. Authenticated admin or staff user opens the Customers, Vehicles, or Branches section from the protected admin dashboard. [file:6][file:9]
2. User sees a searchable, paginated list page rendered inside the shared admin layout with branch-aware filtering and consistent toolbar patterns. [file:3][file:8]
3. User can create a new customer record with personal details, licence details, and branch association where applicable. [file:5][file:7]
4. User can create a new vehicle with registration, category, branch assignment, and operational status. [file:5][file:7]
5. Admin user can review and manage branch records, including active or inactive status for Sydney and Brisbane and future branches if added later. [file:5][file:7]
6. User can open detail or edit pages to update master data without leaving the shared admin workflow. [file:3][file:8]
7. Non-admin branch users should only see records for their assigned branch once branch-level restrictions are applied in backend queries. [file:7][file:8]

## Scope
This feature spec covers only the foundational CRUD and list management for branches, customers, and vehicles.

Included:
- Branch module foundation for list, create, edit, and status management.
- Customer module foundation for list, create, edit, view, and basic search/filter workflows.
- Vehicle module foundation for list, create, edit, view, and branch/category/status filtering.
- Branch-aware query filtering for non-admin users.
- Shared page headers, filters, tables, forms, and empty states following the UI context.
- Soft delete support for core business records where appropriate.
- Validation through dedicated Form Request classes.
- Named routes, thin controllers, Eloquent relationships, and reusable query scopes. [file:7][file:8][file:3]

Not included:
- Booking CRUD or availability logic.
- Customer document upload and verification workflow.
- Agreement approval logic.
- Vehicle assignment logic.
- Revenue or utilization reports implementation.
- Fine-grained RBAC beyond role-based visibility needed for this phase.
- Public booking portal or payment integration. [file:6][file:5][file:7]

## Data Setup Needs
### Required Existing Setup
- Laravel project, authentication, protected admin layout, sidebar, navbar, and placeholder pages are already in place from Phase 1. [file:6][file:9]
- Branch seed data currently includes Sydney and Brisbane. [file:6][file:5]
- Users table already includes role and branch linkage groundwork. [file:6][file:9]

### New or Updated Tables
#### branches
Confirm or extend the existing branches table to support long-term operational use.

Suggested fields:
- id
- name
- city
- state
- is_active
- created_at
- updated_at

Rules:
- Branch name must be unique.
- Sydney and Brisbane remain seeded defaults.
- Inactive branches should not be selectable in new operational forms unless explicitly allowed. [file:9][file:7]

#### customers
Create the customers table as a core business table.

Suggested fields:
- id
- branch_id nullable or required based on final policy
- first_name
- last_name
- mobile_number
- email nullable
- driving_licence_number
- driving_licence_country nullable
- address_line_1
- address_line_2 nullable
- city nullable
- state nullable
- postcode nullable
- notes nullable
- created_by nullable
- updated_by nullable
- created_at
- updated_at
- deleted_at

Rules:
- Soft deletes should be enabled.
- Mobile number should be searchable.
- Email can be nullable if walk-in or phone-only customers are allowed.
- Keep schema focused on known requirements only; document uploads belong to a later phase. [file:5][file:7][file:8]

#### vehicles
Create the vehicles table as a core business table.

Suggested fields:
- id
- branch_id
- registration_number
- make nullable
- model nullable
- year nullable
- category
- transmission nullable
- fuel_type nullable
- seats nullable
- color nullable
- status
- notes nullable
- created_at
- updated_at
- deleted_at

Rules:
- Soft deletes should be enabled.
- Registration number must be unique.
- Status should align with documented vehicle flow: Available, Reserved, Rented, Maintenance, Inactive.
- Category options should start from documented business categories and remain configurable in code as a centralized constant or enum-like mapping. [file:5][file:7][file:8]

### Suggested Seed or Reference Data
Initial vehicle categories based on current business context:
- Sedan
- Premium Sedan
- SUV
- EV
- Premium SUV
- Van
- Hatch [file:5]

Initial vehicle statuses:
- Available
- Reserved
- Rented
- Maintenance
- Inactive [file:7]

## Routes Pages
### Protected Routes
Add protected admin routes for the Phase 2 modules.

Recommended route set:
- GET branches
- GET branches/create
- POST branches
- GET branches/{branch}/edit
- PUT or PATCH branches/{branch}
- GET customers
- GET customers/create
- POST customers
- GET customers/{customer}
- GET customers/{customer}/edit
- PUT or PATCH customers/{customer}
- GET vehicles
- GET vehicles/create
- POST vehicles
- GET vehicles/{vehicle}
- GET vehicles/{vehicle}/edit
- PUT or PATCH vehicles/{vehicle} [file:7][file:8]

Optional for this phase only if safe and aligned:
- DELETE customers/{customer}
- DELETE vehicles/{vehicle}
- DELETE branches/{branch} only when business rules permit; otherwise prefer activeinactive state toggling. [file:7][file:8]

### Route Naming
Use Laravel dot notation names such as:
- branches.index
- branches.create
- branches.store
- branches.edit
- branches.update
- customers.index
- customers.create
- customers.store
- customers.show
- customers.edit
- customers.update
- vehicles.index
- vehicles.create
- vehicles.store
- vehicles.show
- vehicles.edit
- vehicles.update [file:8]

## Recommended Files
### Controllers
- app/Http/Controllers/Admin/BranchController.php
- app/Http/Controllers/Admin/CustomerController.php
- app/Http/Controllers/Admin/VehicleController.php [file:7][file:8]

### Requests
- app/Http/Requests/Admin/StoreBranchRequest.php
- app/Http/Requests/Admin/UpdateBranchRequest.php
- app/Http/Requests/Admin/StoreCustomerRequest.php
- app/Http/Requests/Admin/UpdateCustomerRequest.php
- app/Http/Requests/Admin/StoreVehicleRequest.php
- app/Http/Requests/Admin/UpdateVehicleRequest.php [file:7][file:8]

### Models
- app/Models/Branch.php
- app/Models/Customer.php
- app/Models/Vehicle.php [file:7][file:8]

### Views
- resources/views/admin/branches/index.blade.php
- resources/views/admin/branches/create.blade.php
- resources/views/admin/branches/edit.blade.php
- resources/views/admin/customers/index.blade.php
- resources/views/admin/customers/create.blade.php
- resources/views/admin/customers/edit.blade.php
- resources/views/admin/customers/show.blade.php
- resources/views/admin/vehicles/index.blade.php
- resources/views/admin/vehicles/create.blade.php
- resources/views/admin/vehicles/edit.blade.php
- resources/views/admin/vehicles/show.blade.php [file:7][file:8]

### Shared UI Partials or Components
- resources/views/admin/partials/page-header.blade.php
- resources/views/admin/partials/filter-toolbar.blade.php
- resources/views/admin/partials/empty-state.blade.php
- resources/views/admin/partials/status-badge.blade.php

Use shared partials only where repetition is real; avoid over-abstraction too early. [file:3][file:8]

## Blade Layout Structure
All Phase 2 pages must render inside the established protected admin layout from Phase 1. The shared sidebar, top navbar, flash message area, and content container should remain the shell for all new master data pages. [file:9][file:3]

Each module page should follow the documented admin page structure:
1. Page header with title and primary action button.
2. Search and filter toolbar.
3. Main content card or table.
4. Pagination footer where relevant.
5. Empty state when no records exist. [file:3]

## Branch Module Requirements
### Purpose
The Branch module should provide the minimum internal management needed to support a single-company, multi-branch rental operation across Sydney and Brisbane, while remaining simple enough for the current project stage. [file:7][file:5]

### Required Pages
- Branch list page
- Branch create page or modal
- Branch edit page or modal

### Branch List Requirements
- Show branch name, city, state, active status, and basic counts only if easily available.
- Include search by branch name or city.
- Include activeinactive filter.
- Use pagination if list size grows.
- Edit action should be obvious.
- Prefer status toggle over destructive delete. [file:3][file:8]

### Branch Form Requirements
Fields:
- Name
- City
- State
- Active status

Rules:
- Keep branch forms intentionally small.
- Prevent duplicate names.
- Clearly indicate whether a branch is operational. [file:9][file:3]

## Customer Module Requirements
### Purpose
The Customer module should establish the central customer registry needed before document verification, bookings, agreements, and rental history can function. [file:5][file:7]

### Required Pages
- Customer list page
- Customer create page
- Customer edit page
- Customer detail page

### Customer List Requirements
- Search by first name, last name, mobile number, email, or licence number.
- Filter by branch.
- Paginate results.
- Show customer name, branch, mobile number, email, licence number, created date, and quick actions.
- Non-admin users should only see records for their own branch through backend query constraints.
- Empty state should include a clear Add Customer action. [file:3][file:7][file:8]

### Customer CreateEdit Form
Sections:
1. Personal Details
2. Contact Details
3. Licence Details
4. Address Details
5. Internal Notes

Suggested fields:
- First name
- Last name
- Mobile number
- Email
- Driving licence number
- Driving licence country optional
- Address line 1
- Address line 2
- City
- State
- Postcode
- Branch if user role allows branch selection
- Notes [file:5][file:3]

### Customer Detail Page
Display:
- Full name
- Contact details
- Licence details
- Address
- Assigned branch
- Audit-friendly timestamps
- Placeholder tabs or summary blocks for future Documents and Bookings sections

Do not implement real document or booking history in this phase, but the page should be ready to host them later. [file:3][file:5]

## Vehicle Module Requirements
### Purpose
The Vehicle module should establish the inventory foundation required before date-based availability, assignments, and booking operations are built. [file:5][file:7]

### Required Pages
- Vehicle list page
- Vehicle create page
- Vehicle edit page
- Vehicle detail page

### Vehicle List Requirements
- Search by registration number, make, model, or category.
- Filter by branch, category, and status.
- Paginate results.
- Show registration number, category, branch, status, and key identifying info.
- Status badges must use consistent colour mapping from the UI context. [file:3][file:7]

### Vehicle CreateEdit Form
Suggested fields:
- Registration number
- Make
- Model
- Year
- Category
- Branch
- Transmission optional
- Fuel type optional
- Seats optional
- Color optional
- Status
- Notes [file:5][file:7]

### Vehicle Detail Page
Display:
- Registration number
- Category
- Branch
- Current status
- Vehicle attributes
- Notes
- Placeholder area for future booking history and assignment history

Do not implement availability calendar or assignment timeline in this phase. [file:5][file:7]

## Filtering and Branch Awareness
Branch context is a core architectural rule, so this phase must establish branch-aware filtering patterns now rather than later. The system is a single-company, multi-branch dashboard, and non-admin users should be restricted at query level to their assigned branch records. [file:7][file:6]

Required rules:
- Admin can view all branch records.
- Location Manager and Staff should be limited to assigned branch data where branch assignment exists.
- Branch filter controls should still be visible where useful, but backend enforcement must not rely on hidden UI alone.
- Reusable query scopes should be created for branch and status filters when they reduce duplication. [file:7][file:8]

## Validation Rules
### Branch
- Name is required.
- Name must be unique.
- City is required.
- State is required.
- is_active should default to true when not provided. [file:9][file:8]

### Customer
- First name is required.
- Last name is required.
- Mobile number is required.
- Email is nullable but must be valid if present.
- Driving licence number is required.
- Branch assignment should follow role and branch access rules.
- Keep validation aligned with known questionnaire fields only. [file:5][file:8]

### Vehicle
- Registration number is required and unique.
- Category is required.
- Branch is required.
- Status is required.
- Restrict status values to the documented vehicle workflow states. [file:5][file:7][file:8]

## Backend Pattern Requirements
Follow the project architecture and code standards strictly.

Required implementation order per module where applicable:
1. Migration updates or new migrations.
2. Models and relationships.
3. Form Request classes.
4. Controller actions and routes.
5. Blade views.
6. Page-level JavaScript only if needed.
7. Seeders or factories if useful.
8. Progress tracker update. [file:1][file:8]

Implementation rules:
- Keep controllers thin.
- Use Eloquent relationships consistently.
- Use route model binding where appropriate.
- Add indexes intentionally for branch_id, status, and searchable identifiers.
- Paginate all list pages.
- Avoid business logic inside Blade templates.
- Use Bootstrap 5 and existing admin UI patterns consistently. [file:7][file:8][file:3]

## UI Requirements
Use the established UI context for all three modules.

Required UI patterns:
- Shared admin layout with fixed sidebar and top navbar.
- Clean page headers with primary actions.
- Search and filter toolbar above tables.
- Restrained cards, tables, badges, alerts, and spacing.
- Labels above inputs.
- Inline validation errors.
- Readable forms and tables with strong operational clarity.
- Empty states with icon, one-line explanation, and direct action button. [file:3]

Recommended module styling:
- Customers: table plus structured detail page.
- Vehicles: table plus status badges and filters.
- Branches: simple table and compact form workflow. [file:3]

## Success Criteria
This phase is complete when:
- Branches module has working list, create, and edit flows.
- Customers module has working list, create, edit, and detail flows.
- Vehicles module has working list, create, edit, and detail flows.
- All pages load inside the shared admin layout without visual inconsistency.
- List pages support search, relevant filters, pagination, and empty states.
- Validation is handled with dedicated Form Request classes.
- Non-admin branch visibility is enforced at backend query level for in-scope modules.
- Models, relationships, routes, and views follow Laravel conventions and project naming standards.
- No booking, document, agreement, or assignment logic is prematurely introduced.
- context/progress-tracker.md is updated with actual completed work and unresolved ambiguities. [file:6][file:7][file:8][file:3]

## Deliverables
Implementation should produce:
- New or updated migrations for customers and vehicles, plus any branch refinements.
- Customer, Vehicle, and Branch models with relationships and scopes.
- Form Request classes for create and update flows.
- Admin controllers for branches, customers, and vehicles.
- Protected routes using named Laravel route conventions.
- Blade views for list, create, edit, and detail pages where defined.
- Optional seed data helpers for categories or test records if useful.
- Updated progress tracker entry reflecting Phase 2 work. [file:7][file:8][file:6]

## Notes
- Company name is still unclear and should not block this phase; use the existing product label Car Rental CRM unless the client confirms a formal business name later. [file:6]
- Exact staff count and final permission depth remain open, so keep role enforcement practical and minimal for now while preserving backend branch restrictions. [file:6][file:7]
- Do not start bookings, documents, agreements, assignments, or reporting implementation during this step even if the schema seems obvious. [file:6][file:9]
- Keep this phase focused on reliable master data foundations because later availability checks, verification workflows, and rental operations depend on clean customer and vehicle records. [file:5][file:7]
