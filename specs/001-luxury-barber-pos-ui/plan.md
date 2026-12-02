# Implementation Plan: Luxury Dark-Mode Barber POS UI

**Branch**: `001-luxury-barber-pos-ui` | **Date**: 2026-12-02 | **Spec**: [spec.md](./spec.md)

## Summary

Redesign `index.php`, `stock.php`, and `Realisation.php` as a consistent luxury
dark-mode barbershop interface using Tailwind CSS, while retaining the existing
PHP entry pages, SQLite data access, JavaScript cart behavior, and
`backend/api.php`/`backend/get-product.php` endpoints.

## Technical Context

**Language/Version**: PHP 8.2, HTML5, JavaScript ES6

**Primary Dependencies**: Tailwind CSS CDN, SQLite3, PHP built-in web server

**Storage**: Existing `backend/db.sqlite`

**Testing**: PHP CLI syntax checks, PHP HTTP smoke tests, SQLite endpoint
checks, manual viewport checks at 375px, 768px, and 1440px

**Target Platform**: Desktop and mobile browsers on a local PHP server

**Project Type**: Single-project PHP web application

**Performance Goals**: Existing small local dataset; page loads and cart
updates remain immediate under normal local use

**Constraints**:

- Preserve backend behavior and database queries.
- Preserve existing DOM IDs and fetch endpoint paths.
- No framework migration or database schema change.
- Use static Tailwind integration with no npm build requirement.
- Low-stock threshold: stock less than or equal to 10 units.

## Constitution Check

### Gate 1: PHP and SQLite contract preservation

Pass. The plan does not modify backend PHP endpoints or change database
queries. It confines presentation and small JavaScript rendering updates to the
three frontend pages.

### Gate 2: Tailwind responsive interface

Pass. All three pages will include Tailwind CSS consistently and use responsive
utility classes. No CSS framework or package build is introduced.

### Gate 3: Existing behavior preservation

Pass. Existing IDs, payload shapes, endpoint URLs, cart state, modal behavior,
stock calculations, and sales grouping remain in scope.

### Gate 4: Verifiable incremental work

Pass. Implementation will be split into independently verifiable page updates,
followed by endpoint and viewport checks.

## Project Structure

### Documentation

```text
specs/001-luxury-barber-pos-ui/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
└── contracts/
    └── frontend-backend.md
```

### Source Changes

```text
index.php
stock.php
Realisation.php
backend/
├── api.php
├── get-product.php
├── init.php
└── db.sqlite
```

`backend/api.php` and `backend/get-product.php` remain unchanged. `index.php`
is the only frontend file expected to require JavaScript structural updates;
PHP queries in `stock.php` and `Realisation.php` remain unchanged.

## Phase 0: Implementation Approach

1. Add a Tailwind CDN include and a shared visual convention to each page:
   deep charcoal surfaces, amber-gold accents, zinc borders, and accessible
   focus rings.
2. Replace the legacy inline CSS in `stock.php` and `Realisation.php` with
   responsive Tailwind markup while retaining PHP query loops and aggregates.
3. Restructure `index.php` as a responsive split layout:
   - left: searchable/filterable product and service cards;
   - right: sticky receipt panel with cart totals and checkout action.
4. Retain existing `barcodeInput`, cart, total, checkout modal, and
   empty-cart modal element IDs.
5. Keep existing fetch requests:
   - barcode lookup posts to `backend/get-product.php`;
   - checkout posts to `backend/api.php`.
6. Extend the existing cart renderer with +/- controls and remove behavior,
   preserving the existing `cart` item shape.
7. Preserve existing navigation through direct PHP page links.

## Phase 1: Page Design

### POS Page

- Unified top navigation identifies POS as active.
- Desktop layout uses a two-column grid with a left catalog and right sticky
  receipt.
- Mobile layout stacks catalog above the receipt.
- Search input works against loaded product/service card names.
- Barcode input remains usable through the existing Enter-key listener.
- Service cards and product cards retain the existing `addToCart` behavior.
- Cart line controls use accessible labeled +/- buttons.
- Checkout and empty-cart modals retain existing element IDs and close behavior.

### Inventory Page

- Unified top navigation identifies stock as active.
- KPI summary can show total active stock and low-stock product count.
- Inventory table remains sourced by the existing `stock.php` query.
- Stock values above 10 use a neutral or amber state.
- Stock values less than or equal to 10 use a red low-stock badge.
- Responsive table uses horizontal scrolling within a bounded container rather
  than forcing page-level horizontal overflow.

### Sales Page

- Unified top navigation identifies sales as active.
- KPI cards summarize total revenue, total quantity, and sales days from the
  existing PHP result.
- Existing date-grouped product transactions remain in the report table.
- Daily totals remain calculated in PHP and are not recalculated through new
  SQL queries.
- Empty sales data shows a clear empty state.

## Contracts

- Existing DOM IDs are preserved.
- Existing fetch methods and paths are preserved.
- Existing POST JSON payloads are preserved.
- Existing PHP and SQLite result shapes are preserved.
- Low-stock badges are presentation-only derived values.

## Verification Plan

1. Run PHP syntax checks for all three pages and backend endpoints.
2. Initialize the database and serve the project with the SQLite-enabled PHP
   runtime.
3. Request `index.php`, `stock.php`, `Realisation.php`,
   `backend/test-db.php`, `backend/get-product.php`, and `backend/api.php`.
4. Confirm barcode lookup recognizes `1234567890123`.
5. Confirm checkout preserves stock quantities and writes sale rows.
6. Check pages at 375px, 768px, and 1440px for overflow and control usability.
7. Compare stock and sales values before and after presentation changes.

## Risk and Mitigation

- **Risk:** Tailwind CDN unavailable offline.
  **Mitigation:** The PHP application remains functional, but styling may
  require a local Tailwind build or asset for fully offline environments.
- **Risk:** Reworking cart markup can break JavaScript references.
  **Mitigation:** Preserve every existing required ID and use named quantity
  controls that call existing cart helpers.
- **Risk:** Backend state can change during checkout testing.
  **Mitigation:** Record stock and sale totals before testing and restore or
  isolate test data if needed.
- **Risk:** Mobile table overflow.
  **Mitigation:** Contain tables in responsive overflow regions.

## Complexity Tracking

No constitution violations are expected. The implementation uses one static PHP
application and presentation-only changes without added services or frameworks.
