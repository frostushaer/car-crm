# AI Workflow Rules

## Core Principle

Build Car Rental CRM incrementally using context-driven development. Context files define project scope, architecture, UI conventions, code rules, and progress state. Do not invent undefined behaviour.

## Development Approach

- Work on one module at a time.
- Prefer small verifiable changes.
- Keep database, backend logic, and UI changes manageable per step.
- Keep context files aligned with actual implementation.

## Recommended Module Order

For each module, follow this sequence:

1. Migration
2. Model
3. Relationship definitions
4. Form Request validation
5. Controller actions
6. Service or Action class for business logic
7. Routes
8. Blade views
9. Progress tracker update

## Scoping Rules

Split work if a step combines:

- Multiple unrelated modules
- Large schema plus many admin pages
- Booking logic and reports together
- Undefined business behaviour

If a step cannot be verified quickly, split it.

## Documentation Rules

Update context files when:

- Scope changes
- Architecture changes
- UI conventions change
- Progress changes

`progress-tracker.md` must reflect actual progress only.

## Missing Requirement Rules

- Do not invent business rules.
- Add unclear items to open questions.
- Resolve ambiguity in context before implementing dependent logic.

## Before Moving Forward

Verify:

1. Current module works within scope.
2. No architecture rule was broken.
3. Progress tracker is updated.
4. Routes, migrations, and views remain consistent.

## Session Discipline

At the start of each session:

1. Read `context/progress-tracker.md`
2. Read relevant context files for the module
3. Confirm dependencies are complete

At the end of each session:

1. Update tracker
2. Log blockers
3. Confirm app still runs correctly
