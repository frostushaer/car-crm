# UI Context

## Brand

- Name: Car Rental CRM
- Product Type: Internal admin dashboard
- Personality: professional, reliable, efficient, operational
- UI Tone: clean business dashboard with practical workflows
- Primary Goal: help staff manage rentals, customers, vehicles, and booking approvals quickly

## Design Direction

The interface should feel operational and trustworthy rather than flashy. Focus on clarity, form usability, booking visibility, and status-driven workflows for staff and branch managers. [file:1]

## Tech UI Context

- Frontend rendering: Laravel Blade templates
- Styling: Bootstrap 5
- JavaScript: vanilla JavaScript or small page-level scripts
- Icons: Bootstrap Icons or Lucide icons, but use one system consistently
- Layout type: fixed sidebar admin dashboard with top navbar [file:1]

## Theme Tokens

Define project colours in a central stylesheet or CSS variables file. Even with Bootstrap, avoid scattering hardcoded colours across Blade files. This mirrors the token-based consistency used in your existing UI context approach. [file:18]

### Light Theme

| Role             | CSS Variable           | Value   |
| ---------------- | ---------------------- | ------- |
| Page background  | --color-bg             | #f5f7fb |
| Surface          | --color-surface        | #ffffff |
| Elevated surface | --color-elevated       | #f8fafc |
| Subtle surface   | --color-subtle         | #eef2f7 |
| Border           | --color-border         | #d7dde5 |
| Border subtle    | --color-border-subtle  | #e5eaf1 |
| Primary text     | --color-text           | #111827 |
| Secondary text   | --color-text-secondary | #374151 |
| Muted text       | --color-text-muted     | #6b7280 |
| Faint text       | --color-text-faint     | #9ca3af |
| Primary accent   | --color-primary        | #0f6cbd |
| Primary hover    | --color-primary-hover  | #0b5aa0 |
| Success          | --color-success        | #15803d |
| Warning          | --color-warning        | #d97706 |
| Error            | --color-error          | #dc2626 |
| Info             | --color-info           | #2563eb |

## Layout Structure

The recommended layout is:

1. Fixed left sidebar.
2. Fixed or sticky top navbar.
3. Main scrollable content area.
4. Standard content container for forms, tables, and reports.
5. Wider layout allowed for data-heavy booking and vehicle tables. [file:18]

## Sidebar Navigation

Suggested primary sidebar items:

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

## Top Navbar

Recommended top bar contents:

1. Sidebar toggle
2. Project logo / title
3. Current branch selector
4. Search box
5. Notification bell
6. Logged-in user dropdown

For this project, the branch selector is important because the business operates in Sydney and Brisbane and branch-level visibility is expected for operations. [file:2]

## Typography

- Primary UI font: Inter, Geist Sans, or system-friendly modern sans serif
- Keep font hierarchy simple
- Use strong but not oversized page titles
- Prioritize readability in forms and tables
- Use tabular number styling for booking IDs, revenue amounts, and date-heavy tables [file:18]

## Border Radius Scale

| Context                     | Class / Style           |
| --------------------------- | ----------------------- |
| Inputs, badges, small pills | rounded-3 / 6px         |
| Cards, panels, tables       | rounded-4 / 8px to 12px |
| Modals, large panels        | rounded-4 or rounded-5  |

## Shadows and Elevation

| Level    | Use Case                                 |
| -------- | ---------------------------------------- |
| Subtle   | table containers, flat cards             |
| Default  | forms, content cards, summary panels     |
| Elevated | modals, dropdowns, important side panels |

Use shadow sparingly. This is an operations dashboard, so hierarchy should come more from spacing, borders, and surface colour than dramatic visual effects. [file:18]

## Page Layout Pattern

Standard page structure:

1. Page header with title and primary action button
2. Optional KPI or summary row
3. Search and filter toolbar
4. Main table or workflow content
5. Pagination footer
6. Empty state when no data exists [file:18]

### Example Page Types

- Dashboard: KPI cards, pending actions, recent bookings
- Customers: search + filter + table + add customer modal/page
- Vehicles: availability status cards + table
- Bookings: filters by branch, date, status, vehicle category
- Reports: export actions + report summary cards

## KPI Card Pattern

Use KPI cards for:

- Total vehicles
- Active bookings
- Pending verification
- Confirmed rentals
- Revenue summary

Each KPI card should include:

- Label
- Main value
- Optional trend or helper text
- Optional icon

## Data Table Pattern

Use a consistent admin table pattern:

- Search input above table
- Filters for branch, status, date range, and category
- Sticky header when table is long
- Row actions dropdown or action buttons
- Pagination footer
- Empty state when no records exist [file:18]

Recommended modules for tables:

- Customers
- Vehicles
- Bookings
- Documents
- Reports export history

## Status Badge System

Suggested status colours and mappings:

| Status               | Colour Token           |
| -------------------- | ---------------------- |
| Draft                | --color-text-muted     |
| Pending Verification | --color-warning        |
| Verified             | --color-success        |
| Pending Agreement    | --color-info           |
| Confirmed            | --color-primary        |
| Active Rental        | --color-success        |
| Completed            | --color-text-secondary |
| Cancelled            | --color-error          |
| Available            | --color-success        |
| Reserved             | --color-warning        |
| Rented               | --color-primary        |
| Maintenance          | --color-error          |
| Rejected             | --color-error          |

These statuses reflect the booking, verification, and vehicle flow described in the project documents. [file:1]

## Form Patterns

### General Form Rules

- Labels always above inputs
- Required fields clearly marked
- Validation errors shown inline
- Use grouped sections for long forms
- Save button primary, cancel button secondary
- Use textarea for notes and admin comments [file:18]

### Recommended Form Presentation

- Small forms: modal
- Medium forms: centered card or modal
- Large multi-step flows: dedicated page
- Booking create/edit flow: dedicated page or large modal
- Customer registration: multi-section page
- Document review: split layout with file preview and verification form

## Module UI Patterns

### Dashboard

- KPI row at top
- Pending action cards
- Recent bookings table
- Recent document verifications
- Branch snapshot section

### Customers

- Customer list table
- Add/edit form
- Profile view with tabs:
  - Details
  - Documents
  - Bookings
  - Notes

### Documents

- Verification queue list
- Document preview
- Status badge
- Verify / reject action panel

### Vehicles

- Vehicle list
- Branch and category filters
- Vehicle status badge
- Availability info
- Maintenance indicator

### Bookings

- Booking list with date range filters
- Create booking flow
- Agreement status
- Vehicle assignment state
- Booking detail page with timeline

### Reports

- Revenue summary
- Vehicle utilization
- Booking reports
- Export actions [file:1][file:2]

## Spacing Rules

| Use Case       | Recommended Spacing |
| -------------- | ------------------- |
| Page padding   | 24px                |
| Card padding   | 16px or 24px        |
| Section gap    | 24px to 32px        |
| Form field gap | 16px                |
| Button gap     | 8px to 12px         |

## Accessibility

- All buttons and links must be keyboard accessible
- Use visible focus states
- Add labels for all inputs
- Use aria-label for icon-only actions
- Maintain readable contrast on all status badges and alerts [file:18]

## Loading States

- Table skeleton rows for data pages
- Spinner inside submit buttons
- Placeholder cards for KPI loading
- File upload progress feedback for document uploads [file:18]

## Empty States

Each empty state should include:

- Relevant icon
- Clear title
- One-line explanation
- Direct action button

Examples:

- No customers found
- No bookings for selected dates
- No pending documents to verify
- No vehicles available in this branch

## Responsive Behaviour

- Desktop-first admin layout
- Tablet-friendly table wrapping where possible
- On smaller screens:
  - Sidebar becomes offcanvas
  - Filters stack vertically
  - Tables may scroll horizontally
  - KPI cards stack to one or two columns [file:18]

## UI Invariants

1. All pages must follow a shared admin layout.
2. Branch context must be visible in filters or top navigation.
3. Booking and vehicle statuses must always use consistent badge colours.
4. No hardcoded one-off page styling unless documented.
5. Blade templates should stay presentation-focused; interactive behaviour should be minimal and purposeful.
