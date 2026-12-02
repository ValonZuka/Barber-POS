# Frontend-Backend Contract

## Barcode Lookup

**Endpoint:** `POST backend/get-product.php`

**Request:**

```json
{
  "barcode": "1234567890123"
}
```

**Success:** Existing product object.

**Error:** Existing JSON object containing `error`.

## Checkout

**Endpoint:** `POST backend/api.php`

**Request:** Existing cart array.

```json
[
  {
    "product_id": 1,
    "name": "Hair Gel",
    "quantity": 1,
    "price": 5
  }
]
```

**Success:** Existing JSON object containing `total`.

**Error:** Existing JSON object containing `error`.

## Preserved DOM IDs

- `barcodeInput`
- `cart`
- `totalAmount`
- `checkoutBtn`
- `checkoutModal`
- `checkoutDetails`
- `confirmCheckout`
- `emptyCartModal`
- `closeEmptyCart`
