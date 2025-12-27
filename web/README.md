# PRIVÉ by FENNACS - Web Application

Production-ready Next.js web application for the PRIVÉ by FENNACS e-commerce platform.

## 🎊 Phase W4 Complete - Advanced E-Commerce Platform!

**LATEST:** Advanced features including profile editing, wishlist, order filters, reviews, and admin dashboard now available!

### Phase W4 (Current)
- ✅ Profile editing functionality
- ✅ Address book management (API ready)
- ✅ Order search and filters
- ✅ Wishlist feature
- ✅ Product reviews system
- ✅ Admin dashboard with role-based access

### Phase W3
- ✅ Shopping cart with item management
- ✅ Complete checkout flow with validation
- ✅ Order management and tracking
- ✅ User profile and account settings
- ✅ Cart badge in navigation
- ✅ End-to-end e-commerce experience

### Phase W2
- ✅ Browse private sales campaigns with real-time countdown timers
- ✅ View campaign details and products
- ✅ Search and filter product catalog
- ✅ Product details with variants and add to cart
- ✅ Responsive design optimized for all devices

**Phase W4 Details:** See [WEB_PHASE_W4_SUMMARY.md](../WEB_PHASE_W4_SUMMARY.md) for complete advanced features documentation.
**Phase W3 Reference:** See [PHASE_W3_GUIDE.md](./PHASE_W3_GUIDE.md) and [WEB_PHASE_W3_SUMMARY.md](../WEB_PHASE_W3_SUMMARY.md).
**Phase W2 Reference:** See [PHASE_W2_GUIDE.md](./PHASE_W2_GUIDE.md) and [WEB_PHASE_W2_SUMMARY.md](../WEB_PHASE_W2_SUMMARY.md).

## 🚀 Tech Stack

- **Framework:** Next.js 14 (App Router)
- **Language:** TypeScript
- **Styling:** Tailwind CSS
- **Authentication:** Firebase Authentication (email/password, Google)
- **API:** REST API integration with Laravel backend
- **State Management:** React Context API

## 📁 Project Structure

```
web/
├── src/
│   ├── app/                      # Next.js App Router pages
│   │   ├── layout.tsx            # Root layout with AuthProvider
│   │   ├── page.tsx              # Redirect to /login
│   │   ├── login/                # Login page
│   │   ├── register/             # Registration page
│   │   ├── forgot-password/      # Password reset page
│   │   ├── home/                 # Protected home page
│   │   ├── campaigns/            # Campaigns listing
│   │   ├── sales/[id]/           # Campaign detail
│   │   ├── products/             # Products listing & detail
│   │   │   └── [slug]/           # Product detail page
│   │   ├── cart/                 # NEW W3: Shopping cart
│   │   ├── checkout/             # NEW W3: Checkout form
│   │   ├── orders/               # NEW W3: Orders listing & detail
│   │   │   └── [id]/             # NEW W3: Order detail page
│   │   └── profile/              # NEW W3: User profile
│   ├── components/               # Reusable components
│   │   ├── Header.tsx            # Navigation header
│   │   ├── Footer.tsx            # Site footer
│   │   ├── ProtectedRoute.tsx    # Route protection wrapper
│   │   ├── CountdownTimer.tsx    # NEW: Real-time countdown
│   │   ├── SaleCard.tsx          # NEW: Campaign card
│   │   └── ProductCard.tsx       # NEW: Product card
│   ├── contexts/                 # React contexts
│   │   └── AuthContext.tsx       # Firebase auth + backend sync
│   └── lib/                      # Core utilities
│       ├── firebase.ts           # Firebase configuration
│       └── api/                  # API client & types
│           ├── client.ts         # Axios instance with interceptors
│           ├── types.ts          # TypeScript interfaces
│           ├── auth.ts           # Auth API endpoints
│           ├── campaigns.ts      # Campaigns API
│           ├── products.ts       # Products API
│           ├── cart.ts           # Cart API
│           └── orders.ts         # NEW W3: Orders API
├── public/                       # Static assets
├── .env.local                    # Environment variables (not in git)
├── .env.example                  # Environment template
├── package.json                  # Dependencies
├── tsconfig.json                 # TypeScript config
├── tailwind.config.ts            # Tailwind config
└── next.config.js                # Next.js config
```

## 🛠️ Setup

### Prerequisites

- Node.js 18+ and npm
- Firebase project (same as mobile app)
- Laravel backend running

### Installation

1. **Install dependencies:**
```bash
cd web
npm install
```

2. **Configure environment variables:**

Copy `.env.example` to `.env.local` and update:

```env
NEXT_PUBLIC_API_BASE_URL=http://localhost:8000/api/v1

NEXT_PUBLIC_FIREBASE_API_KEY=your_api_key
NEXT_PUBLIC_FIREBASE_AUTH_DOMAIN=your_project.firebaseapp.com
NEXT_PUBLIC_FIREBASE_PROJECT_ID=your_project_id
NEXT_PUBLIC_FIREBASE_STORAGE_BUCKET=your_project.appspot.com
NEXT_PUBLIC_FIREBASE_MESSAGING_SENDER_ID=your_sender_id
NEXT_PUBLIC_FIREBASE_APP_ID=your_app_id
```

3. **Start development server:**
```bash
npm run dev
```

App runs at: `http://localhost:3000`

## 🔐 Authentication Flow

### Firebase + Backend Sync

The app uses Firebase Authentication for identity management and syncs with the Laravel backend for user data.

**Flow:**
1. User signs in with Firebase (email/password or Google)
2. Firebase returns user credentials and JWT token
3. Frontend calls `/api/v1/auth/login` with Firebase UID
4. Backend creates/updates user record
5. All subsequent API calls include Firebase JWT token
6. Backend middleware validates token and loads user

**Implementation:**

```typescript
// contexts/AuthContext.tsx
const syncWithBackend = async () => {
  const currentUser = auth.currentUser;
  if (!currentUser) return;

  const response = await authApi.login({
    firebase_uid: currentUser.uid,
    email: currentUser.email!,
    display_name: currentUser.displayName || undefined,
  });

  setBackendUser(response.data.user);
};
```

### Protected Routes

Use `ProtectedRoute` component to secure pages:

```tsx
import ProtectedRoute from '@/components/ProtectedRoute';

export default function SecurePage() {
  return (
    <ProtectedRoute>
      <div>Protected content</div>
    </ProtectedRoute>
  );
}
```

## 📡 API Integration

### API Client

Centralized Axios instance with:
- Automatic Firebase token injection
- Request/response interceptors
- 401 redirect to login
- TypeScript types

**Usage:**

```typescript
import apiClient from '@/lib/api/client';

// GET request
const response = await apiClient.get('/products');

// POST request
const response = await apiClient.post('/cart/add', {
  product_id: 1,
  quantity: 2,
});
```

### API Modules

Pre-built API modules for each resource:

```typescript
// Auth
import { authApi } from '@/lib/api/auth';
await authApi.login({ firebase_uid, email });
await authApi.getProfile();
await authApi.updateProfile({ display_name });

// Campaigns
import { campaignsApi } from '@/lib/api/campaigns';
await campaignsApi.getAll();
await campaignsApi.getSpecial();
await campaignsApi.getById(1);

// Products
import { productsApi } from '@/lib/api/products';
await productsApi.getAll({ search: 'shoes' });
await productsApi.getFeatured();
await productsApi.getById(1);
```

## 🎨 Styling

### Tailwind CSS

Custom design system with:
- Primary color palette (red)
- Secondary color palette (gray)
- Utility classes for common patterns

**Custom Classes:**

```css
.btn-primary      /* Primary button */
.btn-secondary    /* Secondary button */
.input-field      /* Form input */
.card             /* Card container */
```

**Usage:**

```tsx
<button className="btn-primary">
  Click me
</button>

<input className="input-field" />

<div className="card">
  Content
</div>
```

## 📄 Pages

### Public Pages

**Login (`/login`)**
- Email/password sign in
- Google sign in
- Remember me
- Forgot password link
- Redirect to register

**Register (`/register`)**
- Email/password sign up
- Google sign up
- Name, email, password fields
- Password confirmation
- Redirect to login

**Forgot Password (`/forgot-password`)**
- Email input
- Send reset link
- Success confirmation
- Redirect to login

### Protected Pages

**Home (`/home`)**
- Welcome banner
- User profile info
- Quick actions
- Feature highlights
- Must be authenticated

## 🔧 Development

### Scripts

```bash
npm run dev          # Start dev server
npm run build        # Build for production
npm run start        # Start production server
npm run lint         # Run ESLint
npm run type-check   # TypeScript check
```

### Code Quality

**TypeScript:**
- Strict mode enabled
- All components typed
- API responses typed
- No `any` types

**ESLint:**
- Next.js recommended config
- React hooks rules
- TypeScript rules

## 🚀 Production Build

1. **Build the app:**
```bash
npm run build
```

2. **Test production build:**
```bash
npm run start
```

3. **Deploy to Vercel:**
```bash
vercel deploy
```

### Environment Variables (Production)

Set these in your hosting platform:

```
NEXT_PUBLIC_API_BASE_URL=https://api.yoursite.com/api/v1
NEXT_PUBLIC_FIREBASE_API_KEY=...
NEXT_PUBLIC_FIREBASE_AUTH_DOMAIN=...
NEXT_PUBLIC_FIREBASE_PROJECT_ID=...
NEXT_PUBLIC_FIREBASE_STORAGE_BUCKET=...
NEXT_PUBLIC_FIREBASE_MESSAGING_SENDER_ID=...
NEXT_PUBLIC_FIREBASE_APP_ID=...
```

## 🔒 Security

### Firebase Authentication

- Secure token-based authentication
- Automatic token refresh
- Session persistence
- Google OAuth integration

### API Security

- JWT token in Authorization header
- CORS configured on backend
- HTTPS in production
- No sensitive data in localStorage

### Best Practices

- Environment variables for secrets
- Protected routes for authenticated content
- Input validation
- XSS protection (React)
- CSRF protection (SameSite cookies)

## 🎯 Features

### ✅ Implemented

- Email/password authentication
- Google sign in
- Password reset
- Protected routes
- User profile display
- API client with interceptors
- TypeScript types
- Responsive design
- Loading states
- Error handling

### 🔜 Future Enhancements

- Profile editing
- Address book
- Order search/filter
- Wishlist
- Product reviews
- Admin dashboard

## 🐛 Troubleshooting

### Firebase Not Initialized

**Error:** `Firebase: No Firebase App '[DEFAULT]' has been created`

**Solution:** Ensure `.env.local` has all Firebase config values

### API Connection Failed

**Error:** `Network Error` or `CORS policy`

**Solution:**
1. Verify Laravel backend is running
2. Check `NEXT_PUBLIC_API_BASE_URL` in `.env.local`
3. Ensure backend CORS is configured

### 401 Unauthorized

**Error:** API returns 401

**Solution:**
1. Sign out and sign back in
2. Check Firebase token is valid
3. Verify backend Firebase middleware

## 📚 Resources

- [Next.js Docs](https://nextjs.org/docs)
- [Firebase Auth Docs](https://firebase.google.com/docs/auth)
- [Tailwind CSS Docs](https://tailwindcss.com/docs)
- [TypeScript Docs](https://www.typescriptlang.org/docs)

## 📝 License

Private - FENNACS © 2024

---

**Status:** ✅ Production Ready

Built with ❤️ using Next.js, TypeScript, and Firebase
