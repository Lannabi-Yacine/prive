# Phase W3 - Shopping Cart & Checkout Guide

## 🎉 What's New in Phase W3?

Phase W3 completes the e-commerce experience with shopping cart, checkout, order management, and user profile!

---

## 🛒 New Features

### 1. Shopping Cart (`/cart`)
Full-featured shopping cart with item management.

**What you can do:**
- View all cart items
- Update item quantities
- Remove individual items
- Clear entire cart
- See live total calculations
- Proceed to checkout

**Try it:**
```
1. Add products to cart from product detail pages
2. Navigate to /cart
3. Update quantities with +/- buttons
4. Remove items with trash icon
5. Click "Proceed to Checkout"
```

### 2. Checkout (`/checkout`)
Complete checkout form with validation.

**Features:**
- Shipping address form
- Phone number
- Order notes (optional)
- COD payment method
- Order summary
- Form validation

**Try it:**
```
1. Go to /cart with items
2. Click "Proceed to Checkout"
3. Fill in shipping information
4. Add optional notes
5. Click "Place Order"
```

**Form Fields:**
- **Address** (required) - Full shipping address
- **City** (required) - City name
- **Phone** (required) - Contact number
- **Notes** (optional) - Special instructions

### 3. Order Management (`/orders`)
Track all your orders in one place.

**Features:**
- Order history list
- Order status tracking
- Order details view
- Cancel pending orders
- View order items

**Order Statuses:**
- 🟡 PENDING - Order placed, awaiting confirmation
- 🔵 CONFIRMED - Order confirmed
- 🟣 PROCESSING - Order being prepared
- 🔵 SHIPPED - Order shipped
- 🟢 DELIVERED - Order delivered
- 🔴 CANCELLED - Order cancelled
- ⚪ REFUNDED - Order refunded

**Try it:**
```
1. Place an order via checkout
2. Navigate to /orders
3. Click on an order to view details
4. Cancel if status is PENDING
```

### 4. User Profile (`/profile`)
View and manage your account.

**Sections:**
- **Profile Information** - View account details
- **My Orders** - Quick link to orders
- **Settings** - Account settings and quick actions
- **Sign Out** - Log out of account

**Try it:**
```
1. Click profile icon in header
2. View your information
3. Switch between tabs
4. Access quick actions
```

### 5. Enhanced Header
New navigation with cart badge!

**New Elements:**
- 🛒 Cart icon with item count badge
- 👤 Profile icon
- 📦 Orders link
- Updated navigation layout

**Cart Badge:**
- Shows number of items (1-9+)
- Updates automatically
- Red badge for visibility
- Click to go to cart

---

## 🚀 Complete Shopping Flow

### Step-by-Step Guide

**1. Browse & Shop**
```
/home → /campaigns or /products → /products/[slug]
```
- Browse campaigns or products
- View product details
- Select variant (size/color)
- Choose quantity
- Click "Add to Cart"

**2. Review Cart**
```
Click cart icon → /cart
```
- Review items
- Update quantities
- Remove unwanted items
- Check total
- Click "Proceed to Checkout"

**3. Checkout**
```
/checkout
```
- Enter shipping address
- Enter city
- Enter phone number
- Add optional notes
- Review order summary
- Click "Place Order"

**4. Order Confirmation**
```
/orders/[id]?success=true
```
- See success message
- View order details
- Note order number
- Continue shopping or view orders

**5. Track Orders**
```
/orders
```
- View all orders
- Check order status
- Click for details
- Cancel if needed (pending only)

---

## 📱 Using the Interface

### Cart Page

**View Items:**
- Product image links to detail page
- Product name links to detail page
- Variant info (size/color) shown
- Quantity and price displayed

**Update Quantity:**
```
Click [-] to decrease
Click [+] to increase
Updates instantly
```

**Remove Item:**
```
Click trash icon → Confirm → Item removed
```

**Clear Cart:**
```
Click "Clear Cart" → Confirm → All items removed
```

**Checkout:**
```
Click "Proceed to Checkout" → Goes to /checkout
```

### Checkout Page

**Fill Form:**
1. Enter full address in text area
2. Enter your city
3. Enter phone number (e.g., +1234567890)
4. Add notes if needed (optional)

**Validation:**
- Required fields marked with *
- Errors show below fields
- Red borders for invalid
- Fix errors to continue

**Place Order:**
```
Click "Place Order" → Processing → Success!
Redirects to order detail page
```

### Orders Page

**View Orders:**
- All orders listed
- Newest first
- Click to view details
- Status badges color-coded

**Order Details:**
- Order number
- Order date
- Status
- Items list
- Shipping info
- Payment info
- Total amount

**Cancel Order:**
```
Only for PENDING orders:
Click "Cancel Order" → Confirm → Order cancelled
```

### Profile Page

**Navigate:**
- Click tabs in sidebar
- Profile Information
- Settings
- Sign Out

**View Info:**
- Display name
- Email
- Phone
- Role
- Account status
- Member since date

**Quick Actions:**
- Browse Sales → /campaigns
- Shopping Cart → /cart
- Sign Out → /login

---

## 🔔 Cart Badge

The cart icon in the header shows how many items you have.

**Badge States:**
- No badge = Empty cart
- Number (1-9) = Item count
- "9+" = 10 or more items

**Updates:**
- When you add to cart
- When you remove items
- When you update quantities
- When you clear cart
- When you place order

---

## 📋 Common Tasks

### Add Product to Cart

```
1. Go to /products
2. Click any product
3. Select variant (if available)
4. Choose quantity
5. Click "Add to Cart"
6. See success message
7. Cart badge updates
```

### Complete an Order

```
1. Add products to cart
2. Click cart icon
3. Review items
4. Click "Proceed to Checkout"
5. Fill shipping form
6. Click "Place Order"
7. View order confirmation
```

### Track an Order

```
1. Click "Orders" in header
2. View order list
3. Click order for details
4. Check status badge
```

### Cancel an Order

```
1. Go to /orders
2. Click order (must be PENDING)
3. Click "Cancel Order"
4. Confirm cancellation
5. Order status → CANCELLED
```

### Update Cart

```
1. Go to /cart
2. Use +/- buttons for quantity
3. Click trash to remove item
4. Changes save automatically
```

---

## ❌ Common Issues

### Issue: Cart not loading

**Solution:**
- Check if logged in
- Refresh the page
- Check network tab for errors
- Verify backend is running

### Issue: Checkout form errors

**Solution:**
- Fill all required fields (marked with *)
- Check phone number format (+1234567890)
- Address must not be empty
- City must not be empty

### Issue: Can't place order

**Possible causes:**
- Form validation errors (fix them)
- Cart is empty (add items first)
- Not logged in (log in)
- Backend error (check console)

### Issue: Order not showing

**Solution:**
- Refresh orders page
- Check if order was created (check console)
- Verify you're logged in as correct user
- Check backend logs

### Issue: Can't cancel order

**Reason:**
- Only PENDING orders can be cancelled
- Once CONFIRMED or later, contact support

---

## 💡 Tips & Tricks

### Shopping
- Use search to find products quickly
- Filter campaigns by status
- Check product variants for stock
- Add notes in checkout for special requests

### Cart Management
- Update quantities before checkout
- Remove items you don't want
- Check total before proceeding
- Clear cart starts fresh

### Orders
- Save order numbers for reference
- Check status regularly
- Cancel quickly if needed (while PENDING)
- Use order history to reorder

### Profile
- Keep phone number updated
- Check account status
- Use quick actions for convenience
- Sign out when done on shared devices

---

## 🎨 UI Features

### Responsive Design
- **Mobile**: Stacked layouts, touch-friendly
- **Tablet**: 2-column layouts
- **Desktop**: Multi-column, sticky sidebars

### Visual Feedback
- Loading spinners during operations
- Success messages after actions
- Error messages for issues
- Disabled states during updates

### Accessibility
- Keyboard navigation supported
- Screen reader friendly
- High contrast text
- Large touch targets

---

## 🔐 Security Notes

### Payment Security
- COD only (no card details stored)
- No payment info required
- Secure order processing
- User authentication required

### Data Privacy
- Orders visible to owner only
- Cart private to each user
- Profile data protected
- Secure API communication

---

## 📊 Understanding Order Status

### Status Flow

```
PENDING → CONFIRMED → PROCESSING → SHIPPED → DELIVERED
   ↓
CANCELLED (if needed)
   ↓
REFUNDED (if applicable)
```

**PENDING:**
- Order just placed
- Awaiting admin confirmation
- Can be cancelled by user
- Payment not yet collected

**CONFIRMED:**
- Admin confirmed order
- Being prepared for processing
- Cannot be cancelled by user
- Contact support if needed

**PROCESSING:**
- Order being prepared
- Items being packed
- Ready for shipment soon

**SHIPPED:**
- Order dispatched
- On the way to you
- Tracking info may be available

**DELIVERED:**
- Order delivered
- Transaction complete
- Payment collected (COD)

**CANCELLED:**
- Order cancelled
- No charges applied
- Items returned to stock

**REFUNDED:**
- Payment returned
- After delivery issues
- Contact support for refunds

---

## 🚀 Quick Actions

### From Any Page

**Go to Cart:**
```
Click cart icon in header
```

**View Orders:**
```
Click "Orders" in header
```

**View Profile:**
```
Click profile icon in header
```

**Continue Shopping:**
```
Click "Products" or "Sales"
```

---

## 📱 Mobile Tips

### Navigation
- Tap cart icon for cart
- Tap profile icon for profile
- Swipe to scroll long lists
- Pinch to zoom images

### Forms
- Tap fields to focus
- Use native keyboard
- Scroll to see all fields
- Submit at bottom

### Orders
- Tap to view details
- Swipe up to see more
- Tap status for info
- Back button to return

---

## ✅ Testing Checklist

### Cart
- [ ] Add product to cart
- [ ] View cart items
- [ ] Update quantity
- [ ] Remove item
- [ ] Clear cart
- [ ] Cart badge updates
- [ ] Proceed to checkout

### Checkout
- [ ] Form loads correctly
- [ ] Fill all fields
- [ ] Validation works
- [ ] Submit order
- [ ] Redirects correctly
- [ ] Success message shows

### Orders
- [ ] View order list
- [ ] Click order
- [ ] View details
- [ ] Cancel order (if pending)
- [ ] Status displays
- [ ] Items show correctly

### Profile
- [ ] View profile
- [ ] Switch tabs
- [ ] Quick actions work
- [ ] Sign out works

---

## 🆘 Getting Help

### Issues
1. Check this guide
2. Check console for errors (F12)
3. Verify backend is running
4. Check network tab
5. Review error messages

### Support
- Check full documentation
- Review API logs
- Test in different browser
- Clear cache and retry

---

## 🎊 Enjoy Shopping!

You now have a complete e-commerce experience:

✅ Browse products and campaigns
✅ Add items to cart
✅ Manage your cart
✅ Checkout with ease
✅ Track your orders
✅ Manage your profile

Happy shopping on PRIVÉ by FENNACS! 🛍️
