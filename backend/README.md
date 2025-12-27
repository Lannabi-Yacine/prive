# Privé by Fennacs - REST API Backend

A complete Laravel 10 REST API backend for the Privé mobile application with Firebase authentication integration.

## Features

- **Firebase Authentication Integration**
  - Token validation
  - Auto user creation
  - Role-based access control (USER/ADMIN)

- **Campaign Management**
  - Private sales campaigns with start/end dates
  - Special campaigns highlighting
  - Active and upcoming campaigns

- **Product Management**
  - Products with variants (size, color, stock)
  - Brand and category associations
  - Featured products
  - View tracking
  - Price management with discounts

- **Shopping Cart**
  - Add/update/remove cart items
  - Stock validation
  - Cart total calculations

- **Order Management**
  - Create orders from cart
  - Order status tracking
  - Payment status tracking
  - Order cancellation

- **Admin Panel**
  - Brand management
  - Campaign management
  - Product management
  - Order management
  - Statistics dashboard

## Tech Stack

- Laravel 10
- PostgreSQL / MySQL
- Firebase Admin SDK
- RESTful API architecture

## Project Structure

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       ├── CampaignController.php
│   │   │       ├── ProductController.php
│   │   │       ├── CartController.php
│   │   │       ├── OrderController.php
│   │   │       └── Admin/
│   │   │           ├── BrandController.php
│   │   │           ├── CampaignController.php
│   │   │           ├── ProductController.php
│   │   │           └── OrderController.php
│   │   └── Middleware/
│   │       ├── FirebaseAuth.php
│   │       └── AdminOnly.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Brand.php
│   │   ├── Category.php
│   │   ├── Campaign.php
│   │   ├── Product.php
│   │   ├── ProductVariant.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   └── CartItem.php
│   └── Services/
│       ├── CampaignService.php
│       ├── ProductService.php
│       ├── CartService.php
│       └── OrderService.php
├── config/
│   ├── database.php
│   ├── firebase.php
│   └── cors.php
├── database/
│   └── migrations/
├── routes/
│   └── api.php
└── storage/
```

## Installation

### Prerequisites

- PHP 8.1 or higher
- Composer
- PostgreSQL or MySQL
- Firebase project with Admin SDK credentials

### Setup Steps

1. **Clone and Install Dependencies**

```bash
cd backend
composer install
```

2. **Environment Configuration**

```bash
cp .env.example .env
```

Edit `.env` file:

```env
APP_NAME="Privé by Fennacs API"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://your-api-domain.com

DB_CONNECTION=pgsql
DB_HOST=your-database-host
DB_PORT=5432
DB_DATABASE=prive_fennacs
DB_USERNAME=your-username
DB_PASSWORD=your-password

FIREBASE_PROJECT_ID=your-firebase-project-id
FIREBASE_CREDENTIALS=/path/to/firebase-credentials.json
```

3. **Generate Application Key**

```bash
php artisan key:generate
```

4. **Firebase Credentials**

- Download Firebase Admin SDK credentials JSON from Firebase Console
- Save it to `storage/app/firebase-credentials.json`
- Or update `FIREBASE_CREDENTIALS` path in `.env`

5. **Run Migrations**

```bash
php artisan migrate
```

6. **Seed Database (Optional)**

```bash
php artisan db:seed
```

## API Endpoints

### Base URL

```
http://your-domain.com/api/v1
```

### Authentication

All endpoints (except health checks) require Firebase authentication token in the Authorization header:

```
Authorization: Bearer YOUR_FIREBASE_ID_TOKEN
```

### Public Endpoints

None - all endpoints require authentication

### User Endpoints

#### Authentication

- `POST /auth/login` - Validate Firebase token and get user info
- `GET /auth/profile` - Get current user profile
- `PUT /auth/profile` - Update user profile

#### Campaigns

- `GET /campaigns` - Get active campaigns
- `GET /campaigns/{id}` - Get campaign details
- `GET /campaigns/special` - Get special campaigns
- `GET /campaigns/upcoming` - Get upcoming campaigns

#### Products

- `GET /products` - Get products (with filters and pagination)
  - Query params: `campaign_id`, `brand_id`, `category_id`, `is_featured`, `search`, `sort`, `per_page`
- `GET /products/{id}` - Get product details
- `GET /products/featured` - Get featured products

#### Cart

- `GET /cart` - Get user's cart
- `POST /cart/add` - Add product to cart
  - Body: `product_id`, `product_variant_id` (optional), `quantity`
- `PUT /cart/{cartItemId}` - Update cart item quantity
  - Body: `quantity`
- `DELETE /cart/{cartItemId}` - Remove item from cart
- `DELETE /cart` - Clear entire cart

#### Orders

- `GET /orders` - Get user's orders
- `GET /orders/{id}` - Get order details
- `POST /orders` - Create order from cart
  - Body: `payment_method`, `shipping_address`, `billing_address`, `notes`
- `POST /orders/{id}/cancel` - Cancel order

### Admin Endpoints

All admin endpoints require `role=ADMIN`

#### Brands

- `GET /admin/brands` - List all brands
- `POST /admin/brands` - Create brand
- `GET /admin/brands/{id}` - Get brand details
- `PUT /admin/brands/{id}` - Update brand
- `DELETE /admin/brands/{id}` - Delete brand

#### Campaigns

- `GET /admin/campaigns` - List all campaigns
- `POST /admin/campaigns` - Create campaign
- `GET /admin/campaigns/{id}` - Get campaign details
- `PUT /admin/campaigns/{id}` - Update campaign
- `DELETE /admin/campaigns/{id}` - Delete campaign

#### Products

- `GET /admin/products` - List all products
- `POST /admin/products` - Create product
- `GET /admin/products/{id}` - Get product details
- `PUT /admin/products/{id}` - Update product
- `DELETE /admin/products/{id}` - Delete product

#### Orders

- `GET /admin/orders` - List all orders
- `GET /admin/orders/statistics` - Get order statistics
- `GET /admin/orders/{id}` - Get order details
- `PUT /admin/orders/{id}/status` - Update order status
- `PUT /admin/orders/{id}/payment-status` - Update payment status

## API Response Format

### Success Response

```json
{
  "success": true,
  "message": "Optional message",
  "data": {
    ...
  }
}
```

### Error Response

```json
{
  "success": false,
  "message": "Error message"
}
```

### Pagination Response

```json
{
  "success": true,
  "data": {
    "products": [...],
    "pagination": {
      "total": 100,
      "per_page": 20,
      "current_page": 1,
      "last_page": 5,
      "from": 1,
      "to": 20
    }
  }
}
```

## Database Schema

### Tables

- `users` - User accounts with Firebase UID
- `brands` - Product brands
- `categories` - Product categories (hierarchical)
- `campaigns` - Private sales campaigns
- `products` - Products with pricing
- `product_variants` - Product variants (size, color, stock)
- `orders` - Customer orders
- `order_items` - Order line items
- `cart_items` - Shopping cart items

## Security

- Firebase token validation on every request
- Role-based access control (USER/ADMIN)
- Input validation on all endpoints
- Rate limiting enabled
- CORS configuration
- SQL injection protection via Eloquent ORM

## Development

```bash
# Run development server
php artisan serve

# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Create new migration
php artisan make:migration create_table_name

# Create new model
php artisan make:model ModelName

# Create new controller
php artisan make:controller ControllerName

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

## Testing

```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter TestName
```

## Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Set up proper server (Nginx/Apache)
6. Configure SSL certificate
7. Set up database backups
8. Configure monitoring

## Integration with Flutter App

1. **Get Firebase ID Token** from Firebase Auth in Flutter app
2. **Send token** in Authorization header: `Bearer TOKEN`
3. **Handle responses** - All responses use consistent JSON format
4. **Error handling** - Check `success` field in response

### Example Flutter Integration

```dart
final token = await FirebaseAuth.instance.currentUser?.getIdToken();
final response = await http.get(
  Uri.parse('https://api.prive.com/api/v1/campaigns'),
  headers: {
    'Authorization': 'Bearer $token',
    'Content-Type': 'application/json',
  },
);

if (response.statusCode == 200) {
  final data = json.decode(response.body);
  if (data['success']) {
    // Handle success
    final campaigns = data['data']['campaigns'];
  }
}
```

## License

Proprietary - Fennacs

## Support

For support, contact: support@fennacs.com
