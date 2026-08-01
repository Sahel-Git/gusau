# Business Navigation Audit

This document verifies that every required Business Workspace module has a valid route, is mapped in the sidebar registry, and is fully reachable.

---

## Route & Sidebar Alignment

| Module Name | Route Name | Sidebar ID | Status |
| :--- | :--- | :--- | :--- |
| **Dashboard** | `business.dashboard` | `business.dashboard` | ✅ Reachable |
| **Products** | `business.products` | `business.products` | ✅ Reachable |
| **Services** | `business.services` | `business.services` | ⚠️ Missing Route/Sidebar Link (To be added) |
| **Quotes** | `business.quotes.index` | `business.quotes` | ✅ Reachable |
| **Orders** | `business.orders.index` | `business.orders` | ✅ Reachable |
| **Wallet** | `business.wallet` | `business.wallet` | ✅ Reachable |
| **Analytics** | `business.analytics` | `business.analytics` | ✅ Reachable |
| **Verification** | `business.verification` | `business.verification` | ✅ Reachable |
| **Store Profile** | `business.store` | `business.store` | ✅ Reachable |
| **Settings** | `business.settings` | `business.settings` | ✅ Reachable |

---

## Resolution Strategy
1. Expose `Volt::route('/services', 'business.products')->name('services')` in `routes/web.php`.
2. Add `business.services` item to `NavigationRegistry.php` referencing route `business.services`.
3. Auto-detect `services` view on mount in `products.blade.php`.
