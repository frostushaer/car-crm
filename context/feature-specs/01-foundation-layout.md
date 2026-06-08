# Foundation Layout - Feature Spec

## Goal

Build the initial Laravel admin shell for Car Rental CRM so authenticated staff can log in and access a consistent internal dashboard layout with sidebar navigation, top navbar, branch context, and a dashboard placeholder for future modules.

## User Flow

1. User visits the login page.
2. User enters credentials and signs in.
3. System validates credentials and redirects authenticated users to the dashboard.
4. User sees the admin layout with sidebar, top navbar, and dashboard summary area.
5. User can navigate to placeholder module pages from the sidebar.
6. User can view current branch context from the navbar.
7. User can sign out from the user dropdown.

## Scope

This feature spec covers only the app foundation and layout shell.

Included:

- Authentication setup for admin/staff users
- Protected admin routes
- Base admin Blade layout
- Sidebar navigation
- Top navbar
- Dashboard placeholder page
- Branch selector UI placeholder
- Placeholder routes/pages for major modules

Not included:

- Real CRUD for customers
- Real CRUD for vehicles
- Real booking logic
- Document upload logic
- Reports implementation
- Role/permission fine-grained enforcement beyond basic auth guard

## Data / Setup Needs

### Required Initial Setup

- Laravel project installed and running
- MySQL connected
- Auth scaffolding chosen and installed
- Base admin user seed or manual test user available

### Suggested Initial Tables

At this stage, only the minimum needed to support login and branch-aware layout should exist.

#### users

Fields:

- id
- name
- email
- password
- role
- branch_id nullable
- created_at
- updated_at

#### branches

Fields:

- id
- name
- city
- state
- is_active
- created_at
- updated_at

### Seed Data

Create initial branch records:

- Sydney
- Brisbane

Create one test admin user.

## Routes / Pages

### Public Routes

- GET `/login`
- POST `/login`
- POST `/logout`

### Protected Routes

- GET `/dashboard`
- GET `/customers`
- GET `/documents`
- GET `/vehicles`
- GET `/bookings`
- GET `/agreements`
- GET `/assignments`
- GET `/reports`
- GET `/notifications`
- GET `/settings`

For now, all non-dashboard pages can be placeholder pages using the shared admin layout.

## Blade Layout Structure

### Base Layout Files

Recommended files:

- `resources/views/layouts/app.blade.php` for auth/public layout
- `resources/views/layouts/admin.blade.php` for protected dashboard layout
- `resources/views/components/sidebar.blade.php`
- `resources/views/components/top-navbar.blade.php`

### Admin Layout Requirements

The protected layout must include:

1. Fixed left sidebar
2. Top navbar
3. Main content area with page header region
4. Flash message area
5. Consistent spacing container for module pages

### Layout Rules

- Sidebar should remain visible on desktop
- Sidebar can collapse or become offcanvas on smaller screens
- Navbar should include current branch context
- Main content should be clean and uncluttered
- Use Bootstrap utilities consistently
- Avoid one-off page styling

## Sidebar Requirements

### Sidebar Items

Use these primary items:

1. Dashboard
2. Customers
3. Documents
4. Vehicles
5. Bookings
6. Agreements
7. Assignments
8. Reports
9. Notifications
10. Settings

### Sidebar Sections

- Core: Dashboard, Customers, Vehicles, Bookings
- Verification: Documents, Agreements
- Operations: Assignments, Notifications
- Analytics: Reports
- System: Settings

### Sidebar Behaviour

- Active item must be visually highlighted
- Brand/product name should appear at top
- Links should use named Laravel routes
- Placeholder pages should still render through the same admin layout

## Top Navbar Requirements

Navbar should include:

1. Sidebar toggle for smaller screens
2. Product title or logo
3. Branch selector placeholder dropdown
4. Search placeholder input optional
5. Notification bell placeholder
6. User dropdown with:
   - Profile placeholder or account label
   - Logout action

### Branch Context

Even if branch filtering is not fully functional yet, the navbar should visually establish that the app is multi-branch because the business operates in Sydney and Brisbane.

## Dashboard Page Requirements

### Purpose

The dashboard page is a placeholder operational summary page that proves the admin layout is functioning correctly.

### Required Sections

1. Page header with title and short description
2. KPI card row
3. Quick actions section
4. Recent activity placeholder
5. Pending items placeholder

### Suggested KPI Cards

- Total Vehicles
- Active Bookings
- Pending Verification
- Confirmed Rentals

Static placeholder values are acceptable for this phase.

### Quick Actions

Buttons or links for:

- Add Customer
- Create Booking
- Add Vehicle
- Review Documents

These can point to placeholder routes/pages for now.

## Authentication Requirements

### Recommended Approach

Use Laravel Breeze or Laravel’s standard auth scaffolding for simplicity and speed.

### Minimum Requirements

- User can log in
- Unauthenticated users are redirected to login
- Authenticated users can access dashboard
- Logout works correctly
- Passwords must be hashed using Laravel defaults

## UI Requirements

- Use Bootstrap 5 consistently
- Follow token-based or centralized colour usage where possible
- Keep dashboard clean, operational, and admin-focused
- Use cards, tables, and alerts in a restrained way
- Do not mix multiple UI systems
- Keep typography simple and readable

## Validation Rules

### Login

- Email is required
- Email must be valid
- Password is required

### Branch Seed Data

- Branch names should be unique
- Branch `is_active` should default to true

### User Seed / Admin User

- Email should be unique
- Role should default to `admin` or be explicitly assigned

## Success Criteria

- User can log in successfully
- Protected routes are inaccessible when logged out
- Dashboard renders inside shared admin layout
- Sidebar appears on all protected pages
- Top navbar appears on all protected pages
- Dashboard displays KPI cards and quick actions
- Placeholder module pages render without layout breakage
- Branch selector placeholder appears in navbar
- Logout works successfully
- No inline business logic is placed in Blade templates

## Deliverables

Implementation should produce:

- Auth pages
- Protected admin layout
- Sidebar component/partial
- Top navbar component/partial
- Dashboard page
- Placeholder pages for core modules
- Seeded branches and one test admin user
- Updated progress tracker entry

## Notes

- Keep this phase focused on foundation only.
- Do not start customer, vehicle, booking, or document CRUD in this step.
- If role/branch permission details are unclear, keep enforcement minimal and note the ambiguity in `context/progress-tracker.md`.
