# Quick Test Checklist - PRIVÉ by FENNACS

## 🚀 Essential 10-Minute Test

### Prerequisites
- [ ] Backend running at `http://localhost:8000`
- [ ] Frontend running at `http://localhost:3000`
- [ ] Database has test data (products, campaigns)

### Core Flow (10 minutes)

#### 1. Authentication (2 min)
```
1. Go to http://localhost:3000
2. Click "Sign Up"
3. Register: test@example.com / Password123!
4. Should redirect to /home
✅ Pass if: Logged in successfully
```

#### 2. Browse Products (1 min)
```
5. On /home, see active campaigns
6. Click "Shop Now" on a campaign
7. View products with prices
✅ Pass if: Products display correctly
```

#### 3. Add to Cart (1 min)
```
8. Click any product
9. Click "Add to Cart"
10. Click cart icon in header
11. See product in cart
✅ Pass if: Cart has 1 item
```

#### 4. Checkout (2 min)
```
12. Click "Proceed to Checkout"
13. Fill shipping info
14. Select "Cash on Delivery"
15. Click "Place Order"
✅ Pass if: Order created, redirected to orders
```

#### 5. View Orders (1 min)
```
16. Should be on /orders
17. See your order listed
18. Click order to view details
✅ Pass if: Order details shown
```

#### 6. Profile Edit (1 min) - NEW W4
```
19. Click profile icon → Profile
20. Click "Edit Profile"
21. Change name, add phone
22. Click "Save Changes"
✅ Pass if: Changes saved successfully
```

#### 7. Wishlist (1 min) - NEW W4
```
23. Go to any product
24. Try to access /wishlist
25. Page loads (may be empty)
✅ Pass if: Wishlist page accessible
```

#### 8. Order Search (1 min) - NEW W4
```
26. Go to /orders
27. Type order number in search
28. Results filter instantly
29. Select status filter
✅ Pass if: Filters work correctly
```

#### 9. Admin Access (1 min) - NEW W4
```
30. Regular user: Try /admin
    → Should redirect to /home ✅
31. Admin user: Go to /admin
    → Should see dashboard ✅
```

---

## ✅ Success Criteria

All 9 tests pass = **READY FOR PRODUCTION** 🎉

6-8 tests pass = **Good**, minor issues

< 6 tests pass = **Needs attention**

---

## 🐛 Quick Troubleshooting

**Test 1 fails:** Check Firebase config
**Test 2 fails:** Check backend API connection
**Test 3 fails:** Check cart endpoints
**Test 4 fails:** Check order creation endpoint
**Test 9 fails:** Check user role in database

---

## 📊 What's Being Tested

✅ **Phase W1:** Authentication
✅ **Phase W2:** Browse & Products
✅ **Phase W3:** Cart & Checkout & Orders
✅ **Phase W4:** Profile Edit, Wishlist, Filters, Admin

**Total:** All 4 phases in 10 minutes!

---

## 🎯 Next Steps

After quick test passes:
1. Run full test from `TESTING_GUIDE.md`
2. Test on mobile
3. Test edge cases
4. Load test
5. Security test
6. Deploy!

---

**Time Investment:** 10 minutes
**Confidence Gained:** 80%+
**Features Covered:** All major flows
