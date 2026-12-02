# Data Model: Luxury Dark-Mode Barber POS UI

No database schema changes are planned.

## Product

- `id`
- `name`
- `price`
- `stock`
- `barcode`

## Service

- `id`
- `name`
- `price`

## Sale

- `id`
- `date`
- `product_id`
- `service_id`
- `quantity`
- `total`

## Cart Item (JavaScript)

- `product_id`: product ID or service name
- `name`
- `quantity`
- `price`

## Presentation Derivatives

- Low-stock state: `stock <= 10`
- Line total: `price * quantity`
- Cart total: sum of all cart line totals
- Daily sales total: sum of existing grouped sale totals
