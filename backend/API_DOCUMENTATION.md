# API Documentation - Privé by Fennacs

## Base URL

```
https://api.prive-fennacs.com/api/v1
```

## Authentication

All API requests must include a Firebase ID token in the Authorization header:

```http
Authorization: Bearer FIREBASE_ID_TOKEN
```

Get the Firebase ID token from your authenticated Firebase user in the mobile app.

---

## Authentication Endpoints

### Login / Register

Validates Firebase token and creates user if doesn't exist.

**Endpoint:** `POST /auth/login`

**Headers:**
```http
Authorization: Bearer FIREBASE_ID_TOKEN
Content-Type: application/json
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Authentication successful",
  "data": {
    "user": {
      "id": 1,
      "email": "user@example.com",
      "name": "John Doe",
      "phone": null,
      "role": "USER",
      "is_active": true,
      "created_at": "2024-01-20T10:00:00.000000Z"
    }
  }
}
```

### Get Profile

**Endpoint:** `GET /auth/profile`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "email": "user@example.com",
      "name": "John Doe",
      "phone": "+1234567890",
      "role": "USER",
      "is_active": true,
      "created_at": "2024-01-20T10:00:00.000000Z"
    }
  }
}
```

### Update Profile

**Endpoint:** `PUT /auth/profile`

**Request Body:**
```json
{
  "name": "John Smith",
  "phone": "+1234567890"
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Profile updated successfully",
  "data": {
    "user": {
      "id": 1,
      "email": "user@example.com",
      "name": "John Smith",
      "phone": "+1234567890",
      "role": "USER",
      "is_active": true
    }
  }
}
```

---

## Campaign Endpoints

### Get Active Campaigns

**Endpoint:** `GET /campaigns`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "campaigns": [
      {
        "id": 1,
        "title": "Winter Sale 2024",
        "slug": "winter-sale-2024",
        "description": "Exclusive winter collection",
        "banner_image": "https://...",
        "start_date": "2024-01-01T00:00:00.000000Z",
        "end_date": "2024-01-31T23:59:59.000000Z",
        "is_special": true,
        "status": "ACTIVE",
        "discount_percentage": 50,
        "remaining_time": 86400,
        "products": [...]
      }
    ]
  }
}
```

### Get Campaign by ID

**Endpoint:** `GET /campaigns/{id}`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "campaign": {
      "id": 1,
      "title": "Winter Sale 2024",
      "slug": "winter-sale-2024",
      "description": "Exclusive winter collection",
      "start_date": "2024-01-01T00:00:00.000000Z",
      "end_date": "2024-01-31T23:59:59.000000Z",
      "is_special": true,
      "status": "ACTIVE",
      "products": [
        {
          "id": 1,
          "name": "Designer Jacket",
          "price_original": 299.99,
          "price_discount": 149.99,
          "discount_percentage": 50,
          "brand": {...},
          "variants": [...]
        }
      ]
    }
  }
}
```

### Get Special Campaigns

**Endpoint:** `GET /campaigns/special`

### Get Upcoming Campaigns

**Endpoint:** `GET /campaigns/upcoming`

---

## Product Endpoints

### Get Products

**Endpoint:** `GET /products`

**Query Parameters:**
- `campaign_id` (optional) - Filter by campaign
- `brand_id` (optional) - Filter by brand
- `category_id` (optional) - Filter by category
- `is_featured` (optional) - Filter featured products
- `search` (optional) - Search in name and description
- `sort` (optional) - Sort by: `price_asc`, `price_desc`, `popular`, `newest`
- `per_page` (optional) - Items per page (default: 20)

**Example:** `GET /products?campaign_id=1&sort=price_asc&per_page=10`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "products": [
      {
        "id": 1,
        "campaign_id": 1,
        "brand_id": 1,
        "category_id": 1,
        "name": "Designer Jacket",
        "slug": "designer-jacket",
        "sku": "DJ-001",
        "description": "Premium quality jacket",
        "price_original": 299.99,
        "price_discount": 149.99,
        "discount_percentage": 50,
        "images": ["https://...", "https://..."],
        "is_featured": true,
        "is_active": true,
        "views_count": 150,
        "brand": {
          "id": 1,
          "name": "Brand Name",
          "logo": "https://..."
        },
        "category": {
          "id": 1,
          "name": "Jackets"
        },
        "variants": [
          {
            "id": 1,
            "size": "M",
            "color": "Black",
            "stock": 10
          }
        ]
      }
    ],
    "pagination": {
      "total": 100,
      "per_page": 10,
      "current_page": 1,
      "last_page": 10,
      "from": 1,
      "to": 10
    }
  }
}
```

### Get Product by ID

**Endpoint:** `GET /products/{id}`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "product": {
      "id": 1,
      "name": "Designer Jacket",
      "description": "Premium quality jacket",
      "features": "100% cotton, Water resistant",
      "price_original": 299.99,
      "price_discount": 149.99,
      "discount_percentage": 50,
      "images": ["https://...", "https://..."],
      "brand": {...},
      "category": {...},
      "campaign": {...},
      "variants": [...]
    },
    "related_products": [...]
  }
}
```

### Get Featured Products

**Endpoint:** `GET /products/featured`

---

## Cart Endpoints

### Get Cart

**Endpoint:** `GET /cart`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "cart_items": [
      {
        "id": 1,
        "user_id": 1,
        "product_id": 1,
        "product_variant_id": 1,
        "quantity": 2,
        "product": {
          "id": 1,
          "name": "Designer Jacket",
          "price_discount": 149.99,
          "images": ["https://..."],
          "brand": {...}
        },
        "variant": {
          "id": 1,
          "size": "M",
          "color": "Black",
          "stock": 10
        },
        "subtotal": 299.98
      }
    ],
    "totals": {
      "subtotal": 299.98,
      "tax": 29.99,
      "shipping": 0,
      "total": 329.97,
      "item_count": 2
    }
  }
}
```

### Add to Cart

**Endpoint:** `POST /cart/add`

**Request Body:**
```json
{
  "product_id": 1,
  "product_variant_id": 1,
  "quantity": 2
}
```

**Response:** `201 Created`
```json
{
  "success": true,
  "message": "Product added to cart",
  "data": {
    "cart_item": {
      "id": 1,
      "product_id": 1,
      "product_variant_id": 1,
      "quantity": 2,
      "product": {...},
      "variant": {...}
    }
  }
}
```

### Update Cart Item

**Endpoint:** `PUT /cart/{cartItemId}`

**Request Body:**
```json
{
  "quantity": 3
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Cart item updated",
  "data": {
    "cart_item": {...}
  }
}
```

### Remove from Cart

**Endpoint:** `DELETE /cart/{cartItemId}`

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Product removed from cart"
}
```

### Clear Cart

**Endpoint:** `DELETE /cart`

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Cart cleared"
}
```

---

## Order Endpoints

### Get Orders

**Endpoint:** `GET /orders`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "orders": [
      {
        "id": 1,
        "order_number": "ORD-ABC123",
        "user_id": 1,
        "subtotal": 299.98,
        "tax": 29.99,
        "shipping": 0,
        "discount": 0,
        "total": 329.97,
        "status": "CONFIRMED",
        "payment_status": "PAID",
        "payment_method": "credit_card",
        "created_at": "2024-01-20T10:00:00.000000Z",
        "items": [...]
      }
    ]
  }
}
```

### Get Order by ID

**Endpoint:** `GET /orders/{id}`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "order": {
      "id": 1,
      "order_number": "ORD-ABC123",
      "total": 329.97,
      "status": "CONFIRMED",
      "payment_status": "PAID",
      "shipping_address": {
        "street": "123 Main St",
        "city": "New York",
        "state": "NY",
        "postal_code": "10001",
        "country": "USA"
      },
      "items": [
        {
          "id": 1,
          "product_name": "Designer Jacket",
          "variant_size": "M",
          "variant_color": "Black",
          "price": 149.99,
          "quantity": 2,
          "subtotal": 299.98
        }
      ]
    }
  }
}
```

### Create Order (Cash on Delivery)

**Endpoint:** `POST /orders`

**Important:** Only **Cash on Delivery (COD)** payment method is supported.

**Request Body:**
```json
{
  "payment_method": "COD",
  "shipping_address": {
    "name": "John Doe",
    "phone": "+1234567890",
    "street": "123 Main St, Apt 4B",
    "city": "New York",
    "state": "NY",
    "postal_code": "10001",
    "country": "USA"
  },
  "billing_address": {
    "name": "John Doe",
    "street": "123 Main St",
    "city": "New York",
    "state": "NY",
    "postal_code": "10001",
    "country": "USA"
  },
  "notes": "Please call before delivery"
}
```

**Response:** `201 Created`
```json
{
  "success": true,
  "message": "Order placed successfully. You will pay cash on delivery.",
  "data": {
    "order_id": 1,
    "order_number": "ORD-ABC123",
    "total_amount": "329.97",
    "payment_method": "COD",
    "payment_status": "PENDING",
    "delivery_status": "PENDING",
    "shipping_address": {...},
    "estimated_delivery": "2024-01-25",
    "order": {
      "id": 1,
      "order_number": "ORD-ABC123",
      "total": 329.97,
      "status": "PENDING",
      "payment_method": "COD",
      "items": [...]
    }
  }
}
```

**Notes:**
- `payment_method` is optional, defaults to "COD"
- Only accepts "COD" or "CASH_ON_DELIVERY"
- Payment status will be "PENDING" until order is delivered
- Payment status automatically changes to "PAID" when admin marks order as delivered

### Cancel Order

**Endpoint:** `POST /orders/{id}/cancel`

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Order cancelled successfully",
  "data": {
    "order": {
      "id": 1,
      "status": "CANCELLED"
    }
  }
}
```

---

## Device & Notification Endpoints

### Register Device

Register a user's device to receive push notifications.

**Endpoint:** `POST /devices/register`

**Request Body:**
```json
{
  "fcm_token": "eXaMpLe_FcM_ToKeN_123...",
  "platform": "android"
}
```

**Response:** `201 Created`
```json
{
  "success": true,
  "message": "Device registered successfully",
  "data": {
    "device": {
      "id": 1,
      "user_id": 1,
      "fcm_token": "eXaMpLe_FcM_ToKeN_123...",
      "platform": "android",
      "is_active": true,
      "last_used_at": "2024-01-20T10:00:00.000000Z",
      "created_at": "2024-01-20T10:00:00.000000Z"
    }
  }
}
```

**Notes:**
- If token already exists for another user, it will be reassigned to current user
- If token exists for same user, it will be updated
- Prevents duplicate tokens across the system

### Unregister Device

Deactivate a device from receiving push notifications.

**Endpoint:** `POST /devices/unregister`

**Request Body:**
```json
{
  "fcm_token": "eXaMpLe_FcM_ToKeN_123..."
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Device unregistered successfully"
}
```

### List User Devices

Get all devices registered to the authenticated user.

**Endpoint:** `GET /devices`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "devices": [
      {
        "id": 1,
        "user_id": 1,
        "fcm_token": "eXaMpLe_FcM_ToKeN_123...",
        "platform": "android",
        "is_active": true,
        "last_used_at": "2024-01-20T10:00:00.000000Z",
        "created_at": "2024-01-20T10:00:00.000000Z"
      },
      {
        "id": 2,
        "user_id": 1,
        "fcm_token": "AnOtHeR_FcM_ToKeN_456...",
        "platform": "ios",
        "is_active": true,
        "last_used_at": "2024-01-19T15:30:00.000000Z",
        "created_at": "2024-01-15T08:00:00.000000Z"
      }
    ]
  }
}
```

### Get Notification Preferences

Get the current user's notification preferences.

**Endpoint:** `GET /notifications/preferences`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "preferences": {
      "notifications_enabled": true,
      "order_notifications": true,
      "campaign_notifications": true,
      "promotional_notifications": true
    }
  }
}
```

### Update Notification Preferences

Update the user's notification preferences.

**Endpoint:** `PUT /notifications/preferences`

**Request Body:**
```json
{
  "notifications_enabled": true,
  "order_notifications": true,
  "campaign_notifications": false,
  "promotional_notifications": true
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Notification preferences updated successfully",
  "data": {
    "preferences": {
      "notifications_enabled": true,
      "order_notifications": true,
      "campaign_notifications": false,
      "promotional_notifications": true
    }
  }
}
```

**Notes:**
- `notifications_enabled` is the master switch - if false, no notifications will be sent
- Individual preferences control specific notification types
- Users can disable order, campaign, or promotional notifications independently

---

## Push Notifications

The app uses Firebase Cloud Messaging (FCM) to send push notifications. Users receive notifications for:

### Order Notifications

Sent automatically when order status changes:

| Event | Title (FR) | Body (FR) |
|-------|-----------|-----------|
| Order Created | Commande confirmée | Votre commande {number} a été confirmée avec succès. |
| Order Processing | Commande en cours | Votre commande {number} est en cours de préparation. |
| Order Shipped | Commande expédiée | Votre commande {number} a été expédiée. Vous la recevrez bientôt. |
| Order Delivered | Commande livrée | Votre commande {number} a été livrée avec succès. Merci! |
| Order Cancelled | Commande annulée | Votre commande {number} a été annulée. |

**Notification Payload:**
```json
{
  "notification": {
    "title": "Commande expédiée",
    "body": "Votre commande ORD-ABC123 a été expédiée..."
  },
  "data": {
    "type": "order",
    "order_number": "ORD-ABC123",
    "status": "SHIPPED"
  }
}
```

### Campaign Notifications

Sent for campaign events:

| Event | Title (FR) | Body (FR) |
|-------|-----------|-----------|
| Campaign Started | Nouvelle vente flash! | {title} vient de commencer. Ne manquez pas cette occasion! |
| Campaign Ending (24h) | Dernière chance! | {title} se termine dans 24 heures. Profitez-en maintenant! |

**Notification Payload:**
```json
{
  "notification": {
    "title": "Nouvelle vente flash!",
    "body": "Winter Sale 2024 vient de commencer..."
  },
  "data": {
    "type": "campaign",
    "campaign_title": "Winter Sale 2024",
    "notification_type": "started"
  }
}
```

### Handling Notifications in Mobile App

**Foreground (App Open):**
```dart
FirebaseMessaging.onMessage.listen((RemoteMessage message) {
  if (message.data['type'] == 'order') {
    // Navigate to order details
    Navigator.pushNamed(context, '/order-details',
      arguments: message.data['order_number']);
  } else if (message.data['type'] == 'campaign') {
    // Navigate to campaigns
    Navigator.pushNamed(context, '/campaigns');
  }
});
```

**Background/Terminated:**
```dart
FirebaseMessaging.onMessageOpenedApp.listen((RemoteMessage message) {
  // Handle notification tap when app is in background
});
```

---

## Admin Endpoints

All admin endpoints require `role=ADMIN` in the authenticated user.

### Brands

- `GET /admin/brands` - List all brands
- `POST /admin/brands` - Create brand
- `GET /admin/brands/{id}` - Get brand
- `PUT /admin/brands/{id}` - Update brand
- `DELETE /admin/brands/{id}` - Delete brand

**Create Brand Request:**
```json
{
  "name": "Brand Name",
  "logo": "https://...",
  "description": "Brand description"
}
```

### Campaigns

- `GET /admin/campaigns` - List all campaigns
- `POST /admin/campaigns` - Create campaign
- `GET /admin/campaigns/{id}` - Get campaign
- `PUT /admin/campaigns/{id}` - Update campaign
- `DELETE /admin/campaigns/{id}` - Delete campaign

**Create Campaign Request:**
```json
{
  "title": "Winter Sale 2024",
  "description": "Exclusive winter collection",
  "banner_image": "https://...",
  "start_date": "2024-01-01 00:00:00",
  "end_date": "2024-01-31 23:59:59",
  "is_special": true,
  "status": "SCHEDULED",
  "discount_percentage": 50
}
```

### Products

- `GET /admin/products` - List all products
- `POST /admin/products` - Create product
- `GET /admin/products/{id}` - Get product
- `PUT /admin/products/{id}` - Update product
- `DELETE /admin/products/{id}` - Delete product

**Create Product Request:**
```json
{
  "campaign_id": 1,
  "brand_id": 1,
  "category_id": 1,
  "name": "Designer Jacket",
  "sku": "DJ-001",
  "description": "Premium quality jacket",
  "features": "100% cotton, Water resistant",
  "price_original": 299.99,
  "price_discount": 149.99,
  "images": ["https://...", "https://..."],
  "is_featured": true,
  "is_active": true
}
```

### Orders

#### List All Orders
**Endpoint:** `GET /admin/orders`

**Query Parameters:**
- `status` - Filter by order status
- `payment_status` - Filter by payment status
- `payment_method` - Filter by payment method (e.g., "COD")

**Example:** `GET /admin/orders?status=SHIPPED&payment_method=COD`

#### Get COD Orders
**Endpoint:** `GET /admin/orders/cod`

Returns only Cash on Delivery orders. Supports same filters as main orders endpoint.

#### Get Order Statistics
**Endpoint:** `GET /admin/orders/statistics`

**Response:**
```json
{
  "success": true,
  "data": {
    "statistics": {
      "total_orders": 150,
      "pending_orders": 10,
      "confirmed_orders": 50,
      "processing_orders": 8,
      "shipped_orders": 12,
      "delivered_orders": 80,
      "cancelled_orders": 10,
      "total_revenue": 45000.00,
      "pending_revenue": 3000.00,
      "cod_orders": 150,
      "cod_pending_payment": 35,
      "cod_collected": 42000.00
    }
  }
}
```

#### Get Order Details
**Endpoint:** `GET /admin/orders/{id}`

#### Update Order Status
**Endpoint:** `PUT /admin/orders/{id}/status`

**Request:**
```json
{
  "status": "CONFIRMED"
}
```

**Valid Status Values:**
- `CONFIRMED` - Order confirmed
- `PROCESSING` - Order being processed
- `SHIPPED` - Order shipped
- `DELIVERED` - Order delivered (auto-sets payment to PAID for COD)
- `CANCELLED` - Order cancelled
- `REFUNDED` - Order refunded

**Important:** When status is set to "DELIVERED" for COD orders, payment_status automatically changes to "PAID".

#### Mark Order as Shipped
**Endpoint:** `POST /admin/orders/{id}/ship`

**Request:**
```json
{
  "tracking_number": "TRK123456789"
}
```

**Requirements:**
- Order must be in CONFIRMED or PROCESSING status

**Response:**
```json
{
  "success": true,
  "message": "Order marked as shipped successfully",
  "data": {
    "order": {
      "id": 1,
      "status": "SHIPPED",
      "shipped_at": "2024-01-20T10:30:00Z",
      ...
    }
  }
}
```

#### Mark Order as Delivered
**Endpoint:** `POST /admin/orders/{id}/deliver`

**Requirements:**
- Order must be in SHIPPED status

**Response:**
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
      "delivered_at": "2024-01-22T14:20:00Z",
      ...
    },
    "payment_collected": true
  }
}
```

**Important:** This endpoint automatically marks COD orders as PAID when delivered.

#### Update Payment Status (Manual)
**Endpoint:** `PUT /admin/orders/{id}/payment-status`

**Request:**
```json
{
  "payment_status": "PAID",
  "payment_transaction_id": "COD-ORD-ABC123"
}
```

**Note:** Rarely needed as payment status is automatically updated when order is delivered.

---

## Error Responses

### 400 Bad Request
```json
{
  "success": false,
  "message": "Validation error or business logic error"
}
```

### 401 Unauthorized
```json
{
  "success": false,
  "message": "Invalid or expired token"
}
```

### 403 Forbidden
```json
{
  "success": false,
  "message": "Unauthorized. Admin access required."
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "Resource not found"
}
```

### 500 Internal Server Error
```json
{
  "success": false,
  "message": "Internal server error"
}
```

---

## Rate Limiting

API requests are rate limited to 60 requests per minute per user.

**Rate Limit Headers:**
```http
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
```

---

## Best Practices

1. **Always include Firebase token** in Authorization header
2. **Handle errors gracefully** - Check `success` field in responses
3. **Implement retry logic** for network failures
4. **Cache responses** when appropriate
5. **Use pagination** for large datasets
6. **Validate input** before sending requests
7. **Handle token expiration** - Refresh Firebase token when needed

---

## Support

For API support, contact: api-support@fennacs.com
