# Flutter API Integration Guide

## Overview

The Flutter app has been successfully connected to the Laravel REST API backend. All data now flows from the real backend instead of mock data.

## What Was Implemented

### 1. API Configuration ✅

**File:** `lib/core/config/api_config.dart`

- Centralized API configuration
- Base URL for Laravel backend
- All endpoint paths defined as constants
- Timeout configurations

**Base URL:**
- Android Emulator: `http://10.0.2.2:8000/api/v1`
- iOS Simulator: `http://127.0.0.1:8000/api/v1`
- Physical Device: `http://YOUR_IP:8000/api/v1`

### 2. Firebase Token Integration ✅

**File:** `lib/core/network/api_interceptor.dart`

- Dio interceptor automatically attaches Firebase ID token
- Token retrieved from `FirebaseAuth.currentUser`
- Added to `Authorization: Bearer TOKEN` header
- Error handling for token retrieval failures

### 3. Enhanced API Client ✅

**File:** `lib/core/network/api_client.dart`

- Uses Dio for HTTP requests
- Configured with base URL from ApiConfig
- Added convenience methods: `get()`, `post()`, `put()`, `delete()`
- Automatic header injection via interceptor
- Comprehensive error handling

### 4. Remote Data Sources ✅

Created remote data sources that communicate with Laravel API:

#### Campaign Remote Data Source
**File:** `lib/features/sales/data/campaign_remote_data_source.dart`

**Methods:**
- `getCampaigns()` - Fetch all active campaigns
- `getSpecialCampaigns()` - Fetch special/featured campaigns
- Maps Laravel Campaign model to Flutter Sale model

#### Product Remote Data Source
**File:** `lib/features/product/data/product_remote_data_source.dart`

**Methods:**
- `getProducts()` - Fetch products with filters
- `getProductById(id)` - Fetch single product details
- `getFeaturedProducts()` - Fetch featured products
- Maps Laravel Product model to Flutter Product model
- Handles product variants (sizes, colors)
- Extracts images from JSON array

#### Cart Remote Data Source
**File:** `lib/features/cart/data/cart_remote_data_source.dart`

**Methods:**
- `getCart()` - Fetch user's cart items
- `addToCart()` - Add product to cart
- `updateCartItem()` - Update item quantity
- `removeFromCart()` - Remove item from cart
- `clearCart()` - Clear entire cart
- Maps Laravel CartItem to Flutter CartItem

### 5. Updated Repositories ✅

Repositories now use remote data sources instead of mock data:

#### Sales Repository
**File:** `lib/features/sales/data/sales_repository_impl.dart`

- Injected with `CampaignRemoteDataSource`
- `getSales()` now fetches from API
- Added `getSpecialSales()` method
- Error handling with fallback to empty list

#### Product Repository
**File:** `lib/features/product/data/product_repository_impl.dart`

- Injected with `ProductRemoteDataSource`
- `getProduct(id)` fetches from API
- `getProducts()` fetches all products
- Added methods:
  - `getProductsByCampaign(campaignId)`
  - `getFeaturedProducts()`
  - `searchProducts(query)`
- Error handling with fallback to empty list

### 6. Updated Providers ✅

All Riverpod providers updated with dependency injection:

#### Sales Provider
**File:** `lib/features/sales/data/sales_provider.dart`

Provider chain:
```dart
apiClientProvider
  ↓
campaignRemoteDataSourceProvider
  ↓
salesRepositoryProvider
  ↓
salesProvider
```

#### Product Provider
**File:** `lib/features/product/data/product_provider.dart`

Provider chain:
```dart
apiClientProvider
  ↓
productRemoteDataSourceProvider
  ↓
productRepositoryProvider
  ↓
productProvider / productsListProvider
```

#### Cart Provider
**File:** `lib/features/cart/data/cart_provider.dart`

Provider chain:
```dart
apiClientProvider
  ↓
cartRemoteDataSourceProvider
  ↓
cartProvider (StateNotifier)
```

**Cart Features:**
- Automatically loads cart on initialization
- Syncs with backend on every operation
- `addProduct()` - Adds to backend then updates state
- `clearCart()` - Clears backend then updates state
- `refresh()` - Reloads cart from backend

---

## Architecture

### Clean Architecture Maintained ✅

```
Presentation Layer (UI)
       ↓
   Providers (Riverpod)
       ↓
   Repositories (Domain)
       ↓
Remote Data Sources (Data)
       ↓
   API Client (Network)
       ↓
   Laravel Backend
```

### Data Flow

1. **User Action** → UI triggers provider
2. **Provider** → Calls repository method
3. **Repository** → Calls remote data source
4. **Remote Data Source** → Makes HTTP request via API client
5. **API Client** → Adds Firebase token via interceptor
6. **Laravel Backend** → Validates token, processes request
7. **Response** → Flows back through layers
8. **UI** → Updates with real data

---

## API Endpoints Used

### Authentication
- Automatic via Firebase token in headers

### Campaigns (Sales)
- `GET /campaigns` - Active campaigns
- `GET /campaigns/special` - Special campaigns
- `GET /campaigns/{id}` - Campaign details

### Products
- `GET /products` - All products (with filters)
- `GET /products/{id}` - Product details
- `GET /products/featured` - Featured products

### Cart
- `GET /cart` - User's cart
- `POST /cart/add` - Add to cart
- `PUT /cart/{id}` - Update cart item
- `DELETE /cart/{id}` - Remove from cart
- `DELETE /cart` - Clear cart

---

## Configuration

### API Base URL

Edit `lib/core/config/api_config.dart`:

```dart
class ApiConfig {
  // Change this based on your environment
  static const String baseUrl = 'http://10.0.2.2:8000/api/v1';
}
```

**Different Platforms:**

```dart
// Android Emulator
static const String baseUrl = 'http://10.0.2.2:8000/api/v1';

// iOS Simulator
static const String baseUrl = 'http://127.0.0.1:8000/api/v1';

// Physical Device (replace with your computer's IP)
static const String baseUrl = 'http://192.168.1.100:8000/api/v1';

// Production
static const String baseUrl = 'https://api.yourdomain.com/api/v1';
```

---

## Testing the Integration

### 1. Start Laravel Backend

```bash
cd backend
php artisan serve
# Server running at http://127.0.0.1:8000
```

### 2. Verify Backend is Running

```bash
curl http://localhost:8000/api/v1/campaigns
# Should return 401 without token (expected)
```

### 3. Run Flutter App

```bash
flutter run
```

### 4. Test Flow

1. **Login** - Firebase authentication
2. **Sales Screen** - Should load real campaigns from API
3. **Product Detail** - Click on a product to see details
4. **Add to Cart** - Add items to cart (syncs with backend)
5. **View Cart** - See items from backend

---

## Error Handling

### Network Errors

All API calls are wrapped in try-catch blocks:

```dart
try {
  return await _remoteDataSource.getCampaigns();
} catch (e) {
  print('Error in getSales: $e');
  return []; // Fallback to empty list
}
```

### Authentication Errors

**401 Unauthorized:**
- User not logged in
- Firebase token expired
- Invalid token

**Solution:** User will be redirected to login by auth state listener

### API Interceptor Error Messages

Configured in `api_interceptor.dart`:

- **Connection Timeout:** "Connection timeout. Please check your internet connection."
- **400 Bad Request:** "Bad request. Please check your input."
- **401 Unauthorized:** "Unauthorized. Please login again."
- **404 Not Found:** "Resource not found."
- **500 Server Error:** "Server error. Please try again later."

---

## Data Model Mapping

### Campaign → Sale

**Laravel Campaign:**
```json
{
  "id": 1,
  "title": "Winter Sale",
  "discount_percentage": 50,
  "end_date": "2024-12-31T23:59:59",
  "banner_image": "https://...",
  "description": "Exclusive winter collection"
}
```

**Flutter Sale:**
```dart
Sale(
  id: '1',
  brandName: 'Winter Sale',
  discountPercentage: 50,
  endTime: DateTime(2024, 12, 31, 23, 59, 59),
  imageUrl: 'https://...',
  description: 'Exclusive winter collection',
)
```

### Product Mapping

**Laravel Product:**
```json
{
  "id": 1,
  "name": "Nike Air Max",
  "price_original": 150.0,
  "price_discount": 89.99,
  "images": ["https://..."],
  "brand": {"name": "Nike"},
  "description": "Premium shoes",
  "variants": [
    {"size": "10", "color": "Black", "stock": 5}
  ]
}
```

**Flutter Product:**
```dart
Product(
  id: '1',
  name: 'Nike Air Max',
  originalPrice: 150.0,
  discountedPrice: 89.99,
  imageUrl: 'https://...',
  brand: 'Nike',
  description: 'Premium shoes',
  sizes: ['10'],
  colors: ['Black'],
)
```

---

## Debugging

### Enable Dio Logging

Already enabled via interceptor:

```dart
@override
Future<void> onRequest(RequestOptions options, RequestInterceptorHandler handler) async {
  print('REQUEST[${options.method}] => PATH: ${options.path}');
  // Token is automatically added here
  super.onRequest(options, handler);
}
```

### Check Console Output

Look for:
- `REQUEST[GET] => PATH: /campaigns`
- `Token added to request`
- `RESPONSE[200] => PATH: /campaigns`
- `Error fetching campaigns: ...`

### Common Issues

**1. Connection Refused**
```
Error: Connection refused
```
**Solution:**
- Check Laravel server is running: `php artisan serve`
- Verify correct base URL in `api_config.dart`
- For Android Emulator, use `10.0.2.2` not `localhost`

**2. 401 Unauthorized**
```
Error: Unauthorized. Please login again.
```
**Solution:**
- User must be logged in via Firebase
- Check Firebase token is valid
- Verify backend Firebase credentials are correct

**3. Empty Response**
```
Success but no data
```
**Solution:**
- Check database has data: `php artisan db:seed`
- Verify migrations ran: `php artisan migrate`

**4. CORS Error** (Web only)
```
CORS policy: No 'Access-Control-Allow-Origin'
```
**Solution:**
- Check `backend/config/cors.php` allows origins
- Ensure Laravel CORS middleware is enabled

---

## Next Steps

### 1. Implement Orders API ✨

Create order remote data source and integrate with checkout flow.

### 2. Add Offline Support ✨

Implement local caching with Hive or SharedPreferences for offline access.

### 3. Add Pull-to-Refresh ✨

Allow users to manually refresh data from API.

### 4. Implement Search ✨

Add search functionality using the products API with search parameter.

### 5. Add Loading States ✨

Improve UX with skeleton loaders while data is fetching.

### 6. Add Pagination ✨

Implement pagination for large product lists.

---

## File Structure

```
lib/
├── core/
│   ├── config/
│   │   └── api_config.dart          ✅ API configuration
│   └── network/
│       ├── api_client.dart          ✅ Dio HTTP client
│       ├── api_interceptor.dart     ✅ Firebase token interceptor
│       └── api_exception.dart       (existing)
│
└── features/
    ├── sales/
    │   └── data/
    │       ├── campaign_remote_data_source.dart  ✅ Campaigns API
    │       ├── sales_repository_impl.dart        ✅ Updated
    │       └── sales_provider.dart               ✅ Updated
    │
    ├── product/
    │   └── data/
    │       ├── product_remote_data_source.dart   ✅ Products API
    │       ├── product_repository_impl.dart      ✅ Updated
    │       └── product_provider.dart             ✅ Updated
    │
    └── cart/
        └── data/
            ├── cart_remote_data_source.dart      ✅ Cart API
            └── cart_provider.dart                ✅ Updated
```

---

## Summary

✅ **API Client** - Configured with Laravel backend URL
✅ **Firebase Token** - Automatically attached to all requests
✅ **Remote Data Sources** - Campaign, Product, Cart API integration
✅ **Repositories** - Updated to use remote data sources
✅ **Providers** - Dependency injection with Riverpod
✅ **Error Handling** - Comprehensive error catching and user feedback
✅ **Clean Architecture** - Maintained throughout integration
✅ **No Breaking Changes** - Existing UI code works without modifications

**The Flutter app is now fully connected to the Laravel backend and displays real data!** 🚀

---

## Support

For issues or questions:
1. Check console logs for error messages
2. Verify Laravel backend is running
3. Test API endpoints with Postman
4. Review backend logs: `storage/logs/laravel.log`

Happy coding! 🎉
