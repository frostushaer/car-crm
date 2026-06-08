# Code Standards

## Purpose

Consistency is critical for AI-assisted development. All code in Car Rental CRM must follow these Laravel project conventions.

## Naming Conventions

| Type          | Convention                       | Example                                     |
| ------------- | -------------------------------- | ------------------------------------------- |
| Controllers   | PascalCase                       | BookingController.php                       |
| Models        | PascalCase singular              | Vehicle.php                                 |
| Form Requests | PascalCase                       | StoreBookingRequest.php                     |
| Services      | PascalCase                       | BookingAvailabilityService.php              |
| Actions       | PascalCase                       | AssignVehicleAction.php                     |
| Blade files   | kebab-case                       | booking-list.blade.php                      |
| Routes        | dot notation names               | bookings.index                              |
| Migrations    | Laravel default timestamp format | 2026_06_03_000000_create_bookings_table.php |

## Controller Rules

- Keep controllers thin.
- Move business logic to Services or Actions.
- Use Form Requests for validation.
- Return redirects with flash messages for admin flows.
- Use route model binding where appropriate.

## Model Rules

- Use Eloquent relationships consistently.
- Add fillable or guarded intentionally.
- Use casts for dates, booleans, and enums where needed.
- Add query scopes for reusable filters like branch, status, active.

## Validation Rules

- Use dedicated Form Request classes.
- Keep validation close to the use case.
- Add custom messages only when helpful.
- Do not validate directly inside Blade templates or inline in large controllers.

## Blade Rules

- Keep Blade focused on presentation.
- Do not place business rules in Blade.
- Extract repeated UI into partials/components.
- Use consistent layout sections for page title, toolbar, alerts, and content.

## Database Rules

- Use migrations for every schema change.
- Never edit old production migrations after deployment.
- Add foreign keys and indexes intentionally.
- Prefer soft deletes for core business tables.
- Use seeders for essential reference data such as roles, branches, statuses.

## Query Rules

- Avoid N+1 by eager loading relations.
- Paginate list pages.
- Use select() when large datasets do not need full columns.
- Use scopes or query filters for branch and status filtering.

## Auth and Permissions

- Use middleware, policies, and permissions consistently.
- Never rely only on hidden UI buttons for security.
- Enforce branch restrictions at backend query level.

## Frontend Rules

- Use Bootstrap utility and component classes consistently.
- Avoid mixing multiple UI systems.
- Keep JavaScript modular and page-specific where possible.
- Use server-rendered flows first; add JS only where it improves usability.

## File Upload Rules

- Validate mime type and size.
- Store files with Laravel Storage.
- Store only metadata in database.
- Never trust original filenames blindly.

## Error Handling

- Use try/catch only where meaningful recovery or logging is needed.
- Log unexpected failures.
- Show clean admin-friendly error messages.
- Do not expose exception details to end users.

## Comments

Use comments only for:

- Non-obvious domain logic
- Workarounds
- Important booking or availability rules

## Git Commit Style

- feat(bookings): add booking create flow
- fix(vehicles): prevent overlapping assignment
- refactor(customers): extract document upload service
- docs(context): update installation and architecture
