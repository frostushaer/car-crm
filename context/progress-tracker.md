# Progress Tracker

## Current Phase

Phase 2 - Core Master Data

## Current Goal

Begin building the Customer, Branch, and Vehicle foundations now that the base layout and authentication are complete.

## Project Status

Phase 1 (Foundation/Auth) is complete. The application now has a secure admin dashboard shell using the Sneat UI template, an integrated Laravel Breeze authentication flow, and initial SQLite database schema for users and branches.

## Completed

- Reviewed source quotation and client questionnaire documents.
- Drafted initial context files.
- Set up fresh Laravel project in the workspace root.
- Integrated Sneat template for the admin dashboard frontend.
- Updated architecture context and configuration to use SQLite.
- Installed Laravel Breeze and successfully integrated its backend with the Sneat frontend template to avoid mixing Bootstrap and Tailwind.
- Created `branches` database table and seeded Sydney/Brisbane data.
- Added `branch_id` and `role` to the `users` table and created an initial Admin user.
- Configured dynamic sidebar navigation based on the feature spec.
- Set up routing and placeholder views for upcoming modules (Customers, Vehicles, Bookings, etc.).

## In Progress

- Phase 2 (Core Master Data): Implemented Customer CRUD UI. Built Vehicle database and model foundation. Vehicle UI is next.

## Open Questions

1. Company name is still not clearly provided.
2. Exact number of staff users is not provided.
3. Should Staff and Location Manager have different permissions?
4. Should branch users only see their own branch data?
5. Is vehicle assignment manual, automatic, or hybrid?
6. Is SMS required in Phase 1 or later?
7. Is online payment handling needed in a future phase?
8. Is fleet maintenance tracking required in Phase 1?
9. What exact agreement statuses are required?
10. What exact document verification statuses are required?
11. Should booking cancellation keep full audit history?
12. Is there a future public customer booking portal?
13. Which auth starter will be used: Laravel Breeze, custom auth, or another package? [file:2]

## Architecture Decisions

- Framework: Laravel
- Backend language: PHP
- Database: SQLite is the primary database.
- Auth: Custom or Laravel native auth using the Sneat template.
- Frontend: Blade + Bootstrap 5 + Vanilla JavaScript (via Sneat template).
- File storage: Laravel local/cloud storage.
- Notifications: Email first.
- Product type: Internal multi-branch admin dashboard.
- Branches currently known: Sydney and Brisbane.

## Phase Roadmap

### Phase 0 - Planning and Setup

Goal: create context files and prepare Laravel foundation.

Steps:

1. Finalize all context documents
2. Create Laravel project
3. Configure SQLite connection
4. Set up authentication
5. Set up base admin layout
6. Create shared styles and dashboard shell

### Phase 1 - Foundation Layout and Auth

Goal: create the initial admin shell and login flow.

Steps:

1. Create or install Laravel auth scaffolding
2. Build admin master layout
3. Build sidebar navigation
4. Build top navbar
5. Build dashboard page
6. Add placeholder module pages
7. Seed branches and one admin user
8. Verify protected routes and logout flow

### Phase 2 - Core Master Data

Goal: implement customer, branch, and vehicle foundations.

Steps:

1. Create branches table and seed data
2. Create users and role handling
3. Create customers module
4. Create vehicles module
5. Add branch-aware filtering
6. Add list pages and create/edit forms

### Phase 3 - Booking Workflow

Goal: implement booking operations.

Steps:

1. Create bookings table and relationships
2. Add booking create/edit flow
3. Add date-based vehicle availability logic
4. Prevent overlapping assignments
5. Add booking status workflow
6. Add booking detail page

### Phase 4 - Documents and Verification

Goal: handle customer document uploads and manual verification.

Steps:

1. Create customer_documents table
2. Add upload workflow
3. Add verification queue UI
4. Add verify/reject actions
5. Link verification state to booking flow

### Phase 5 - Agreements and Assignment

Goal: complete booking approval lifecycle.

Steps:

1. Create agreements table
2. Add agreement review and approval flow
3. Create vehicle_assignments table
4. Add assignment workflow
5. Ensure only available vehicles can be assigned

### Phase 6 - Reporting and Notifications

Goal: provide operational visibility and alerts.

Steps:

1. Build revenue reports
2. Build booking reports
3. Build vehicle utilization reports
4. Add export actions
5. Add booking confirmation emails
6. Add admin alert notifications

### Phase 7 - Hardening and Deployment

Goal: stabilize the system and prepare release.

Steps:

1. Add audit logs
2. Refine RBAC permissions
3. Improve validation coverage
4. Add QA pass
5. Prepare AWS or DigitalOcean deployment
6. Finalize storage configuration

## Immediate Next Step

Review requirements and create the feature spec for Phase 2 - Core Master Data.

## Session Notes

### Session 1 - Context Setup

- Laravel confirmed from source quotation as backend framework.
- SQLite selected as the baseline development database for this repository.
- Bootstrap confirmed from source quotation as frontend styling direction.
- Multi-branch context identified from questionnaire: Sydney and Brisbane.
- Planned first feature spec: `context/feature-specs/01-foundation-layout.md` (add file to repo when available).

## Notes

- The business operates across Sydney and Brisbane with vehicle counts noted in the questionnaire.
- The required reports include revenue, vehicle utilization, and booking-related reporting.
- The quotation confirms modules for customer registration, document verification, vehicle availability, agreement submission, car assignment, data management, and notifications.

## Rules Reminder

- Update this file after every meaningful implementation step.
- Record actual progress only, not intended progress.
- Add blockers and ambiguities before making assumptions.
- Keep module development aligned with context documents.
