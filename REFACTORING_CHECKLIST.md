# Refactoring Checklist
## Priority-Ordered List of Fixes

---

## 🔴 CRITICAL FIXES (Do First)

### Laravel Backend

- [ ] **Create Form Request Classes** (4 hours)
  - Create `app/Http/Requests/StoreProductRequest.php`
  - Create `app/Http/Requests/UpdateProductRequest.php`
  - Create `app/Http/Requests/PlaceOrderRequest.php`
  - Create `app/Http/Requests/AddToCartRequest.php`
  - Create `app/Http/Requests/StoreCampaignRequest.php`
  - Create `app/Http/Requests/UpdateCampaignRequest.php`
  - Update controllers to use Form Requests

- [ ] **Create API Resource Classes** (3 hours)
  - Create `app/Http/Resources/UserResource.php`
  - Create `app/Http/Resources/ProductResource.php`
  - Create `app/Http/Resources/OrderResource.php`
  - Create `app/Http/Resources/CampaignResource.php`
  - Create `app/Http/Resources/CartItemResource.php`
  - Update controllers to return Resources

- [ ] **Refactor DeviceController** (2 hours)
  - Create `app/Services/DeviceService.php`
  - Move all database logic from `DeviceController`
  - Update controller to use service

- [ ] **Refactor Admin Controllers** (4 hours)
  - Move Eloquent queries from `Admin/ProductController` to `ProductService`
  - Move Eloquent queries from `Admin/CampaignController` to `CampaignService`
  - Create `BrandService` and refactor `Admin/BrandController`
  - Move statistics logic from `Admin/OrderController` to `AnalyticsService`

- [ ] **Externalize Business Rules** (1 hour)
  - Create `config/business.php` with tax rates and shipping rules
  - Update `CartService` to use config values

### Next.js Web

- [ ] **Create Custom Hooks** (6 hours)
  - Create `web/src/hooks/useApi.ts` - Eliminate 25+ try-catch blocks
  - Create `web/src/hooks/useLoadingState.ts` - Standardize loading/error states
  - Create `web/src/hooks/useCart.ts` - Centralize cart operations
  - Create `web/src/hooks/useForm.ts` - Centralize form validation
  - Create `web/src/hooks/useDebounce.ts` - For search functionality
  - Refactor all pages to use new hooks

- [ ] **Create Reusable UI Components** (3 hours)
  - Create `web/src/components/ui/LoadingSpinner.tsx`
  - Create `web/src/components/ui/ErrorMessage.tsx`
  - Create `web/src/components/ui/EmptyState.tsx`
  - Create `web/src/components/ui/QuantitySelector.tsx`
  - Replace duplicated markup in 15+ files

- [ ] **Add Environment Validation** (1 hour)
  - Install Zod: `npm install zod`
  - Create `web/src/lib/env.ts` with validation schema
  - Validate environment variables on startup
  - Update Firebase initialization to use validated env

- [ ] **Replace Alert Dialogs** (2 hours)
  - Install toast library: `npm install react-hot-toast`
  - Create notification service
  - Replace all 9 `alert()` calls with toast notifications

### Flutter Mobile

- [ ] **Implement Cart Repository Pattern** (3 hours)
  - Create `lib/features/cart/domain/cart_repository.dart` interface
  - Create `lib/features/cart/data/cart_repository_impl.dart`
  - Update `cart_provider.dart` to use repository instead of data source
  - Update all repository interfaces to include missing methods

- [ ] **Centralize ApiClient Provider** (1 hour)
  - Create `lib/core/providers/api_client_provider.dart`
  - Remove duplicate providers from:
    - `lib/features/product/data/product_provider.dart`
    - `lib/features/sales/data/sales_provider.dart`
    - `lib/features/cart/data/cart_provider.dart`
  - Update all features to use shared provider

- [ ] **Add Error State to Cart Provider** (2 hours)
  - Create `CartState` class with data/loading/error
  - Update `CartNotifier` to use `StateNotifier<CartState>`
  - Update UI to handle error states
  - Remove silent error swallowing

---

## 🟠 HIGH PRIORITY FIXES

### Laravel Backend

- [ ] **Split AnalyticsService** (4 hours)
  - Create `app/Services/Analytics/OrderAnalyticsService.php`
  - Create `app/Services/Analytics/RevenueAnalyticsService.php`
  - Create `app/Services/Analytics/ProductAnalyticsService.php`
  - Create `app/Services/Analytics/UserAnalyticsService.php`
  - Keep `AnalyticsService` as facade for backward compatibility

- [ ] **Standardize API Responses** (4 hours)
  - Create `app/Http/Responses/ApiResponse.php` helper class
  - Create custom exception classes:
    - `ProductNotFoundException`
    - `InsufficientStockException`
    - `UnauthorizedException`
  - Update exception handler to use standard format
  - Standardize pagination structure across all endpoints

- [ ] **Create Inventory Service** (3 hours)
  - Create `app/Services/InventoryService.php`
  - Move stock management from `ProductVariant` model
  - Add inventory audit logging
  - Update `OrderService` to use `InventoryService`

### Next.js Web

- [ ] **Add Error Boundaries** (2 hours)
  - Create `web/src/components/ErrorBoundary.tsx`
  - Add to `app/layout.tsx`
  - Add to critical pages (checkout, cart, orders)

- [ ] **Implement Middleware Route Protection** (3 hours)
  - Create `web/src/middleware.ts`
  - Move auth checks to server-side
  - Protect admin routes
  - Remove client-only `ProtectedRoute` component

- [ ] **Install React Query** (4 hours)
  - Install: `npm install @tanstack/react-query`
  - Set up QueryClientProvider in layout
  - Migrate API calls to use React Query
  - Add caching strategies

- [ ] **Extract Business Logic from Components** (4 hours)
  - Create `web/src/services/cart.service.ts`
  - Create `web/src/services/product.service.ts`
  - Move calculations from components to services
  - Extract validation to utilities

- [ ] **Add Form Validation Library** (3 hours)
  - Install: `npm install react-hook-form zod @hookform/resolvers`
  - Create validation schemas in `web/src/lib/validations/`
  - Refactor checkout form to use React Hook Form
  - Refactor register form to use React Hook Form

### Flutter Mobile

- [ ] **Eliminate JSON Mapping Duplication** (2 hours)
  - Create `lib/features/product/domain/product_factory.dart`
  - Extract Product.fromJson() to factory
  - Update `ProductRemoteDataSource` to use factory
  - Update `CartRemoteDataSource` to use factory

- [ ] **Create Base Response Handler** (3 hours)
  - Create `lib/core/network/base_response_handler.dart`
  - Extract common API response parsing logic
  - Update all data sources to extend/use base handler

- [ ] **Implement Logging Framework** (2 hours)
  - Add `logger` package to `pubspec.yaml`
  - Create `lib/core/logging/app_logger.dart`
  - Replace all 20+ `print()` statements
  - Configure different log levels for debug/release

- [ ] **Add Data Validation Layer** (4 hours)
  - Create validation utilities in `lib/core/utils/validators.dart`
  - Add input validation in repository layer
  - Add response structure validation in data sources
  - Handle missing/invalid fields gracefully

- [ ] **Standardize State Management** (4 hours)
  - Convert Product feature to use StateNotifier instead of FutureProvider
  - Convert Sales feature to use StateNotifier
  - Implement consistent loading/error/data states
  - Create base state classes for reuse

---

## 🟡 MEDIUM PRIORITY FIXES

### Laravel Backend

- [ ] **Add Repository Pattern** (Optional) (6 hours)
  - Create `app/Repositories/ProductRepository.php`
  - Create `app/Repositories/OrderRepository.php`
  - Create `app/Repositories/CampaignRepository.php`
  - Update services to use repositories

- [ ] **Add API Documentation** (4 hours)
  - Install Laravel Swagger: `composer require darkaonline/l5-swagger`
  - Add OpenAPI annotations to controllers
  - Generate API documentation
  - Publish documentation endpoint

### Next.js Web

- [ ] **Performance Optimizations** (4 hours)
  - Add `React.memo` to `ProductCard` component
  - Add `React.memo` to `SaleCard` component
  - Add `useMemo` for expensive calculations in product detail page
  - Add `useCallback` for event handlers in list components

- [ ] **Optimize Header Cart Count** (2 hours)
  - Create `/api/cart/count` endpoint in Laravel
  - Update Header component to use count endpoint
  - Implement React Query for automatic refetching

- [ ] **Extract Constants** (1 hour)
  - Create `web/src/lib/constants.ts`
  - Extract magic numbers (per_page: 50, slice(0, 3), etc.)
  - Extract reused strings

- [ ] **Type Safety Improvements** (2 hours)
  - Remove all `as any` type assertions
  - Add strict null checks
  - Create shared types for backend/frontend sync

### Flutter Mobile

- [ ] **Move Business Logic from Presentation** (3 hours)
  - Extract validation from `login_screen.dart` to domain layer
  - Create view model for timer logic in `sales_screen.dart`
  - Extract duration formatting to utility class

- [ ] **Add Input Validation for Cart** (2 hours)
  - Validate quantity before API calls
  - Add maximum quantity limits
  - Validate product ID formats

- [ ] **Implement Settings Persistence** (2 hours)
  - Add shared_preferences package
  - Create settings repository
  - Save/load settings on app restart

- [ ] **Implement Viewed Products Feature** (4 hours)
  - Create domain/data layers for viewed feature
  - Track product views
  - Display recently viewed products

---

## 🟢 LOW PRIORITY FIXES

### All Platforms

- [ ] **Add Unit Tests**
  - Laravel: Test services and repositories
  - Next.js: Test hooks and components
  - Flutter: Test repositories and providers

- [ ] **Clean Up Dependencies**
  - Remove unused Flutter packages (freezed, json_serializable)
  - Update outdated dependencies
  - Audit security vulnerabilities

- [ ] **Accessibility Improvements**
  - Add ARIA labels to icon-only links (Next.js)
  - Improve keyboard navigation
  - Test with screen readers
  - Add focus indicators

- [ ] **Code Cleanup**
  - Remove console.log statements
  - Remove commented code
  - Standardize naming conventions
  - Add JSDoc/Dartdoc comments

---

## Time Estimates by Platform

| Platform | Critical | High | Medium | Low | Total |
|----------|----------|------|--------|-----|-------|
| Laravel | 14 hours | 11 hours | 10 hours | 4 hours | 39 hours |
| Next.js | 12 hours | 16 hours | 9 hours | 4 hours | 41 hours |
| Flutter | 8 hours | 15 hours | 11 hours | 4 hours | 38 hours |

**Total Estimated Effort:** ~118 hours (~3-4 weeks with 3 developers)

---

## Recommended Order of Execution

1. **Week 1: Critical Fixes**
   - Next.js custom hooks (eliminates most duplication immediately)
   - Laravel Form Requests and API Resources
   - Flutter cart repository and ApiClient centralization
   - Environment validation and error handling basics

2. **Week 2: High Priority**
   - Error handling standardization (all platforms)
   - Business logic extraction
   - State management consistency
   - Service layer improvements

3. **Week 3: Medium Priority**
   - Performance optimizations
   - Data fetching improvements
   - Form validation libraries
   - Logging frameworks

4. **Week 4: Polish**
   - Documentation
   - Tests
   - Accessibility
   - Code cleanup

---

## Success Criteria

### Code Quality Metrics
- [ ] Duplicated code reduced from 35-45% to <5%
- [ ] All 7 critical issues resolved
- [ ] 80%+ of high priority issues resolved
- [ ] Test coverage above 60%

### Developer Experience
- [ ] Consistent patterns across all features
- [ ] Onboarding time reduced by 40%
- [ ] New feature development time reduced by 30%

### Technical Debt
- [ ] Technical debt ratio improved from 6.2/10 to 8.5/10
- [ ] Code maintainability grade: A
- [ ] Zero high-severity code smells

---

## Notes

- Each checkbox represents a concrete, actionable task
- Time estimates are conservative (include testing and code review)
- Tasks can be parallelized across multiple developers
- Critical fixes provide 60-70% of the benefit with 30% of the effort
- Focus on Phase 1 for maximum ROI
