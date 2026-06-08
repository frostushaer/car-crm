# Car Rental CRM AI Agent Context

> CRITICAL: Read this file first before any implementation work.

This project is a **Laravel-based Car Rental CRM**, not a Next.js app.  
Do not assume React, Prisma, Zustand, shadcn/ui, or App Router patterns.  
Use the project context files as the source of truth before writing or changing code. [file:1]

## Read These Files First

Read the following files in order before implementing anything:

1. `context/project-overview.md` — product definition, goals, modules, scope
2. `context/architecture-context.md` — stack, data model boundaries, architecture decisions
3. `context/ui-context.md` — dashboard UI structure, layout patterns, tokens
4. `context/code-standards.md` — implementation rules and file organisation
5. `context/ai-workflow-rules.md` — workflow, scoping rules, delivery approach
6. `context/progress-tracker.md` — current phase, completed work, open questions

After that, read the active feature spec from `context/feature-specs/` that matches the current goal in `context/progress-tracker.md`.

## Core Stack

This project uses:

- Laravel
- PHP
- MySQL
- Blade templates
- Bootstrap 5
- Vanilla JavaScript or small page-level scripts
- Cloud file storage when needed
- Email notifications first, SMS later if confirmed [file:1][file:2]

## Key Rules Always Apply

- Do not invent product behaviour that is not defined in context files.
- Work on one module or sub-feature at a time.
- Prefer small, testable changes over broad speculative changes.
- Update `context/progress-tracker.md` after every meaningful step.
- If a requirement is unclear, record it in `context/progress-tracker.md` before making assumptions.
- Keep Blade templates focused on presentation, not business logic.
- Reuse shared layouts, partials, and components instead of repeating markup.
- Keep UI consistent with `context/ui-context.md`.

## Implementation Sequence

For each module, follow this order where applicable:

1. Database schema and migrations
2. Eloquent model and relationships
3. Validation rules or Form Request classes
4. Controller methods and route definitions
5. Blade views
6. Page-level JavaScript only if required
7. Seeders/factories if needed
8. Update `context/progress-tracker.md`

This order may be smaller for layout-only tasks such as dashboard shell or auth screens.

## Before You Code

Before implementing any feature:

1. Verify the current goal in `context/progress-tracker.md`
2. Check that a matching feature spec exists in `context/feature-specs/`
3. Confirm the work does not violate `context/architecture-context.md`
4. Confirm the UI follows `context/ui-context.md`
5. Start with the smallest complete step

## After You Code

After completing a meaningful step:

1. Update `context/progress-tracker.md`
2. Record any decisions, deviations, or blockers
3. Verify routes load correctly
4. Verify validation and auth behaviour work as expected
5. Confirm layout consistency across relevant pages

## Auth and Access Notes

The system is an internal admin dashboard for a car rental business.  
Known roles currently include:

- Admin
- Location Manager [file:2]

Do not design advanced RBAC beyond documented requirements unless explicitly requested.

## Branch Context

The business currently operates across:

- Sydney
- Brisbane [file:2]

Multi-branch awareness is required in the UI and data model, but the system is still a single-business internal platform, not a multi-tenant SaaS app. [file:2]

## Foundation Rules

- Use Laravel conventions whenever possible.
- Prefer Blade layouts, includes, components, controllers, requests, models, and migrations over custom architectural experiments.
- Keep CSS organization clean; do not scatter one-off styles across many files.
- Use Bootstrap consistently; do not mix in additional UI systems unless explicitly approved.
- Use named routes for internal navigation.
- Keep controllers thin when logic grows.
- Move reusable logic into services only when complexity justifies it.

## Current Module Pattern

When creating a new feature spec in `context/feature-specs/`, use this structure:

- Goal
- User Flow
- Scope
- Data / Setup Needs
- Routes / Pages
- UI Components or Layout Requirements
- Validation Rules
- Success Criteria
- Notes

## Current Priorities

At the current stage, the project is focused on:

1. Context setup
2. Foundation layout
3. Authentication
4. Branch and role groundwork
5. Core modules after the foundation is stable

## Important Reminders

- Do not begin unrelated modules in the same step.
- Do not implement future features early just because they seem obvious.
- Do not skip updating documentation after progress is made.
- Do not replace documented Laravel/Bootstrap architecture with React-style patterns.

## Definition of Done

A step is complete only when:

- The implementation matches the active feature spec
- The affected routes/pages load correctly
- Validation and auth work for the scope of the step
- Shared layout consistency is preserved
- `context/progress-tracker.md` is updated with actual progress
