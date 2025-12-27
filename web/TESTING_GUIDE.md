# PRIVÉ by FENNACS - Complete Shopping Flow Testing Guide

## 🎯 Overview

This guide covers testing the complete e-commerce shopping flow from registration to order completion, including all Phase W4 advanced features.

---

## ✅ Pre-Testing Checklist

### Backend Requirements
- [ ] Laravel backend is running (default: `http://localhost:8000`)
- [ ] Database is migrated and seeded
- [ ] Firebase Admin SDK is configured
- [ ] CORS is enabled for frontend origin

### Frontend Requirements
- [ ] `.env.local` file is configured with:
  - `NEXT_PUBLIC_API_URL` (backend URL)
  - `NEXT_PUBLIC_FIREBASE_*` (Firebase config)
- [ ] Dependencies installed (`npm install`)
- [ ] Development server running (`npm run dev`)

---

## 🧪 Complete Shopping Flow Test

### Phase 1: Authentication & Account Setup

#### Test 1.1: User Registration
1. Navigate to `/register`
2. Enter valid credentials:
   - Email: test@example.com
   - Password: Password123!
   - Display Name: Test User
3. Click "Sign Up"
4. **Expected:** Redirect to `/home` with successful authentication
5. **Verify:** User appears in Firebase Authentication
6. **Verify:** User synced to backend database

#### Test 1.2: User Login
1. Sign out if logged in
2. Navigate to `/login`
3. Enter credentials from Test 1.1
4. Click "Sign In"
5. **Expected:** Redirect to `/home`
6. **Verify:** User data loads correctly
7. **Verify:** Navigation shows user-specific options

#### Test 1.3: Password Reset
1. Sign out if logged in
2. Navigate to `/forgot-password`
3. Enter registered email
4. Click "Send Reset Link"
5. **Expected:** Success message appears
6. **Verify:** Email received (check Firebase Console if needed)

#### Test 1.4: Google Sign-In
1. Sign out if logged in
2. Navigate to `/login`
3. Click "Sign in with Google"
4. Complete Google OAuth flow
5. **Expected:** Redirect to `/home`
6. **Verify:** User synced to backend

---

### Phase 2: Profile Management (Phase W4)

#### Test 2.1: View Profile
1. Login as test user
2. Navigate to `/profile`
3. **Verify:** Display name shown correctly
4. **Verify:** Email shown correctly
5. **Verify:** Phone number shown (or "Not set")
6. **Verify:** Role shown (USER)
7. **Verify:** Account status shown (Active)
8. **Verify:** Member since date shown

#### Test 2.2: Edit Profile
1. From profile page, click "Edit Profile"
2. Navigate to `/profile/edit`
3. Change display name to "Updated Test User"
4. Add phone number: "+1234567890"
5. Click "Save Changes"
6. **Expected:** Success message appears
7. **Expected:** Redirect to `/profile` after 1.5s
8. **Verify:** Changes reflected in profile page
9. **Verify:** Changes synced to backend

#### Test 2.3: Profile Validation
1. Navigate to `/profile/edit`
2. Clear display name field
3. Try to save
4. **Expected:** Error message "Display name is required"
5. Enter invalid phone number (e.g., "abc123")
6. **Expected:** Error message "Invalid phone number format"
7. Enter valid data and save
8. **Expected:** Success

---

### Phase 3: Browse & Discover

#### Test 3.1: View Campaigns
1. Navigate to `/campaigns` or `/home`
2. **Verify:** Active campaigns displayed with:
   - Campaign title
   - Description
   - Banner image
   - Countdown timer (if not ended)
   - "Shop Now" button
3. Click "Shop Now" on a campaign
4. **Expected:** Navigate to `/sales/[id]`
5. **Verify:** Campaign products displayed

#### Test 3.2: Campaign Details
1. On campaign detail page (`/sales/[id]`):
2. **Verify:** Campaign banner shown
3. **Verify:** Countdown timer active
4. **Verify:** Product grid displayed
5. **Verify:** Each product shows:
   - Image
   - Name
   - Brand
   - Original price (strikethrough)
   - Discounted price
   - Discount percentage
   - "Add to Cart" button

#### Test 3.3: Browse All Products
1. Navigate to `/products`
2. **Verify:** Product catalog displayed
3. **Verify:** Search bar visible
4. **Verify:** Filter options available:
   - Brands
   - Categories
   - Price range
   - Sort options

#### Test 3.4: Search Products
1. On products page, enter search term (e.g., "shirt")
2. **Expected:** Results filtered in real-time
3. **Verify:** Only matching products shown
4. Clear search
5. **Expected:** All products return

#### Test 3.5: Filter Products
1. Select a brand filter
2. **Expected:** Products filtered by brand
3. Select a category filter
4. **Expected:** Products further filtered
5. Adjust price range
6. **Expected:** Products within range shown
7. Click "Clear Filters"
8. **Expected:** All filters reset

---

### Phase 4: Product Details & Reviews (Phase W4)

#### Test 4.1: View Product Details
1. Click on any product card
2. Navigate to `/products/[slug]`
3. **Verify:** Product information shown:
   - Image gallery
   - Product name
   - Brand name
   - Description
   - Features
   - Price (original and discounted)
   - Stock status
   - Variants (size/color)
   - Reviews section (new in W4)

#### Test 4.2: Product Reviews Display
1. On product detail page, scroll to reviews section
2. **Verify:** Reviews section displays:
   - Average rating (e.g., 4.2)
   - Star rating visual (filled stars)
   - Total review count
   - Individual reviews with:
     - User name
     - Star rating
     - Review date
     - Review comment
3. If no reviews:
   - **Verify:** Empty state message shown

#### Test 4.3: Product Variants
1. On product with variants:
2. Select different size
3. **Verify:** Selected variant highlighted
4. Select different color
5. **Verify:** Selected variant highlighted
6. **Verify:** Stock status updates

---

### Phase 5: Wishlist (Phase W4)

#### Test 5.1: Add to Wishlist
1. On product detail page
2. Click "Add to Wishlist" button (if implemented on product page)
3. **Expected:** Success message
4. **Verify:** Product added to wishlist database
5. Navigate to `/wishlist`
6. **Verify:** Product appears in wishlist

#### Test 5.2: View Wishlist
1. Navigate to `/wishlist` via heart icon in header
2. **Verify:** All saved products displayed in grid
3. **Verify:** Each product shows:
   - Product image
   - Product name
   - Brand name
   - Price (with discount if applicable)
   - "Add to Cart" button
   - "Remove" button (trash icon)
4. **Verify:** SALE badge on campaign products

#### Test 5.3: Add to Cart from Wishlist
1. On wishlist page
2. Click "Add to Cart" on a product
3. **Expected:** "Added to cart!" alert
4. **Verify:** Cart badge increments
5. Navigate to `/cart`
6. **Verify:** Product in cart

#### Test 5.4: Remove from Wishlist
1. On wishlist page
2. Click trash icon on a product
3. **Expected:** Confirmation dialog
4. Confirm removal
5. **Expected:** Product removed from grid
6. **Verify:** Product removed from database

#### Test 5.5: Empty Wishlist State
1. Remove all items from wishlist
2. **Verify:** Empty state displayed with:
   - Heart icon
   - "Your wishlist is empty" message
   - "Browse Products" button
3. Click "Browse Products"
4. **Expected:** Navigate to `/products`

---

### Phase 6: Shopping Cart

#### Test 6.1: Add to Cart
1. On product detail page
2. Select quantity (e.g., 2)
3. Select variant if available
4. Click "Add to Cart"
5. **Expected:** Success message
6. **Verify:** Cart badge shows item count
7. Navigate to `/cart`
8. **Verify:** Product in cart with correct quantity

#### Test 6.2: Cart Management
1. On cart page (`/cart`)
2. **Verify:** Cart items displayed with:
   - Product image
   - Name
   - Brand
   - Price
   - Quantity selector
   - Subtotal
   - Remove button
3. Increase quantity using + button
4. **Expected:** Quantity updates
5. **Expected:** Subtotal recalculates
6. **Expected:** Total updates
7. Decrease quantity using - button
8. **Expected:** Same updates occur

#### Test 6.3: Remove from Cart
1. Click "Remove" on an item
2. **Expected:** Item removed immediately
3. **Expected:** Cart totals recalculate
4. **Verify:** Cart badge decrements

#### Test 6.4: Cart Summary
1. With items in cart
2. **Verify:** Summary shows:
   - Subtotal
   - Shipping (if applicable)
   - Total
3. **Verify:** "Proceed to Checkout" button visible
4. **Verify:** "Continue Shopping" link visible

#### Test 6.5: Empty Cart State
1. Remove all items from cart
2. **Verify:** Empty state displayed:
   - Shopping bag icon
   - "Your cart is empty" message
   - "Browse Products" button
3. Click "Browse Products"
4. **Expected:** Navigate to products page

---

### Phase 7: Checkout Flow

#### Test 7.1: Checkout Form
1. Add items to cart
2. Click "Proceed to Checkout"
3. Navigate to `/checkout`
4. **Verify:** Form fields:
   - Full Name (pre-filled from profile)
   - Email (pre-filled, disabled)
   - Phone Number (required)
   - Shipping Address (required)
   - City (required)
   - Payment Method selection
5. **Verify:** Order summary sidebar:
   - Cart items
   - Quantities
   - Prices
   - Total

#### Test 7.2: Checkout Validation
1. Try to submit empty form
2. **Expected:** Validation errors shown:
   - "Phone number is required"
   - "Shipping address is required"
   - "City is required"
3. Enter invalid phone (e.g., "123")
4. **Expected:** "Phone number must be at least 10 characters"
5. Fill all fields correctly
6. **Expected:** No validation errors

#### Test 7.3: Payment Method Selection
1. Select "Cash on Delivery (COD)"
2. **Verify:** Selected option highlighted
3. Select "Credit Card" (if available)
4. **Verify:** Selected option highlighted
5. **Verify:** Only one option selected at a time

#### Test 7.4: Place Order
1. Fill all required fields correctly
2. Select payment method (COD)
3. Click "Place Order"
4. **Expected:** Loading state shown
5. **Expected:** Success redirect to order confirmation
6. **Verify:** Order created in database
7. **Verify:** Cart emptied
8. **Verify:** Cart badge shows 0

---

### Phase 8: Order Management

#### Test 8.1: View Orders List
1. Navigate to `/orders`
2. **Verify:** Orders displayed with:
   - Order number
   - Date placed
   - Status badge (color-coded)
   - Total amount
   - Item count
   - Shipping address
   - Phone number
   - Payment method
   - Payment status
   - "View Details" link
3. **Verify:** Most recent orders first

#### Test 8.2: Order Search (Phase W4)
1. On orders page
2. Enter order number in search box
3. **Expected:** Results filter in real-time
4. **Verify:** Only matching orders shown
5. Enter shipping address
6. **Expected:** Orders with matching address shown
7. Enter city
8. **Expected:** Orders from that city shown
9. Clear search
10. **Expected:** All orders return

#### Test 8.3: Order Status Filter (Phase W4)
1. On orders page
2. Select "Pending" from status filter
3. **Expected:** Only pending orders shown
4. **Verify:** Results counter updated
5. Select "Delivered"
6. **Expected:** Only delivered orders shown
7. Select "All Orders"
8. **Expected:** All orders return

#### Test 8.4: Combined Search and Filter (Phase W4)
1. Enter search term (e.g., city name)
2. Select status filter (e.g., "Shipped")
3. **Verify:** Orders matching BOTH criteria shown
4. **Verify:** Results counter accurate
5. Click "Clear Filters"
6. **Expected:** Search and filter both reset
7. **Expected:** All orders shown

#### Test 8.5: Order Details
1. Click "View Details" on an order
2. Navigate to `/orders/[id]`
3. **Verify:** Order details shown:
   - Order number
   - Status badge
   - Date placed
   - Payment information
   - Shipping information
   - Order items with:
     - Product image
     - Name
     - Quantity
     - Price
     - Subtotal
   - Order summary:
     - Subtotal
     - Shipping
     - Total
4. **Verify:** Order timeline/status history (if implemented)

#### Test 8.6: Empty Orders State
1. With new account (no orders)
2. Navigate to `/orders`
3. **Verify:** Empty state displayed:
   - Clipboard icon
   - "No orders yet" message
   - "Start shopping" message
   - "Browse Products" button

---

### Phase 9: Admin Dashboard (Phase W4)

#### Test 9.1: Admin Access Control
1. Login as regular user (role: USER)
2. Navigate to `/admin`
3. **Expected:** Redirect to `/home` (access denied)
4. Sign out
5. Login as admin user (role: ADMIN)
6. Navigate to `/admin`
7. **Expected:** Admin dashboard loads

#### Test 9.2: Admin Dashboard Overview
1. As admin user on `/admin`
2. **Verify:** Layout components:
   - Sidebar navigation (left)
   - Main content area (right)
   - "PRIVÉ ADMIN" branding
3. **Verify:** Sidebar menu items:
   - Dashboard (active/highlighted)
   - Products
   - Orders
   - Campaigns
   - Analytics
   - Back to Store
4. **Verify:** Dashboard stats cards:
   - Total Orders (blue)
   - Pending Orders (yellow)
   - Total Products (green)
   - Active Campaigns (purple)
5. **Verify:** Quick Actions section
6. **Verify:** System Status section

#### Test 9.3: Admin Navigation
1. Click "Products" in sidebar
2. **Expected:** Navigate to `/admin/products`
3. **Verify:** Product management page displayed
4. Click "Orders" in sidebar
5. **Expected:** Navigate to `/admin/orders`
6. **Verify:** Order management page displayed
7. Click "Campaigns" in sidebar
8. **Expected:** Navigate to `/admin/campaigns`
9. Click "Analytics" in sidebar
10. **Expected:** Navigate to `/admin/analytics`
11. Click "Dashboard" in sidebar
12. **Expected:** Return to `/admin`

#### Test 9.4: Admin Quick Actions
1. On admin dashboard
2. Click "Manage Products" quick action
3. **Expected:** Navigate to `/admin/products`
4. Return to dashboard
5. Click "View Orders"
6. **Expected:** Navigate to `/admin/orders`
7. Return to dashboard
8. Click "Manage Campaigns"
9. **Expected:** Navigate to `/admin/campaigns`

#### Test 9.5: Back to Store
1. From any admin page
2. Click "Back to Store" in sidebar
3. **Expected:** Navigate to `/home`
4. **Verify:** Regular user view
5. Navigate back to `/admin`
6. **Verify:** Admin view restored

---

## 🎨 UI/UX Testing

### Visual Testing
- [ ] All pages render correctly
- [ ] Images load properly
- [ ] No layout shifts
- [ ] Proper spacing and alignment
- [ ] Consistent colors and fonts
- [ ] Status badges color-coded correctly

### Responsive Testing

#### Mobile (320px - 767px)
- [ ] Navigate to each page on mobile
- [ ] Verify layout adapts properly
- [ ] Verify buttons are touchable
- [ ] Verify text is readable
- [ ] Verify forms are usable
- [ ] Verify admin sidebar collapses/toggles

#### Tablet (768px - 1023px)
- [ ] Test on tablet viewport
- [ ] Verify grid layouts (2-3 columns)
- [ ] Verify navigation usable
- [ ] Verify admin sidebar visible

#### Desktop (1024px+)
- [ ] Test on desktop viewport
- [ ] Verify full layouts
- [ ] Verify hover effects work
- [ ] Verify admin sidebar always visible

### Interaction Testing
- [ ] All buttons respond to clicks
- [ ] All links navigate correctly
- [ ] Forms submit properly
- [ ] Loading states show during async operations
- [ ] Error messages clear and helpful
- [ ] Success messages show when appropriate

---

## 🔄 Integration Testing

### Frontend-Backend Integration
- [ ] Authentication syncs between Firebase and backend
- [ ] User data loads from backend
- [ ] Products load from backend API
- [ ] Cart operations persist
- [ ] Orders create successfully
- [ ] Profile updates sync
- [ ] Wishlist operations work
- [ ] Reviews load correctly

### State Management
- [ ] User state persists across page navigation
- [ ] Cart badge updates correctly
- [ ] Auth state updates on login/logout
- [ ] Data refreshes when expected

### API Error Handling
- [ ] 401 errors handled (redirect to login)
- [ ] 403 errors handled (access denied)
- [ ] 404 errors handled (not found)
- [ ] 500 errors handled (server error)
- [ ] Network errors handled (offline)

---

## 🐛 Edge Cases & Error Scenarios

### Authentication Edge Cases
1. **Expired Token:**
   - Wait for token to expire
   - Try to make API call
   - **Expected:** Redirect to login

2. **Invalid Credentials:**
   - Try to login with wrong password
   - **Expected:** Error message shown

3. **Duplicate Registration:**
   - Try to register with existing email
   - **Expected:** Error message shown

### Cart Edge Cases
1. **Out of Stock:**
   - Try to add out-of-stock product
   - **Expected:** Error message or disabled button

2. **Quantity Limits:**
   - Try to add excessive quantity
   - **Expected:** Limited to max stock

3. **Concurrent Cart Updates:**
   - Update cart in two tabs simultaneously
   - **Expected:** Sync resolves correctly

### Order Edge Cases
1. **Empty Cart Checkout:**
   - Navigate to `/checkout` with empty cart
   - **Expected:** Redirect to cart

2. **Payment Failure:**
   - Simulate payment failure
   - **Expected:** Error message, order not created

3. **Network Failure During Checkout:**
   - Disconnect network mid-checkout
   - **Expected:** Error message, retry option

### Wishlist Edge Cases
1. **Add Duplicate:**
   - Try to add same product twice
   - **Expected:** Already in wishlist message

2. **Product Deleted:**
   - Product in wishlist gets deleted
   - **Expected:** Handle gracefully

### Admin Edge Cases
1. **Role Change:**
   - User role changes from ADMIN to USER
   - **Expected:** Lose admin access

2. **Concurrent Admin Actions:**
   - Two admins edit same resource
   - **Expected:** Last write wins or conflict resolution

---

## 📊 Performance Testing

### Load Time
- [ ] Home page loads in < 3s
- [ ] Product listing loads in < 3s
- [ ] Cart loads in < 2s
- [ ] Checkout loads in < 2s
- [ ] Images lazy load

### Bundle Size
- [ ] Check bundle analyzer
- [ ] Verify code splitting working
- [ ] Verify lazy loading implemented

### API Performance
- [ ] API calls complete in < 2s
- [ ] Debounce implemented for search
- [ ] Throttle implemented where needed

---

## ✅ Testing Completion Checklist

### Phase W1 - Authentication
- [ ] Registration works
- [ ] Login works
- [ ] Logout works
- [ ] Password reset works
- [ ] Google sign-in works
- [ ] Protected routes work

### Phase W2 - Campaigns & Products
- [ ] Campaigns display correctly
- [ ] Products display correctly
- [ ] Search works
- [ ] Filters work
- [ ] Product details work

### Phase W3 - Cart & Checkout
- [ ] Add to cart works
- [ ] Cart management works
- [ ] Checkout form works
- [ ] Order placement works
- [ ] Order history works

### Phase W4 - Advanced Features
- [ ] Profile editing works
- [ ] Address API ready
- [ ] Order search works
- [ ] Order filters work
- [ ] Wishlist works
- [ ] Reviews display works
- [ ] Admin dashboard works
- [ ] Admin access control works

---

## 🎯 Success Criteria

A successful test run should demonstrate:

✅ **Functionality:** All features work as expected
✅ **User Experience:** Smooth, intuitive flow
✅ **Performance:** Fast load times, responsive
✅ **Reliability:** Handles errors gracefully
✅ **Security:** Protected routes, role-based access
✅ **Design:** Consistent, professional appearance
✅ **Mobile:** Works on all devices
✅ **Integration:** Frontend and backend in sync

---

## 🚨 Common Issues & Troubleshooting

### Issue: "Network Error" on API calls
**Solution:** Check backend is running and CORS is configured

### Issue: User not syncing to backend
**Solution:** Verify Firebase token is valid and backend Auth middleware working

### Issue: Cart not persisting
**Solution:** Check localStorage and API endpoints

### Issue: Admin access denied
**Solution:** Verify user role is set to 'ADMIN' in database

### Issue: Images not loading
**Solution:** Check image URLs and CORS settings

### Issue: Redirect loops
**Solution:** Check protected route logic and auth state

---

## 📝 Test Report Template

After testing, document results:

```markdown
# Test Report - [Date]

## Environment
- Frontend: [URL]
- Backend: [URL]
- Browser: [Name & Version]
- Device: [Desktop/Mobile/Tablet]

## Test Results
- Total Tests: XX
- Passed: XX
- Failed: XX
- Blocked: XX

## Failed Tests
1. [Test Name]
   - Expected: [Expected result]
   - Actual: [Actual result]
   - Steps to reproduce: [Steps]

## Blockers
1. [Blocker description]

## Recommendations
1. [Recommendation]

## Sign-off
Tested by: [Name]
Date: [Date]
Status: [Pass/Fail]
```

---

## 🎉 Complete Flow Summary

**The Perfect User Journey:**

1. **Register** → Create account
2. **Browse** → Discover products via campaigns
3. **Save** → Add favorites to wishlist
4. **Cart** → Add products to cart
5. **Checkout** → Complete order
6. **Track** → View order status with search/filters
7. **Manage** → Edit profile, view history
8. **Review** → Read product reviews (view only for now)
9. **Admin** → Manage platform (ADMIN users only)

**Total Duration:** ~30-45 minutes for complete test
**Pages Tested:** 22 pages
**Features Tested:** 50+ features
**User Flows:** 9 major flows

---

**Testing Status:** Ready to begin! 🚀
