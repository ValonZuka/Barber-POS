# Feature Specification: Luxury Dark-Mode Barber POS UI

**Feature Branch**: `001-luxury-barber-pos-ui`

**Created**: 2026-12-02

**Status**: Draft

**Input**: Redesign the frontend of `index.php`, `stock.php`, and `Realisation.php`
with Tailwind CSS. Preserve the existing PHP, SQLite, DOM, JavaScript, and
fetch/AJAX contracts.

## User Scenarios & Testing

### User Story 1 - Operate the POS Terminal (Priority: P1)

As a barber or cashier, I want a split-screen POS terminal so I can search or
browse products and services, add items to a receipt, adjust quantities, and
complete checkout without losing the existing application workflow.

**Why this priority**: The POS terminal is the primary operational workflow
and the highest-risk page to redesign.

**Independent Test**: Open `index.php`, search for an existing product or
service, add and adjust cart items, complete checkout, and confirm the existing
checkout AJAX endpoints receive and process the data.

**Acceptance Scenarios**:

1. **Given** the POS page is open, **When** the cashier searches or filters,
   **Then** matching products and services remain visible in a searchable
   grid.
2. **Given** an item is in the cart, **When** the cashier uses quantity
   controls, **Then** the quantity and total update while existing cart IDs
   and checkout behavior remain functional.
3. **Given** a cart contains items, **When** checkout is confirmed, **Then**
   the existing checkout request is sent to `backend/api.php` and successful
   and error states remain displayed.

---

### User Story 2 - Review Inventory (Priority: P2)

As a manager, I want a clean inventory dashboard so I can identify available
and low-stock products quickly.

**Why this priority**: Inventory visibility supports stock control and daily
operations.

**Independent Test**: Open `stock.php` and confirm that product names, active
stock, and total sold values match the existing SQLite query results.

**Acceptance Scenarios**:

1. **Given** inventory data is loaded, **When** the stock page is rendered,
   **Then** the existing product, available inventory, and total sold values
   are displayed.
2. **Given** a product has low stock, **When** it appears in the inventory
   table, **Then** it has a clearly visible red low-stock badge.
3. **Given** the viewport is narrow, **When** the inventory table is displayed,
   **Then** the content remains readable and operable.

---

### User Story 3 - Review Sales Reports (Priority: P2)

As a manager, I want KPI cards and grouped transaction history so I can review
revenue and product sales.

**Why this priority**: Sales reporting provides essential daily business
visibility.

**Independent Test**: Open `Realisation.php` and compare its KPI and grouped
sales values with the existing SQLite sales query.

**Acceptance Scenarios**:

1. **Given** sales data is loaded, **When** the report page is rendered,
   **Then** revenue summary cards and daily transaction history are shown.
2. **Given** product sales exist, **When** they are grouped by date,
   **Then** quantities, line totals, and daily totals match the existing PHP
   calculation.
3. **Given** no sales exist, **When** the report page is rendered, **Then** an
   appropriate empty state is shown.

---

### User Story 4 - Navigate Between POS Pages (Priority: P3)

As a staff member, I want one unified navigation bar so I can move quickly
between POS, inventory, and sales report pages.

**Why this priority**: Consistent navigation reduces friction across the POS
workflow.

**Independent Test**: From each of the three pages, select each navigation
destination and verify the existing page links load correctly.

**Acceptance Scenarios**:

1. **Given** any of the three pages is open, **When** the navigation bar is
   shown, **Then** links to POS, stock, and sales are available.
2. **Given** the current page is one of the three destinations, **When** it is
   rendered, **Then** that destination is visually identified as active.

---

### Edge Cases

- Empty cart must keep the existing empty-cart modal behavior and prevent
  checkout.
- An unknown barcode must preserve the existing product-not-found error
  behavior.
- Insufficient product stock must preserve the existing backend error response
  and not clear the local cart.
- An empty inventory or sales dataset must render a clear, useful empty state.
- Long product names, service names, or high quantities must not break mobile
  layouts.
- Existing checkout and barcode fetch requests must remain available even if
  presentation markup changes.

## Requirements

### Functional Requirements

- **FR-001**: The system MUST preserve all existing PHP backend logic and
  SQLite queries used by the redesigned pages.
- **FR-002**: The system MUST preserve compatible request and response behavior
  for `backend/api.php` and `backend/get-product.php`.
- **FR-003**: The system MUST preserve existing JavaScript fetch/AJAX behavior,
  existing cart data shape, and existing checkout flow.
- **FR-004**: The system MUST preserve existing DOM element IDs used by
  JavaScript, including but not limited to `barcodeInput`, `cart`,
  `totalAmount`, `checkoutBtn`, `checkoutModal`, `checkoutDetails`,
  `confirmCheckout`, `emptyCartModal`, and `closeEmptyCart`.
- **FR-005**: `index.php` MUST use Tailwind CSS and present a split-screen POS
  layout with a searchable or filterable product/service grid on the left and a
  sticky receipt/cart panel on the right.
- **FR-006**: The POS cart MUST provide quantity increase and decrease controls
  and remove or decrement behavior that keeps totals and item quantities
  synchronized.
- **FR-007**: `stock.php` MUST present inventory using a clean Tailwind
  dashboard with product name, active stock, and sold quantity.
- **FR-008**: `stock.php` MUST display a red badge for products identified as
  low stock using an implementation threshold documented in the plan.
- **FR-009**: `Realisation.php` MUST display top KPI revenue cards, including
  at least total revenue and transaction totals available from existing data.
- **FR-010**: `Realisation.php` MUST display a clean transaction or sales
  history table grouped by date or transaction line without changing the
  existing database queries.
- **FR-011**: All three pages MUST include a unified responsive top navigation
  bar linking `index.php`, `stock.php`, and `Realisation.php`.
- **FR-012**: All three pages MUST use a deep charcoal dark theme based on
  `bg-zinc-950`, elevated `bg-zinc-900` cards with `border-zinc-800`, and
  barber gold accents based on `amber-500`.
- **FR-013**: The UI MUST remain usable across mobile, tablet, and desktop
  widths, preserving readable tables and operable controls.
- **FR-014**: Interactive controls MUST include visible focus states and usable
  names or labels.
- **FR-015**: Loading, empty, confirmation, error, and success states MUST
  remain understandable and accessible.

### Key Entities

- **Product**: Existing SQLite product record with ID, name, price, stock, and
  barcode.
- **Service**: Existing SQLite service record with ID, name, and price.
- **Sale**: Existing SQLite sale record with date, product or service, quantity,
  and total.
- **Cart Item**: Existing in-memory JavaScript item containing product/service
  ID, name, quantity, and price.
- **Daily Sales Group**: Existing PHP grouping of sales by date and product.

## Success Criteria

### Measurable Outcomes

- **SC-001**: Staff can complete the existing add-to-cart and checkout flow on
  `index.php` without a JavaScript or PHP contract error.
- **SC-002**: Barcode lookup and checkout requests continue to reach
  `backend/get-product.php` and `backend/api.php` with their existing payload
  shapes.
- **SC-003**: Inventory values on `stock.php` match the existing SQLite query
  results, including sold quantities.
- **SC-004**: Daily sales values and totals on `Realisation.php` match the
  existing SQLite query and PHP aggregation.
- **SC-005**: All three pages render without horizontal page overflow at
  375px, 768px, and 1440px viewport widths.
- **SC-006**: All primary controls remain keyboard reachable and show a visible
  focus state.

## Assumptions

- Tailwind CSS is supplied through a CDN or a consistent static include on the
  three pages; no package-manager or build-system requirement is introduced.
- The existing sample data and SQLite schema remain unchanged.
- “Low stock” thresholds will be chosen conservatively in implementation, with
  10 units or fewer treated as low stock unless existing inventory rules
  already define another threshold.
- The redesign is presentation-first and does not authorize backend endpoint,
  database schema, or core POS behavior changes.
