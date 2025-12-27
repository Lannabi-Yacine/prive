# Phase W2 - Quick Start Guide

## 🚀 New Features

Phase W2 adds campaigns and products to your web application!

## What's New?

### Pages
1. **Campaigns Listing** (`/campaigns`) - Browse all private sales
2. **Campaign Detail** (`/sales/[id]`) - View sale details and products
3. **Products Listing** (`/products`) - Browse all products
4. **Product Detail** (`/products/[slug]`) - View product details and add to cart

### Components
1. **CountdownTimer** - Real-time countdown for sales
2. **SaleCard** - Campaign card with countdown
3. **ProductCard** - Product card with price and stock info

## Testing the New Features

### 1. View Campaigns

```bash
# Start the app
cd web
npm run dev

# Navigate to:
http://localhost:3000/campaigns
```

**What you'll see:**
- Grid of campaign cards
- Filter tabs (All, Active, Coming Soon)
- Countdown timers
- Special badges

### 2. View Campaign Details

Click any campaign card to see:
- Large banner image
- Countdown timer
- Products in the campaign
- Status information

### 3. Browse Products

```
http://localhost:3000/products
```

**What you'll see:**
- Product grid
- Search bar
- Sort dropdown
- Price and stock info

### 4. View Product Details

Click any product to see:
- Image gallery
- Variant selection (size/color)
- Add to cart button
- Related products

### 5. Updated Homepage

```
http://localhost:3000/home
```

**What's new:**
- Special campaigns section
- Featured products section
- "View All" links

## Component Usage

### CountdownTimer

```tsx
import CountdownTimer from '@/components/CountdownTimer';

<CountdownTimer
  targetDate="2024-12-31T23:59:59Z"
  onExpire={() => alert('Sale ended!')}
/>
```

### SaleCard

```tsx
import SaleCard from '@/components/SaleCard';

<SaleCard campaign={campaignData} />
```

### ProductCard

```tsx
import ProductCard from '@/components/ProductCard';

<ProductCard product={productData} />
```

## API Examples

### Get Campaigns

```typescript
import { campaignsApi } from '@/lib/api/campaigns';

// All campaigns
const { data } = await campaignsApi.getAll();

// Special campaigns only
const { data } = await campaignsApi.getSpecial();

// Upcoming campaigns
const { data } = await campaignsApi.getUpcoming();

// Single campaign
const { data } = await campaignsApi.getById(1);
```

### Get Products

```typescript
import { productsApi } from '@/lib/api/products';

// All products
const { data } = await productsApi.getAll();

// With filters
const { data } = await productsApi.getAll({
  campaign_id: 1,
  search: 'shoes',
  sort: 'price_asc',
  per_page: 20,
});

// Featured products
const { data } = await productsApi.getFeatured();

// Single product with related products
const { data } = await productsApi.getById(1);
```

### Cart Operations

```typescript
import { cartApi } from '@/lib/api/cart';

// Add to cart
await cartApi.addToCart({
  product_id: 1,
  variant_id: 2,
  quantity: 1,
});

// Get cart
const { data } = await cartApi.getCart();

// Update quantity
await cartApi.updateQuantity(itemId, 3);

// Remove item
await cartApi.removeItem(itemId);

// Clear cart
await cartApi.clearCart();
```

## Features Checklist

### Campaigns
- [x] List all campaigns
- [x] Filter by status
- [x] View campaign details
- [x] Real-time countdown
- [x] Special badges
- [x] Campaign products

### Products
- [x] List all products
- [x] Search products
- [x] Sort products
- [x] View product details
- [x] Select variants
- [x] Add to cart
- [x] Stock indicators
- [x] Related products

### UI/UX
- [x] Responsive design
- [x] Loading states
- [x] Error handling
- [x] Hover effects
- [x] Status badges
- [x] Navigation

## Common Issues

### Issue: Campaigns not loading

**Check:**
1. Backend is running at `http://localhost:8000`
2. Database has campaign data
3. User is authenticated

**Fix:**
```bash
# Check backend
cd backend
php artisan serve

# Check if campaigns exist
php artisan tinker
Campaign::all();
```

### Issue: Products not showing

**Check:**
1. Products exist in database
2. Products are active (`is_active = true`)
3. Campaign is active

**Fix:**
```bash
# Check products
php artisan tinker
Product::where('is_active', true)->get();
```

### Issue: Countdown timer not updating

**Reason:** This is a client-side component that updates every second.

**Check:**
1. JavaScript is enabled
2. Date format is correct (ISO 8601)
3. Component is mounted

### Issue: Add to cart not working

**Check:**
1. User is authenticated
2. Product has variants
3. Variant is selected
4. Stock is available

**Debug:**
```typescript
console.log('Product:', product);
console.log('Selected variant:', selectedVariant);
console.log('Stock:', selectedVariant?.stock);
```

## Build and Deploy

### Development

```bash
npm run dev
```

### Production Build

```bash
npm run build
npm start
```

### Type Check

```bash
npm run type-check
```

## File Structure

```
web/src/
├── app/
│   ├── campaigns/page.tsx          # Campaigns listing
│   ├── sales/[id]/page.tsx         # Campaign detail
│   ├── products/
│   │   ├── page.tsx                # Products listing
│   │   └── [slug]/page.tsx         # Product detail
│   └── home/page.tsx               # Updated homepage
├── components/
│   ├── CountdownTimer.tsx          # Countdown component
│   ├── SaleCard.tsx                # Campaign card
│   ├── ProductCard.tsx             # Product card
│   ├── Header.tsx                  # Navigation
│   └── Footer.tsx                  # Footer
└── lib/api/
    ├── campaigns.ts                # Campaign API
    ├── products.ts                 # Products API
    └── cart.ts                     # Cart API
```

## Next Steps

### Phase W3: Shopping Cart & Checkout

1. **Cart Page** (`/cart`)
   - View cart items
   - Update quantities
   - Remove items
   - See total

2. **Checkout Page** (`/checkout`)
   - Shipping address form
   - Order summary
   - COD confirmation
   - Order placement

3. **Orders Page** (`/orders`)
   - Order history
   - Order tracking
   - Order details

## Tips

### Performance
- Images are optimized by Next.js automatically
- Use `next/image` for better performance
- Lazy load product images

### SEO
- All pages have metadata
- Server-side rendering enabled
- Semantic HTML used

### Accessibility
- Alt text on all images
- Keyboard navigation
- ARIA labels where needed
- Color contrast compliant

## Resources

- **Full Documentation**: See `WEB_PHASE_W2_SUMMARY.md`
- **API Docs**: See `backend/API_DOCUMENTATION.md`
- **Component Examples**: Check component files
- **TypeScript Types**: See `src/lib/api/types.ts`

## Support

If you encounter issues:

1. Check console for errors (F12)
2. Verify backend is running
3. Check network tab for API calls
4. Ensure authentication is working
5. Review error messages

## Success!

You now have a fully functional e-commerce web application with:

✅ Campaign browsing
✅ Product catalog
✅ Shopping cart integration
✅ Real-time updates
✅ Responsive design

Happy coding! 🚀
