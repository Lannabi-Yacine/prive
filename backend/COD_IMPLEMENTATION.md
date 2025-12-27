# Cash on Delivery (COD) Implementation Guide

## Overview

This document describes the complete Cash on Delivery (COD) payment implementation for the PRIVÉ by FENNACS e-commerce platform. COD is the **ONLY** payment method supported by the application.

---

## Database Schema

The existing orders table already supports all required COD functionality:

### Orders Table Fields

| Field | Type | Description |
|-------|------|-------------|
| `payment_method` | string | Always set to 'COD' |
| `payment_status` | enum | PENDING, PAID, FAILED, REFUNDED |
| `status` | enum | PENDING, CONFIRMED, PROCESSING, SHIPPED, DELIVERED, CANCELLED, REFUNDED |
| `payment_transaction_id` | string | Set to 'COD-{order_number}' when delivered |
| `shipped_at` | timestamp | When order was shipped |
| `delivered_at` | timestamp | When order was delivered |

---

## Order Lifecycle

### 1. Order Creation (Customer)
**Status:** `PENDING`
**Payment Status:** `PENDING`
**Payment Method:** `COD`

When a customer places an order:
- Cart is validated for stock availability
- Order is created with `payment_method = 'COD'`
- Order status is set to `PENDING`
- Payment status is set to `PENDING`
- Stock is decremented
- Cart is cleared

### 2. Order Confirmation (Admin)
**Status:** `CONFIRMED`
**Payment Status:** `PENDING`

Admin confirms the order is valid and ready to be processed.

### 3. Order Processing (Admin)
**Status:** `PROCESSING`
**Payment Status:** `PENDING`

Order is being prepared for shipment.

### 4. Order Shipped (Admin)
**Status:** `SHIPPED`
**Payment Status:** `PENDING`

Order has been shipped to the customer. Optional tracking number can be provided.

### 5. Order Delivered (Admin)
**Status:** `DELIVERED`
**Payment Status:** `PAID` ✅

When order is marked as delivered:
- Payment status **automatically** changes to `PAID`
- Payment transaction ID is set to `COD-{order_number}`
- Cash has been collected from customer

---

## API Endpoints

### Customer Endpoints

#### Create Order (Place Order)
```http
POST /api/v1/orders
Authorization: Bearer {firebase_token}
Content-Type: application/json

{
  "payment_method": "COD",  // Optional, defaults to COD
  "shipping_address": {
    "name": "John Doe",
    "phone": "+1234567890",
    "street": "123 Main St, Apt 4B",
    "city": "New York",
    "state": "NY",
    "postal_code": "10001",
    "country": "USA"
  },
  "billing_address": {  // Optional
    "name": "John Doe",
    "street": "123 Main St",
    "city": "New York",
    "state": "NY",
    "postal_code": "10001",
    "country": "USA"
  },
  "notes": "Please call before delivery"  // Optional
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Order placed successfully. You will pay cash on delivery.",
  "data": {
    "order_id": 1,
    "order_number": "ORD-ABC123",
    "total_amount": "149.99",
    "payment_method": "COD",
    "payment_status": "PENDING",
    "delivery_status": "PENDING",
    "shipping_address": { ... },
    "estimated_delivery": "2024-01-10",
    "order": { ... }
  }
}
```

#### Get My Orders
```http
GET /api/v1/orders
Authorization: Bearer {firebase_token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "orders": [
      {
        "id": 1,
        "order_number": "ORD-ABC123",
        "status": "SHIPPED",
        "payment_status": "PENDING",
        "payment_method": "COD",
        "total": "149.99",
        "shipped_at": "2024-01-08T10:30:00Z",
        "items": [...]
      }
    ]
  }
}
```

#### Get Order Details
```http
GET /api/v1/orders/{id}
Authorization: Bearer {firebase_token}
```

#### Cancel Order
```http
POST /api/v1/orders/{id}/cancel
Authorization: Bearer {firebase_token}
```

**Note:** Orders can only be cancelled when status is `PENDING`.

---

### Admin Endpoints

#### Get All Orders
```http
GET /api/v1/admin/orders
GET /api/v1/admin/orders?status=PENDING
GET /api/v1/admin/orders?payment_status=PENDING
GET /api/v1/admin/orders?payment_method=COD
Authorization: Bearer {admin_firebase_token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "orders": [...],
    "pagination": {
      "total": 150,
      "current_page": 1,
      "last_page": 3
    }
  }
}
```

#### Get COD Orders Only
```http
GET /api/v1/admin/orders/cod
GET /api/v1/admin/orders/cod?status=SHIPPED
GET /api/v1/admin/orders/cod?payment_status=PENDING
Authorization: Bearer {admin_firebase_token}
```

#### Get Order Statistics
```http
GET /api/v1/admin/orders/statistics
Authorization: Bearer {admin_firebase_token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "statistics": {
      "total_orders": 150,
      "pending_orders": 10,
      "confirmed_orders": 5,
      "processing_orders": 8,
      "shipped_orders": 12,
      "delivered_orders": 100,
      "cancelled_orders": 15,
      "total_revenue": 15000.00,
      "pending_revenue": 1200.00,
      "cod_orders": 150,
      "cod_pending_payment": 35,
      "cod_collected": 13500.00
    }
  }
}
```

#### Update Order Status
```http
PUT /api/v1/admin/orders/{id}/status
Authorization: Bearer {admin_firebase_token}
Content-Type: application/json

{
  "status": "CONFIRMED"
}
```

**Valid Status Values:**
- `CONFIRMED` - Order confirmed
- `PROCESSING` - Order being processed
- `SHIPPED` - Order shipped
- `DELIVERED` - Order delivered (auto-sets payment to PAID)
- `CANCELLED` - Order cancelled
- `REFUNDED` - Order refunded

**Note:** Cannot update status of already delivered or cancelled orders.

#### Mark Order as Shipped
```http
POST /api/v1/admin/orders/{id}/ship
Authorization: Bearer {admin_firebase_token}
Content-Type: application/json

{
  "tracking_number": "TRK123456789"  // Optional
}
```

**Requirements:**
- Order must be in `CONFIRMED` or `PROCESSING` status

**Response (200):**
```json
{
  "success": true,
  "message": "Order marked as shipped successfully",
  "data": {
    "order": {
      "id": 1,
      "status": "SHIPPED",
      "shipped_at": "2024-01-08T10:30:00Z",
      ...
    }
  }
}
```

#### Mark Order as Delivered
```http
POST /api/v1/admin/orders/{id}/deliver
Authorization: Bearer {admin_firebase_token}
```

**Requirements:**
- Order must be in `SHIPPED` status

**Response (200):**
```json
{
  "success": true,
  "message": "Order marked as delivered. Payment automatically marked as PAID for COD orders.",
  "data": {
    "order": {
      "id": 1,
      "status": "DELIVERED",
      "payment_status": "PAID",
      "payment_method": "COD",
      "payment_transaction_id": "COD-ORD-ABC123",
      "delivered_at": "2024-01-10T14:20:00Z",
      ...
    },
    "payment_collected": true
  }
}
```

**Important:** When an order is marked as delivered, if it's a COD order, the payment status is **automatically** set to `PAID`.

#### Update Payment Status (Manual)
```http
PUT /api/v1/admin/orders/{id}/payment-status
Authorization: Bearer {admin_firebase_token}
Content-Type: application/json

{
  "payment_status": "PAID",
  "payment_transaction_id": "COD-ORD-ABC123"  // Optional
}
```

**Note:** This is rarely needed as payment status is automatically set when order is delivered.

---

## Business Logic

### Order Creation Validation

1. **Payment Method Validation**
   - Only `COD` or `CASH_ON_DELIVERY` are accepted
   - If not provided, defaults to `COD`
   - Any other payment method is rejected with error

2. **Cart Validation**
   - Cart must not be empty
   - All items must have sufficient stock

3. **Address Validation**
   - Shipping address is required with all fields:
     - name (max 255 chars)
     - phone (max 20 chars)
     - street (max 500 chars)
     - city (max 100 chars)
     - state (max 100 chars)
     - postal_code (max 20 chars)
     - country (max 100 chars)

4. **Order Duplication Prevention**
   - Once order is created from cart, cart is cleared
   - User cannot create duplicate orders without adding items again

### Automatic Payment Status Update

When an admin marks an order as `DELIVERED`:

```php
if ($order->payment_method === 'COD' && $order->payment_status === 'PENDING') {
    $order->payment_status = 'PAID';
    $order->payment_transaction_id = 'COD-' . $order->order_number;
}
```

This ensures that:
- COD orders are automatically marked as paid when delivered
- Transaction ID is set for tracking
- Revenue statistics are accurate

### Status Transition Rules

```
PENDING → CONFIRMED → PROCESSING → SHIPPED → DELIVERED ✅
         ↓                                      ↑
    CANCELLED                              PAID (auto)
```

**Rules:**
- Can only cancel orders in `PENDING` status
- Can only ship orders in `CONFIRMED` or `PROCESSING` status
- Can only deliver orders in `SHIPPED` status
- Cannot update `CANCELLED` or `DELIVERED` orders

---

## Security Features

### User Ownership Validation

All customer order endpoints validate ownership:

```php
Order::where('user_id', $user->id)
    ->where('id', $orderId)
    ->firstOrFail();
```

This ensures:
- Users can only view their own orders
- Users can only cancel their own orders
- No unauthorized access to other users' data

### Admin Access Control

All admin endpoints are protected by `admin.only` middleware:

```php
Route::middleware(['firebase.auth', 'admin.only'])
```

This ensures:
- Only admin users can manage orders
- Only admin users can change order status
- Only admin users can view all orders and statistics

### Input Validation

All endpoints have strict validation:
- Required fields are enforced
- Field lengths are limited
- Enum values are validated
- Malformed requests are rejected

### Transaction Safety

Order creation uses database transactions:

```php
DB::transaction(function () {
    // Create order
    // Create order items
    // Update stock
    // Clear cart
});
```

This ensures:
- Either all operations succeed or none do
- No partial orders are created
- Stock is always accurate
- Cart is only cleared on success

---

## Error Handling

### Common Errors

**Cart is empty:**
```json
{
  "success": false,
  "message": "Cart is empty"
}
```

**Insufficient stock:**
```json
{
  "success": false,
  "message": "Insufficient stock for {product_name}"
}
```

**Invalid payment method:**
```json
{
  "success": false,
  "message": "Only Cash on Delivery (COD) payment method is supported"
}
```

**Order not found:**
```json
{
  "success": false,
  "message": "Order not found"
}
```

**Cannot cancel order:**
```json
{
  "success": false,
  "message": "Order cannot be cancelled"
}
```

**Invalid status transition:**
```json
{
  "success": false,
  "message": "Order must be confirmed or processing before shipping"
}
```

---

## Testing

### Test Order Creation

```bash
# 1. Add items to cart
POST /api/v1/cart/add
{
  "product_id": 1,
  "quantity": 2
}

# 2. Place order
POST /api/v1/orders
{
  "payment_method": "COD",
  "shipping_address": {
    "name": "Test User",
    "phone": "+1234567890",
    "street": "123 Test St",
    "city": "Test City",
    "state": "TS",
    "postal_code": "12345",
    "country": "Test Country"
  }
}

# Expected: Order created with COD method
```

### Test Admin Workflow

```bash
# 1. Confirm order
PUT /api/v1/admin/orders/1/status
{"status": "CONFIRMED"}

# 2. Ship order
POST /api/v1/admin/orders/1/ship
{"tracking_number": "TRK123"}

# 3. Deliver order
POST /api/v1/admin/orders/1/deliver

# Expected: Payment status automatically set to PAID
```

### Test Validation

```bash
# Try creating order with invalid payment method
POST /api/v1/orders
{
  "payment_method": "CREDIT_CARD",
  "shipping_address": {...}
}

# Expected: Error - only COD supported
```

---

## Database Queries

### Get pending COD orders

```sql
SELECT * FROM orders
WHERE payment_method = 'COD'
AND payment_status = 'PENDING'
ORDER BY created_at DESC;
```

### Get total COD revenue collected

```sql
SELECT SUM(total) as cod_revenue
FROM orders
WHERE payment_method = 'COD'
AND payment_status = 'PAID';
```

### Get orders ready to ship

```sql
SELECT * FROM orders
WHERE status IN ('CONFIRMED', 'PROCESSING')
ORDER BY created_at ASC;
```

---

## Integration Notes

### Mobile App Integration

The Flutter app should:
1. Only show "Cash on Delivery" as payment option
2. Display clear COD messaging during checkout
3. Show estimated delivery date
4. Allow order tracking by status
5. Allow order cancellation only when status is PENDING

### Admin Dashboard Integration

The admin dashboard should:
1. Show separate view for COD orders
2. Display COD collection statistics
3. Provide quick actions for status updates
4. Show orders grouped by status
5. Highlight orders ready for next status

---

## Summary

✅ **Complete COD Implementation**
- Database schema ready
- Order creation enforces COD only
- Automatic payment status update on delivery
- Admin tools for order management
- Security and validation in place
- User ownership protection
- Transaction safety guaranteed

✅ **Key Features**
- Orders created with COD by default
- Payment status auto-updates to PAID on delivery
- Status workflow enforced
- Comprehensive admin controls
- Detailed statistics and reporting
- Full audit trail with timestamps

✅ **Security**
- User can only access own orders
- Admin-only endpoints protected
- Input validation on all endpoints
- Transaction-safe operations
- No order duplication

The COD system is **production-ready** and fully functional!
