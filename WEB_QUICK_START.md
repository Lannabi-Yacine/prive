# 🚀 Web Application - Quick Start Guide

Get the PRIVÉ by FENNACS web application running in 5 minutes!

## Prerequisites

- Node.js 18+ installed
- Laravel backend running at `http://localhost:8000`
- Firebase project configured

## Step 1: Install Dependencies

```bash
cd web
npm install
```

This installs all required packages including Next.js, React, Firebase, Axios, and Tailwind CSS.

## Step 2: Configure Environment

The `.env.local` file is already configured with Firebase credentials matching the mobile app.

**Default Configuration:**
```env
NEXT_PUBLIC_API_BASE_URL=http://localhost:8000/api/v1
NEXT_PUBLIC_FIREBASE_API_KEY=AIzaSyABCDEFGHIJKLMNOPQRSTUVWXYZ1234567
NEXT_PUBLIC_FIREBASE_AUTH_DOMAIN=prive-by-fennacs.firebaseapp.com
NEXT_PUBLIC_FIREBASE_PROJECT_ID=prive-by-fennacs
NEXT_PUBLIC_FIREBASE_STORAGE_BUCKET=prive-by-fennacs.appspot.com
NEXT_PUBLIC_FIREBASE_MESSAGING_SENDER_ID=123456789
NEXT_PUBLIC_FIREBASE_APP_ID=1:123456789:web:abcdef1234567890
```

**If you need to change settings:**
1. Copy `.env.example` to `.env.local`
2. Update Firebase credentials
3. Update API URL if backend is on different port

## Step 3: Start Development Server

```bash
npm run dev
```

The app starts at: **http://localhost:3000**

## Step 4: Test Authentication

### Register New Account

1. Go to http://localhost:3000 (redirects to /login)
2. Click "Sign up"
3. Fill in:
   - Full Name: `Test User`
   - Email: `test@example.com`
   - Password: `password123`
   - Confirm Password: `password123`
4. Click "Create Account"
5. Should redirect to `/home` with welcome message

### Sign In with Existing Account

1. Go to http://localhost:3000/login
2. Enter email and password
3. Click "Sign In"
4. Should redirect to `/home`

### Sign In with Google

1. Go to http://localhost:3000/login
2. Click "Sign in with Google"
3. Select Google account
4. Should redirect to `/home`

### Password Reset

1. Go to http://localhost:3000/forgot-password
2. Enter email address
3. Click "Send Reset Link"
4. Check email for reset link

## Step 5: Verify Backend Integration

### Check User in Backend

After registering, verify user was created in Laravel:

```bash
cd backend
php artisan tinker

# Check users
User::all();

# Should show your test user with Firebase UID
```

### Test API Call

Open browser DevTools (F12) → Network tab:
1. Sign in to web app
2. Go to `/home`
3. Check Network tab for:
   - POST `/api/v1/auth/login` (200 OK)
   - Request includes Firebase UID
   - Response includes user data

## 🎯 What You Should See

### Login Page
- Clean, modern design
- Email/password fields
- Google sign-in button
- "Forgot password?" link
- "Sign up" link

### Home Page (After Login)
- Header with "PRIVÉ by FENNACS" logo
- Navigation: Home, Campaigns, Products
- User name displayed
- "Sign Out" button
- Welcome banner
- Profile info card
- Quick actions card
- Feature highlights

## 🔧 Common Issues

### Issue: Port 3000 Already in Use

**Solution:**
```bash
# Kill process on port 3000
npx kill-port 3000

# Or use different port
PORT=3001 npm run dev
```

### Issue: Cannot Connect to Backend

**Error:** `Network Error` or `ECONNREFUSED`

**Solution:**
1. Verify backend is running:
   ```bash
   cd backend
   php artisan serve
   ```
2. Check `NEXT_PUBLIC_API_BASE_URL` in `.env.local`
3. Ensure backend is at `http://localhost:8000`

### Issue: Firebase Auth Error

**Error:** `Firebase: Error (auth/...)`

**Solution:**
1. Check Firebase credentials in `.env.local`
2. Verify Firebase project is active
3. Check Firebase console for error details

### Issue: 401 Unauthorized

**Error:** API returns 401

**Solution:**
1. Sign out and sign back in
2. Clear browser cache
3. Check backend Firebase middleware is working
4. Verify Firebase token is being sent

## 📱 Testing Checklist

- [ ] App loads at localhost:3000
- [ ] Login page displays correctly
- [ ] Can register new account
- [ ] Can sign in with email/password
- [ ] Can sign in with Google
- [ ] Protected routes require login
- [ ] Home page shows user info
- [ ] Sign out works correctly
- [ ] Password reset sends email
- [ ] Responsive on mobile
- [ ] No console errors

## 🚀 Next Steps

### 1. Build More Pages

Add campaign and product pages:
- `/campaigns` - List all campaigns
- `/campaigns/[id]` - Campaign details
- `/products` - Product listing
- `/products/[id]` - Product details

### 2. Add Shopping Features

Implement cart and checkout:
- Shopping cart page
- Add to cart functionality
- Checkout flow
- Order tracking

### 3. Enhance UI

Improve user experience:
- Product image galleries
- Search functionality
- Filters and sorting
- Pagination

### 4. Deploy to Production

Deploy the app:
```bash
# Build for production
npm run build

# Test production build
npm start

# Deploy to Vercel
vercel deploy
```

## 📚 Resources

- **README.md** - Complete documentation
- **WEB_APP_SUMMARY.md** - Implementation details
- [Next.js Docs](https://nextjs.org/docs)
- [Firebase Docs](https://firebase.google.com/docs/auth)

## 🎉 Success!

If you can sign in and see your profile on the home page, everything is working correctly!

**Your web app is ready for development!** 🚀

---

**Need Help?**

Check the detailed README.md in the `web/` directory for:
- Architecture explanation
- API usage examples
- Component documentation
- Deployment guides
- Troubleshooting tips
