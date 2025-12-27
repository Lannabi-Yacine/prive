# Quick Start Guide - Privé by Fennacs

## Get Started in 5 Minutes

### Step 1: Start Laravel Backend (Terminal 1)

```bash
cd backend

# Install dependencies (first time only)
composer install

# Configure environment (first time only)
cp .env.example .env
php artisan key:generate

# Configure database and Firebase credentials in .env
# Then run migrations (first time only)
php artisan migrate

# Start server
php artisan serve
```

**Server running at:** `http://127.0.0.1:8000`

---

### Step 2: Configure Flutter App

**For Android Emulator:**
Already configured! No changes needed.

**For iOS Simulator:**
Edit `lib/core/config/api_config.dart`:
```dart
static const String baseUrl = 'http://127.0.0.1:8000/api/v1';
```

**For Physical Device:**
Edit `lib/core/config/api_config.dart`:
```dart
static const String baseUrl = 'http://YOUR_COMPUTER_IP:8000/api/v1';
// Example: 'http://192.168.1.100:8000/api/v1'
```

---

### Step 3: Run Flutter App (Terminal 2)

```bash
# Get dependencies (first time only)
flutter pub get

# Run app
flutter run
```

---

### Step 4: Test the Integration

1. **Login** - Use Firebase authentication
2. **Sales Screen** - Should show real campaigns from API
3. **Product Details** - Click on any product
4. **Add to Cart** - Add items (syncs with backend)

---

## Troubleshooting

### "Connection Refused"

**Problem:** Flutter can't reach Laravel backend

**Solution:**
- Ensure Laravel server is running: `php artisan serve`
- Check API base URL in `lib/core/config/api_config.dart`
- Android Emulator must use `10.0.2.2` not `localhost`

### "401 Unauthorized"

**Problem:** Firebase token not valid

**Solution:**
- Make sure you're logged in via Firebase
- Check backend Firebase credentials in `.env`
- Verify `storage/app/firebase-credentials.json` exists

### "Empty Data"

**Problem:** Database is empty

**Solution:**
```bash
cd backend
php artisan migrate:fresh
# Create admin user in database
# Add sample brands, campaigns, products
```

---

## Quick Commands

### Backend

```bash
# Start server
php artisan serve

# Run migrations
php artisan migrate

# Reset database
php artisan migrate:fresh

# View logs
tail -f storage/logs/laravel.log
```

### Flutter

```bash
# Run app
flutter run

# Clean build
flutter clean && flutter pub get

# Check for issues
flutter doctor
```

---

## Project Structure

```
project/
├── backend/              # Laravel REST API
│   ├── app/
│   │   ├── Models/      # Eloquent models
│   │   ├── Services/    # Business logic
│   │   └── Http/        # Controllers & Middleware
│   ├── routes/api.php   # API routes
│   └── README.md        # Backend docs
│
├── lib/                 # Flutter app
│   ├── core/
│   │   ├── config/      # API config
│   │   └── network/     # API client
│   └── features/        # Feature modules
│
└── docs/
    ├── LARAVEL_BACKEND_SUMMARY.md
    ├── FLUTTER_API_INTEGRATION.md
    └── QUICK_START.md (this file)
```

---

## API Endpoints

### Campaigns
- `GET /api/v1/campaigns` - Active campaigns
- `GET /api/v1/campaigns/special` - Special campaigns

### Products
- `GET /api/v1/products` - All products
- `GET /api/v1/products/{id}` - Product details

### Cart
- `GET /api/v1/cart` - User cart
- `POST /api/v1/cart/add` - Add to cart

**All endpoints require Firebase authentication token!**

---

## Documentation

📚 **Full Documentation:**
- `backend/README.md` - Laravel backend overview
- `backend/API_DOCUMENTATION.md` - Complete API reference
- `backend/SETUP_GUIDE.md` - Detailed setup instructions
- `FLUTTER_API_INTEGRATION.md` - Flutter integration details
- `LARAVEL_BACKEND_SUMMARY.md` - What was built

🧪 **Testing:**
- Import `backend/POSTMAN_COLLECTION.json` into Postman
- Test all endpoints with Firebase token

---

## Need Help?

1. **Check logs:**
   - Flutter: Console output
   - Laravel: `backend/storage/logs/laravel.log`

2. **Verify services:**
   - Laravel: `curl http://localhost:8000/api/v1/campaigns`
   - Firebase: Check Firebase Console

3. **Review docs:**
   - Read `FLUTTER_API_INTEGRATION.md` for details
   - Check `backend/API_DOCUMENTATION.md` for API reference

---

## Summary

✅ Laravel backend with Firebase auth
✅ Flutter app connected to real API
✅ Clean architecture maintained
✅ Comprehensive documentation
✅ Ready for development

**You're all set! Start building amazing features!** 🚀
