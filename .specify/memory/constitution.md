# Barber POS Constitution

## Core Principles

### I. Preserve Existing PHP and Data Contracts

Existing PHP backend behavior is authoritative. Changes must preserve the
SQLite queries, transaction handling, form names, DOM element IDs, JavaScript
variables, fetch/AJAX endpoints, and response shapes used by the application.
Backend endpoints `backend/api.php` and `backend/get-product.php` must retain
their current responsibilities and compatible request/response behavior unless
an explicitly approved specification requires a contract change.

### II. Tailwind-Based Responsive Interface

All user-facing pages must use Tailwind CSS for layout, typography, colors,
spacing, components, states, and responsive behavior. Changes must work across
mobile, tablet, and desktop viewports. A modern dark-mode barbershop visual
style is required across `index.php`, `stock.php`, and `Realisation.php`.

### III. Preserve User-Facing and POS Behavior

UI redesigns must not alter established POS workflows, labels, navigation,
cart behavior, checkout behavior, stock display, or sales reporting. Existing
DOM IDs referenced by JavaScript must remain present, unless the JavaScript is
updated in the same change with equivalent behavior and no broken references.

### IV. Accessibility and Usability

Interactive controls must have visible focus states and usable names or labels.
Tables must remain readable on narrow screens, and status colors must not be
the only means of conveying information. Loading, empty, error, confirmation,
and success states must be understandable and operable.

### V. Incremental, Verifiable Changes

Implementation should be surgical and preserve working behavior outside the
requested UI scope. Database and PHP contracts must be verified by targeted
HTTP or CLI tests. Frontend changes must be checked at representative desktop
and mobile widths before completion.

## Technical Constraints

- Runtime stack: PHP with SQLite3.
- Primary frontend technology: HTML and Tailwind CSS.
- Existing pages: `index.php`, `stock.php`, and `Realisation.php`.
- Existing backend endpoints: `backend/api.php` and
  `backend/get-product.php`.
- Existing SQLite database: `backend/db.sqlite`.
- Tailwind should be integrated consistently across all three pages.
- Do not replace the PHP/SQLite architecture or introduce framework,
  package-manager, or build-system requirements merely for styling.
- Preserve existing script endpoints and avoid unrelated schema changes.

## Development Workflow

1. Inspect the relevant page and backend contract before editing.
2. Make the smallest coherent change that satisfies the UI requirement.
3. Preserve the existing PHP data flow and JavaScript/AJAX integrations.
4. Use Tailwind utilities for presentation rather than restoring the prior
   page-specific CSS architecture.
5. Verify database initialization, page HTTP responses, and relevant backend
   endpoints after implementation.
6. Document any intentional contract or behavior change in the feature
   specification and migration notes.

## Governance

This constitution supersedes informal implementation preferences for the
Barber POS project. It may be amended only through an explicit repository
change that updates the principles, adds a migration rationale, and records
the new constitution version and amendment date.

All specifications, implementation plans, code reviews, and generated changes
must verify compliance with the PHP/SQLite contract preservation and the
Tailwind dark responsive UI requirements. A required backend or UI contract
change must be identified as such before implementation rather than occurring
as an undocumented side effect.

**Version**: 1.0.0 | **Ratified**: 2026-12-02 | **Last Amended**: 2026-12-02
