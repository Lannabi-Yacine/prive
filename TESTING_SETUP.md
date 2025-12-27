# PRIVÉ by FENNACS - Testing Setup Guide

## 🚀 Access URLs

### Web Application (Customer Portal)
```
URL: http://localhost:3000
```

### Backend API
```
URL: http://localhost:8000
API Base: http://localhost:8000/api/v1
```

### Flutter Mobile App
```
Development: Connected device or emulator
API URL: http://10.0.2.2:8000/api/v1 (Android Emulator)
API URL: http://localhost:8000/api/v1 (iOS Simulator)
API URL: http://<YOUR_LOCAL_IP>:8000/api/v1 (Physical Device)
```

---

## 👥 Test Users & Credentials

### Important: No Pre-seeded Users

The application uses **Firebase Authentication** and does NOT have pre-seeded users. You need to create accounts during testing.

### Creating Test Accounts

#### 1. Regular User Account (Customer)
```
1. Go to: http://localhost:3000/register
2. Create account with:
   Email: tester@example.com
   Password: TestUser123!
   Display Name: Test User

3. This will:
   ✅ Create Firebase user
   ✅ Auto-sync to backend database
   ✅ Set role: USER (default)
   ✅ Grant access to customer features
```

#### 2. Admin User Account (Dashboard Access)

**Option A: Register and Manually Promote**
```sql
-- 1. First, register normally via web (as above)
-- 2. Then connect to database and run:

-- Find your user ID
SELECT id, email, role FROM users WHERE email = 'admin@example.com';

-- Promote to admin
UPDATE users SET role = 'ADMIN' WHERE email = 'admin@example.com';
```

**Option B: Quick Database Insert**
```sql
-- This creates a backend record only
-- You still need to create the Firebase user by registering first
-- Then update the firebase_uid

-- 1. Register at http://localhost:3000/register with admin@example.com
-- 2. Check Firebase Console for the UID
-- 3. Run:
UPDATE users
SET role = 'ADMIN'
WHERE email = 'admin@example.com';
```

### Recommended Test Accounts

Create these accounts for comprehensive testing:

| Email | Password | Role | Purpose |
|-------|----------|------|---------|
| customer1@test.com | Test123! | USER | Regular shopping |
| customer2@test.com | Test123! | USER | Multi-user testing |
| admin@test.com | Admin123! | ADMIN | Admin dashboard testing |

---

## 💳 Payment Configuration

### Current Payment Methods

#### ✅ Cash on Delivery (COD)
```
Status: ACTIVE & WORKING
Mode: Production-ready (no test mode needed)
Configuration: None required

How it works:
1. Customer selects "Cash on Delivery" at checkout
2. Order created with payment_status: "PENDING"
3. Order status: "PENDING"
4. Payment collected upon delivery
5. Admin manually updates payment_status to "PAID" after collection
```

#### ❌ Online Payment (Stripe/PayPal)
```
Status: NOT IMPLEMENTED
Mode: N/A

Note: Only COD is currently available
Future integration would require:
- Payment gateway setup
- API keys configuration
- Test mode environment
```

### Payment Testing Checklist

**Test COD Flow:**
```
✅ Select Cash on Delivery at checkout
✅ Complete order placement
✅ Verify order created with payment_status = "PENDING"
✅ Verify order shows "Cash on Delivery" in details
✅ Admin can view order in dashboard
✅ (Optional) Admin can update payment status to "PAID"
```

---

## 🔧 Environment Setup

### Backend Setup (.env)

**Required Environment Variables:**
```env
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=prive_fennacs
DB_USERNAME=postgres
DB_PASSWORD=your_password

# Firebase Admin SDK
FIREBASE_PROJECT_ID=your-project-id
FIREBASE_CREDENTIALS=/path/to/serviceAccountKey.json

# CORS (for web access)
CORS_ALLOWED_ORIGINS=http://localhost:3000
```

### Frontend Setup (.env.local)

**Required Environment Variables:**
```env
# Backend API
NEXT_PUBLIC_API_BASE_URL=http://localhost:8000/api/v1

# Firebase Web Config
NEXT_PUBLIC_FIREBASE_API_KEY=your_api_key
NEXT_PUBLIC_FIREBASE_AUTH_DOMAIN=your-project.firebaseapp.com
NEXT_PUBLIC_FIREBASE_PROJECT_ID=your-project-id
NEXT_PUBLIC_FIREBASE_STORAGE_BUCKET=your-project.appspot.com
NEXT_PUBLIC_FIREBASE_MESSAGING_SENDER_ID=your_sender_id
NEXT_PUBLIC_FIREBASE_APP_ID=your_app_id
```

### Flutter Setup

**File:** `lib/core/config/api_config.dart`
```dart
static const String baseUrl = 'http://10.0.2.2:8000/api/v1'; // Android Emulator
// or
static const String baseUrl = 'http://localhost:8000/api/v1'; // iOS Simulator
// or
static const String baseUrl = 'http://192.168.1.XXX:8000/api/v1'; // Physical Device
```

---

## 🚦 Starting the Application

### 1. Start Backend (Laravel)
```bash
cd backend

# Install dependencies (first time only)
composer install

# Setup environment (first time only)
cp .env.example .env
php artisan key:generate

# Run migrations (first time only)
php artisan migrate

# Start server
php artisan serve
# Backend running at: http://localhost:8000
```

### 2. Start Frontend (Next.js)
```bash
cd web

# Install dependencies (first time only)
npm install

# Setup environment (first time only)
cp .env.example .env.local
# Then edit .env.local with your Firebase config

# Start development server
npm run dev
# Frontend running at: http://localhost:3000
```

### 3. Start Flutter App
```bash
cd ../  # Project root

# Get dependencies (first time only)
flutter pub get

# Run on connected device/emulator
flutter run

# Or for specific device
flutter devices  # List devices
flutter run -d <device-id>
```

---

## 🧪 Testing Checklist

### Phase 1: Initial Setup ✅
- [ ] Backend server running
- [ ] Frontend server running
- [ ] Database connected
- [ ] Firebase configured
- [ ] Can access http://localhost:3000
- [ ] Can access http://localhost:8000/api/v1 (should return 404, that's ok)

### Phase 2: User Creation ✅
- [ ] Register regular user account
- [ ] Login with regular user
- [ ] User appears in database
- [ ] Firebase user created
- [ ] Backend user synced

### Phase 3: Admin Setup ✅
- [ ] Register admin account
- [ ] Update role to ADMIN in database
- [ ] Login as admin
- [ ] Can access /admin dashboard
- [ ] Regular user CANNOT access /admin

### Phase 4: Core Shopping Flow ✅
- [ ] Browse campaigns
- [ ] View products
- [ ] Search products
- [ ] Add to cart
- [ ] Update cart quantities
- [ ] Proceed to checkout
- [ ] Fill shipping information
- [ ] Select "Cash on Delivery"
- [ ] Place order successfully
- [ ] Order appears in orders list
- [ ] Order details are correct

### Phase 5: Advanced Features (Phase W4) ✅
- [ ] Edit profile (name, phone)
- [ ] Search orders by order number
- [ ] Filter orders by status
- [ ] View wishlist page
- [ ] See product reviews
- [ ] Admin dashboard accessible (admin only)
- [ ] Admin can navigate sections

### Phase 6: Mobile App (Flutter) ✅
- [ ] App launches successfully
- [ ] Login with web credentials
- [ ] Browse products
- [ ] Add to cart
- [ ] Place order
- [ ] View orders
- [ ] Push notifications (if configured)

---

## 🐛 Common Issues & Solutions

### Issue: "Network Error" when accessing API
**Solution:**
```bash
# Check backend is running
curl http://localhost:8000/api/v1/campaigns

# Check CORS configuration in backend
# File: backend/config/cors.php
# Should allow: http://localhost:3000
```

### Issue: "Authentication failed"
**Solution:**
1. Check Firebase configuration matches in both frontend and backend
2. Verify Firebase service account JSON is correct
3. Check user exists in both Firebase and database

### Issue: Cannot access admin dashboard
**Solution:**
```sql
-- Verify user role
SELECT id, email, role FROM users WHERE email = 'your@email.com';

-- Update to admin if needed
UPDATE users SET role = 'ADMIN' WHERE email = 'your@email.com';
```

### Issue: Products not loading
**Solution:**
1. Check if database has products seeded
2. Verify backend API is accessible
3. Check browser console for errors

### Issue: Cart not persisting
**Solution:**
1. Verify user is logged in
2. Check backend cart endpoints
3. Check browser console for API errors

### Issue: Flutter app cannot connect
**Solution:**
```dart
// Android Emulator: Use 10.0.2.2
// iOS Simulator: Use localhost
// Physical Device: Use your computer's local IP

// Find your local IP:
// Windows: ipconfig
// Mac/Linux: ifconfig or ip addr

// Update lib/core/config/api_config.dart
static const String baseUrl = 'http://<YOUR_IP>:8000/api/v1';
```

---

## 📊 Database Verification

### Check Database Content

**Products:**
```sql
SELECT COUNT(*) FROM products;
SELECT * FROM products LIMIT 5;
```

**Campaigns:**
```sql
SELECT COUNT(*) FROM campaigns;
SELECT * FROM campaigns WHERE status = 'ACTIVE';
```

**Users:**
```sql
SELECT id, email, role, is_active, created_at FROM users;
```

**Orders:**
```sql
SELECT id, user_id, total_amount, payment_method, status, created_at
FROM orders
ORDER BY created_at DESC
LIMIT 10;
```

---

## 🎯 Test Scenarios Priority

### HIGH PRIORITY (Must Work)
1. ✅ User registration and login
2. ✅ Browse products and campaigns
3. ✅ Add to cart
4. ✅ Checkout with COD
5. ✅ View orders
6. ✅ Admin access control

### MEDIUM PRIORITY (Should Work)
7. ✅ Profile editing
8. ✅ Order search and filters
9. ✅ Product reviews display
10. ✅ Admin dashboard navigation

### LOW PRIORITY (Nice to Have)
11. ⏳ Wishlist (pending backend)
12. ⏳ Address book (pending backend)
13. ⏳ Review creation (pending backend)

---

## 📝 Testing Report Template

After testing, document your findings:

```markdown
# Testing Report - [Date]

## Environment
- Backend: Running ✅ / Issues ❌
- Frontend: Running ✅ / Issues ❌
- Database: Connected ✅ / Issues ❌

## Test Accounts Created
- Regular User: [email]
- Admin User: [email]

## Test Results

### Authentication
- Registration: ✅ Pass / ❌ Fail
- Login: ✅ Pass / ❌ Fail
- Logout: ✅ Pass / ❌ Fail

### Shopping Flow
- Browse Products: ✅ Pass / ❌ Fail
- Add to Cart: ✅ Pass / ❌ Fail
- Checkout: ✅ Pass / ❌ Fail
- Place Order (COD): ✅ Pass / ❌ Fail
- View Orders: ✅ Pass / ❌ Fail

### Phase W4 Features
- Profile Edit: ✅ Pass / ❌ Fail
- Order Search: ✅ Pass / ❌ Fail
- Order Filters: ✅ Pass / ❌ Fail
- Admin Dashboard: ✅ Pass / ❌ Fail

## Issues Found
1. [Issue description]
   - Steps to reproduce
   - Expected behavior
   - Actual behavior
   - Screenshots (if applicable)

## Overall Status
✅ PASS - Ready for production
⚠️ PARTIAL - Minor issues found
❌ FAIL - Major issues found

## Recommendations
1. [Recommendation]
2. [Recommendation]
```

---

## 🎉 Quick Start Testing

**Fastest way to start testing:**

```bash
# Terminal 1: Backend
cd backend && php artisan serve

# Terminal 2: Frontend
cd web && npm run dev

# Browser
open http://localhost:3000

# Steps:
1. Register new account
2. Browse products
3. Add to cart
4. Complete checkout with COD
5. View your order
6. Update account to admin in database
7. Test admin dashboard
```

---

## 📞 Support Information

**Documentation:**
- Full Testing Guide: `TESTING_GUIDE.md`
- Quick Test: `QUICK_TEST_CHECKLIST.md`
- Integration Details: `WEB_INTEGRATION_SUMMARY.md`
- Phase W4 Features: `WEB_PHASE_W4_SUMMARY.md`

**Backend Documentation:**
- API Docs: `backend/API_DOCUMENTATION.md`
- Setup Guide: `backend/SETUP_GUIDE.md`

---

## ✅ Testing Readiness Confirmation

**URLs:** ✅ Confirmed
- Web: http://localhost:3000
- API: http://localhost:8000/api/v1

**Credentials:** ✅ Self-Created
- Register via: http://localhost:3000/register
- Promote to admin via database query

**Payment:** ✅ Confirmed
- Mode: Cash on Delivery (COD)
- Test Mode: Not applicable (COD is production-ready)
- Online Payments: Not implemented

**Database:** ✅ Ready
- PostgreSQL configured
- Migrations ready
- No seeders (create data during testing)

**Status:** 🟢 **READY FOR TESTING**

---

**Good luck with testing! Report all findings and we'll address any issues.** 🚀
