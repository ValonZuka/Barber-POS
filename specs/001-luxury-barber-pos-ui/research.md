# Research: Luxury Dark-Mode Barber POS UI

## Tailwind Integration

**Decision:** Add Tailwind CSS through the CDN script on each page.

**Rationale:** The repository has no frontend package setup or build process.
A CDN include provides consistent utility styling without changing the PHP
runtime or introducing npm.

**Tradeoff:** CDN availability is required for styling; PHP behavior remains
available without the CDN but falls back to unstyled HTML.

## Stock Threshold

**Decision:** Mark stock at 10 units or fewer as low stock.

**Rationale:** The specification provides this conservative default and the
current schema has no low-stock threshold field.

## POS Product Display

**Decision:** Keep service cards in JavaScript and add product cards through
barcode lookup rather than adding new database queries to `index.php`.

**Rationale:** This preserves the existing product lookup contract and avoids
changes to backend endpoints.

**Note:** A product grid can later be populated by an existing or new read
endpoint, but this feature will not change backend contracts.
