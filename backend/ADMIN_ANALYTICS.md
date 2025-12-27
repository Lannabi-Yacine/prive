# Admin Dashboard & Analytics System

## Overview

Complete admin dashboard and analytics system for the PRIVÉ by FENNACS e-commerce platform. This provides comprehensive insights into orders, revenue, products, campaigns, and user behavior.

---

## 🎯 Features

✅ **Dashboard Metrics** - Real-time overview of key business metrics
✅ **Sales Analytics** - Daily sales, campaign performance, top products
✅ **Product Analytics** - Most viewed, low stock, best sellers
✅ **Revenue Tracking** - Trends, growth, COD status
✅ **Order Management** - Filter, update, track orders
✅ **User Insights** - Registration trends, active users
✅ **Campaign Performance** - Sales per campaign, ROI tracking

---

## 🔒 Security

All admin endpoints are protected by:
1. **Firebase Authentication** - Must be authenticated
2. **Admin Role Check** - Must have `role=ADMIN`
3. **Middleware Chain** - `['firebase.auth', 'admin.only']`

**Unauthorized Access:**
```json
{
  "success": false,
  "message": "Unauthorized. Admin access required."
}
```

---

## 📊 Dashboard Endpoints

### Get Complete Dashboard

Get all dashboard metrics in one call.

**Endpoint:** `GET /api/v1/admin/dashboard`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "orders": {
      "total": 150,
      "pending": 5,
      "confirmed": 10,
      "processing": 8,
      "shipped": 12,
      "delivered": 110,
      "cancelled": 5,
      "today": 3,
      "this_week": 15,
      "this_month": 45
    },
    "revenue": {
      "total": 125000.00,
      "pending": 5000.00,
      "today": 3500.00,
      "this_week": 22000.00,
      "this_month": 65000.00,
      "average_order_value": 833.33,
      "cod_pending": 3000.00,
      "cod_collected": 95000.00
    },
    "campaigns": {
      "total": 12,
      "active": 3,
      "upcoming": 2,
      "ended": 7
    },
    "users": {
      "total": 450,
      "active": 420,
      "with_orders": 150,
      "new_today": 5,
      "new_this_week": 25,
      "new_this_month": 80
    },
    "products": {
      "total": 250,
      "active": 235,
      "featured": 25,
      "low_stock": 15,
      "out_of_stock": 5
    }
  }
}
```

### Get Order Metrics

**Endpoint:** `GET /api/v1/admin/dashboard/orders`

**Response:**
```json
{
  "success": true,
  "data": {
    "orders": {
      "total": 150,
      "pending": 5,
      "confirmed": 10,
      "processing": 8,
      "shipped": 12,
      "delivered": 110,
      "cancelled": 5,
      "today": 3,
      "this_week": 15,
      "this_month": 45
    }
  }
}
```

### Get Revenue Metrics

**Endpoint:** `GET /api/v1/admin/dashboard/revenue`

**Response:**
```json
{
  "success": true,
  "data": {
    "revenue": {
      "total": 125000.00,
      "pending": 5000.00,
      "today": 3500.00,
      "this_week": 22000.00,
      "this_month": 65000.00,
      "average_order_value": 833.33,
      "cod_pending": 3000.00,
      "cod_collected": 95000.00
    }
  }
}
```

### Get Campaign Metrics

**Endpoint:** `GET /api/v1/admin/dashboard/campaigns`

### Get User Metrics

**Endpoint:** `GET /api/v1/admin/dashboard/users`

### Get Product Metrics

**Endpoint:** `GET /api/v1/admin/dashboard/products`

---

## 📈 Sales Analytics Endpoints

### Get Complete Sales Analytics

Get comprehensive sales analytics with trends and top performers.

**Endpoint:** `GET /api/v1/admin/analytics/sales`

**Query Parameters:**
- `days` (optional, default: 30) - Number of days to analyze (1-365)

**Example:** `GET /api/v1/admin/analytics/sales?days=30`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "sales_per_day": [
      {
        "date": "2024-01-20",
        "orders_count": 8,
        "revenue": 6500.00,
        "average_order_value": 812.50
      },
      {
        "date": "2024-01-21",
        "orders_count": 12,
        "revenue": 9800.00,
        "average_order_value": 816.67
      }
    ],
    "sales_per_campaign": [
      {
        "id": 1,
        "title": "Winter Sale 2024",
        "status": "ACTIVE",
        "start_date": "2024-01-01",
        "end_date": "2024-01-31",
        "products_count": 45,
        "total_orders": 89,
        "total_revenue": 75000.00
      }
    ],
    "top_products": [
      {
        "id": 1,
        "name": "Premium Jacket",
        "sku": "JACK-001",
        "brand": "Nike",
        "category": "Outerwear",
        "campaign": "Winter Sale 2024",
        "price_original": 150.00,
        "price_discount": 120.00,
        "orders_count": 45,
        "quantity_sold": 52,
        "total_revenue": 6240.00,
        "views_count": 450
      }
    ],
    "revenue_trend": [
      {
        "date": "2024-01-20",
        "revenue": 6500.00,
        "growth_percentage": 0
      },
      {
        "date": "2024-01-21",
        "revenue": 9800.00,
        "growth_percentage": 50.77
      }
    ]
  }
}
```

### Sales Per Day

Get daily sales breakdown.

**Endpoint:** `GET /api/v1/admin/analytics/sales/per-day`

**Query Parameters:**
- `days` (optional, default: 30) - Number of days

**Response:**
```json
{
  "success": true,
  "data": {
    "sales_per_day": [
      {
        "date": "2024-01-20",
        "orders_count": 8,
        "revenue": 6500.00,
        "average_order_value": 812.50
      }
    ],
    "period": {
      "start_date": "2023-12-22",
      "end_date": "2024-01-20",
      "days": 30
    }
  }
}
```

### Sales Per Campaign

Get sales performance for each campaign.

**Endpoint:** `GET /api/v1/admin/analytics/sales/per-campaign`

**Response:**
```json
{
  "success": true,
  "data": {
    "campaigns": [
      {
        "id": 1,
        "title": "Winter Sale 2024",
        "status": "ACTIVE",
        "start_date": "2024-01-01T00:00:00Z",
        "end_date": "2024-01-31T23:59:59Z",
        "products_count": 45,
        "total_orders": 89,
        "total_revenue": 75000.00
      },
      {
        "id": 2,
        "title": "Summer Clearance",
        "status": "ACTIVE",
        "start_date": "2023-12-15T00:00:00Z",
        "end_date": "2024-01-15T23:59:59Z",
        "products_count": 30,
        "total_orders": 56,
        "total_revenue": 42000.00
      }
    ],
    "total_campaigns": 2
  }
}
```

### Top Products

Get best-selling products by revenue.

**Endpoint:** `GET /api/v1/admin/analytics/sales/top-products`

**Query Parameters:**
- `limit` (optional, default: 10) - Number of products (1-100)

**Example:** `GET /api/v1/admin/analytics/sales/top-products?limit=5`

**Response:**
```json
{
  "success": true,
  "data": {
    "products": [
      {
        "id": 1,
        "name": "Premium Jacket",
        "sku": "JACK-001",
        "brand": "Nike",
        "category": "Outerwear",
        "campaign": "Winter Sale 2024",
        "price_original": 150.00,
        "price_discount": 120.00,
        "orders_count": 45,
        "quantity_sold": 52,
        "total_revenue": 6240.00,
        "views_count": 450
      }
    ],
    "total": 5
  }
}
```

### Revenue Trend

Get revenue trend with growth percentages.

**Endpoint:** `GET /api/v1/admin/analytics/sales/revenue-trend`

**Query Parameters:**
- `days` (optional, default: 30)

**Response:**
```json
{
  "success": true,
  "data": {
    "trend": [
      {
        "date": "2024-01-20",
        "revenue": 6500.00,
        "growth_percentage": 0
      },
      {
        "date": "2024-01-21",
        "revenue": 9800.00,
        "growth_percentage": 50.77
      },
      {
        "date": "2024-01-22",
        "revenue": 8900.00,
        "growth_percentage": -9.18
      }
    ],
    "period": {
      "start_date": "2023-12-22",
      "end_date": "2024-01-20",
      "days": 30
    }
  }
}
```

---

## 🛍️ Product Analytics Endpoints

### Get Complete Product Analytics

**Endpoint:** `GET /api/v1/admin/analytics/products`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "most_viewed": [...],
    "low_stock": [...],
    "out_of_stock": [...],
    "best_sellers": [...],
    "worst_performers": [...]
  }
}
```

### Most Viewed Products

Products with highest view counts.

**Endpoint:** `GET /api/v1/admin/analytics/products/most-viewed`

**Query Parameters:**
- `limit` (optional, default: 10, max: 100)

**Response:**
```json
{
  "success": true,
  "data": {
    "products": [
      {
        "id": 5,
        "name": "Designer Shoes",
        "sku": "SHOE-005",
        "brand": "Adidas",
        "category": "Footwear",
        "campaign": "Summer Sale",
        "views_count": 1250,
        "price_discount": 89.99,
        "total_stock": 45
      }
    ],
    "total": 10
  }
}
```

### Low Stock Products

Products below stock threshold.

**Endpoint:** `GET /api/v1/admin/analytics/products/low-stock`

**Query Parameters:**
- `threshold` (optional, default: 10, max: 100) - Stock level threshold

**Example:** `GET /api/v1/admin/analytics/products/low-stock?threshold=5`

**Response:**
```json
{
  "success": true,
  "data": {
    "products": [
      {
        "id": 8,
        "name": "Limited Edition Sneakers",
        "sku": "SNEAK-008",
        "brand": "Jordan",
        "category": "Footwear",
        "total_stock": 3,
        "price_discount": 199.99,
        "variants": [
          {
            "size": "42",
            "color": "Red",
            "stock": 1
          },
          {
            "size": "43",
            "color": "Red",
            "stock": 2
          }
        ]
      }
    ],
    "total": 15,
    "threshold": 5
  }
}
```

### Out of Stock Products

Products with zero stock.

**Endpoint:** `GET /api/v1/admin/analytics/products/out-of-stock`

**Response:**
```json
{
  "success": true,
  "data": {
    "products": [
      {
        "id": 12,
        "name": "Sold Out Jacket",
        "sku": "JACK-012",
        "brand": "North Face",
        "category": "Outerwear",
        "total_stock": 0,
        "price_discount": 149.99
      }
    ],
    "total": 5
  }
}
```

### Best Sellers

Products with highest quantity sold.

**Endpoint:** `GET /api/v1/admin/analytics/products/best-sellers`

**Query Parameters:**
- `limit` (optional, default: 10)

**Response:**
```json
{
  "success": true,
  "data": {
    "products": [
      {
        "id": 3,
        "name": "Classic T-Shirt",
        "sku": "TSHIRT-003",
        "brand": "Nike",
        "category": "Tops",
        "quantity_sold": 156,
        "price_discount": 29.99,
        "total_stock": 200
      }
    ],
    "total": 10
  }
}
```

### Worst Performers

Products with views but no sales.

**Endpoint:** `GET /api/v1/admin/analytics/products/worst-performers`

**Query Parameters:**
- `limit` (optional, default: 10)

**Response:**
```json
{
  "success": true,
  "data": {
    "products": [
      {
        "id": 25,
        "name": "Expensive Coat",
        "sku": "COAT-025",
        "brand": "Gucci",
        "category": "Outerwear",
        "views_count": 350,
        "orders_count": 0,
        "price_discount": 599.99,
        "conversion_rate": 0
      }
    ],
    "total": 10
  }
}
```

---

## 📦 Order Management (Existing)

### List Orders

**Endpoint:** `GET /api/v1/admin/orders`

**Query Parameters:**
- `status` - Filter by order status
- `payment_status` - Filter by payment status
- `payment_method` - Filter by payment method

**Example:** `GET /api/v1/admin/orders?status=PENDING&payment_method=COD`

### Order Statistics

**Endpoint:** `GET /api/v1/admin/orders/statistics`

### COD Orders

**Endpoint:** `GET /api/v1/admin/orders/cod`

**Query Parameters:**
- `status` - Filter by order status
- `payment_status` - Filter by payment status

### Update Order Status

**Endpoint:** `PUT /api/v1/admin/orders/{id}/status`

**Request:**
```json
{
  "status": "SHIPPED"
}
```

### Mark as Shipped

**Endpoint:** `POST /api/v1/admin/orders/{id}/ship`

**Request:**
```json
{
  "tracking_number": "TRACK-123456"
}
```

### Mark as Delivered

**Endpoint:** `POST /api/v1/admin/orders/{id}/deliver`

---

## 💡 Use Cases

### 1. Dashboard Overview

**Goal:** Get complete business overview

```bash
curl -X GET http://localhost:8000/api/v1/admin/dashboard \
  -H "Authorization: Bearer ADMIN_TOKEN"
```

**Use For:**
- Homepage dashboard widget
- Quick business health check
- Executive summary

### 2. Sales Performance Analysis

**Goal:** Analyze last 30 days of sales

```bash
curl -X GET "http://localhost:8000/api/v1/admin/analytics/sales?days=30" \
  -H "Authorization: Bearer ADMIN_TOKEN"
```

**Use For:**
- Monthly reports
- Trend analysis
- Campaign performance

### 3. Campaign ROI Tracking

**Goal:** See which campaigns drive the most revenue

```bash
curl -X GET http://localhost:8000/api/v1/admin/analytics/sales/per-campaign \
  -H "Authorization: Bearer ADMIN_TOKEN"
```

**Use For:**
- Campaign evaluation
- Budget allocation
- Strategy planning

### 4. Inventory Management

**Goal:** Identify products needing restock

```bash
curl -X GET "http://localhost:8000/api/v1/admin/analytics/products/low-stock?threshold=10" \
  -H "Authorization: Bearer ADMIN_TOKEN"
```

**Use For:**
- Purchase orders
- Stock alerts
- Inventory planning

### 5. Product Performance

**Goal:** Find products with high views but low conversions

```bash
curl -X GET "http://localhost:8000/api/v1/admin/analytics/products/worst-performers" \
  -H "Authorization: Bearer ADMIN_TOKEN"
```

**Use For:**
- Pricing strategy
- Product optimization
- Marketing focus

---

## 🎯 Key Metrics Explained

### Order Metrics

| Metric | Description |
|--------|-------------|
| total | All orders ever created |
| pending | Orders awaiting confirmation |
| confirmed | Orders confirmed but not yet processing |
| processing | Orders being prepared |
| shipped | Orders sent to customer |
| delivered | Orders successfully delivered |
| cancelled | Orders cancelled by user or admin |
| today | Orders created today |
| this_week | Orders created this week |
| this_month | Orders created this month |

### Revenue Metrics

| Metric | Description |
|--------|-------------|
| total | Total revenue from paid orders |
| pending | Revenue from unpaid orders |
| today | Revenue generated today |
| this_week | Revenue this week |
| this_month | Revenue this month |
| average_order_value | Average amount per order |
| cod_pending | COD orders awaiting payment |
| cod_collected | COD orders successfully paid |

### Product Metrics

| Metric | Description |
|--------|-------------|
| total | All products in system |
| active | Products available for sale |
| featured | Products marked as featured |
| low_stock | Products below threshold |
| out_of_stock | Products with zero stock |

---

## 📊 Analytics Service

The `AnalyticsService` handles all business logic for metrics and analytics.

### Service Methods

**Dashboard:**
- `getDashboardMetrics()` - All metrics
- `getOrderMetrics()` - Order statistics
- `getRevenueMetrics()` - Revenue statistics
- `getCampaignMetrics()` - Campaign statistics
- `getUserMetrics()` - User statistics
- `getProductMetrics()` - Product statistics

**Sales:**
- `getSalesAnalytics($days)` - Complete sales analysis
- `getSalesPerDay($startDate)` - Daily breakdown
- `getSalesPerCampaign()` - Campaign performance
- `getTopProducts($limit)` - Best sellers by revenue
- `getRevenueTrend($startDate)` - Revenue with growth %

**Products:**
- `getProductAnalytics()` - Complete product analysis
- `getMostViewedProducts($limit)` - Highest views
- `getLowStockProducts($threshold)` - Stock alerts
- `getOutOfStockProducts()` - Zero stock items
- `getBestSellingProducts($limit)` - Highest quantity sold
- `getWorstPerformingProducts($limit)` - High views, no sales

---

## 🔧 Implementation Details

### Product View Tracking

Views are automatically tracked when products are viewed:

```php
// In ProductService::getProductById()
if ($product) {
    $product->incrementViews();
}
```

**Product Model:**
```php
public function incrementViews(): void
{
    $this->increment('views_count');
}
```

### Database Queries

All analytics queries are optimized:
- Use `withCount()` for counting relationships
- Use `withSum()` for aggregating values
- Use database-level aggregations (`SUM`, `AVG`, `COUNT`)
- Proper indexes on frequently queried columns

### Performance Considerations

1. **Caching** - Consider caching dashboard metrics (refresh every 5-10 minutes)
2. **Pagination** - Order lists are paginated
3. **Date Ranges** - Limited to reasonable ranges (max 365 days)
4. **Query Optimization** - Eager loading relationships
5. **Indexes** - Ensure indexes on: `status`, `payment_status`, `created_at`, `views_count`

---

## 🚀 Best Practices

### 1. Regular Monitoring

Check daily:
- Pending orders
- Low stock products
- Revenue trends
- COD collections

### 2. Campaign Analysis

After campaign:
- Total revenue
- Best-performing products
- Customer acquisition
- ROI calculation

### 3. Inventory Management

Weekly:
- Review low stock
- Analyze best sellers
- Check worst performers
- Plan restock

### 4. Performance Optimization

Monthly:
- Review product pricing
- Analyze conversion rates
- Optimize product pages
- Update marketing strategy

---

## 🐛 Troubleshooting

### Issue: Metrics show zero

**Check:**
1. Are there orders in the database?
2. Is payment_status set correctly?
3. Are products marked as active?
4. Are timestamps correct?

### Issue: Slow analytics queries

**Solutions:**
1. Add database indexes
2. Implement caching
3. Limit date ranges
4. Use queue for heavy reports

### Issue: Incorrect revenue

**Check:**
1. Only counting PAID orders
2. Correct sum column (total, not subtotal)
3. Currency conversion if applicable
4. Refunds are subtracted

---

## ✅ Production Ready

The admin analytics system is **production-ready** with:

✅ Comprehensive metrics
✅ Optimized queries
✅ Secure access control
✅ Clean service layer
✅ Proper error handling
✅ Detailed documentation
✅ Flexible filtering
✅ Scalable architecture

---

## 📚 File Structure

```
backend/
├── app/
│   ├── Services/
│   │   └── AnalyticsService.php (Business logic)
│   ├── Http/
│   │   └── Controllers/Api/Admin/
│   │       ├── DashboardController.php (Dashboard endpoints)
│   │       ├── AnalyticsController.php (Analytics endpoints)
│   │       └── OrderController.php (Order management)
│   └── Models/
│       ├── Product.php (View tracking)
│       ├── Order.php
│       └── Campaign.php
└── routes/
    └── api.php (Admin routes)
```

---

**Status:** 🟢 **PRODUCTION READY**

**Version:** 1.0
**Implementation Date:** 2024
