# Business Workspace — Architecture Dependency Map
## Living Document | Last Updated: Sprint 6.9.2

> [!IMPORTANT]
> This document is the permanent, canonical reference for the Business Workspace domain boundary.
> It MUST be updated at the end of every sprint that modifies a Business Workspace page.

---

## Domain Boundaries

```
Business Workspace
│
├── FOUNDATION (FROZEN)
│   ├── BusinessContext         → app/Services/BusinessContext.php
│   ├── BusinessState           → app/DataObjects/BusinessState.php
│   ├── BusinessDashboardService→ app/Services/BusinessDashboardService.php
│   └── BusinessDashboardViewModel → app/ViewModels/BusinessDashboardViewModel.php
│
├── MIGRATED PAGES (Sprint 6.9.1 – 6.9.2) ✅
│   ├── Dashboard
│   ├── Store Profile
│   ├── Settings
│   ├── Products (Business Assets)
│   └── Orders (Index + Detail)
│
└── PENDING MIGRATION (Sprint 6.9.3) ⚠️
    ├── Analytics
    ├── Wallet
    └── Quote Centre (Index + Respond)
```

---

## Per-Page Dependency Matrix

### ✅ Dashboard
**Route**: `business.dashboard`
**File**: [`business/dashboard.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/dashboard.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/dashboard.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext`, `BusinessDashboardService` | ✅ Clean |
| **ViewModels** | `BusinessDashboardViewModel` | ✅ Clean |
| **Models** | None (resolved via service) | ✅ Clean |
| **Shared Components** | **ZERO** | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

---

### ✅ Store Profile
**Route**: `business.store`
**File**: [`business/store.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/store.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/store.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext` | ✅ Clean |
| **ViewModels** | None | — |
| **Models** | `Store` (direct, guarded by context state) | ✅ Acceptable |
| **Shared Components** | **ZERO** | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

---

### ✅ Settings
**Route**: `business.settings`
**File**: [`business/settings.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/settings.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/settings.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext` | ✅ Clean |
| **ViewModels** | None | — |
| **Models** | `Store` (direct, guarded by context state) | ✅ Acceptable |
| **Shared Components** | **ZERO** | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

---

### ✅ Products (Business Assets)
**Route**: `business.products`
**File**: [`business/products.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/products.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/products.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext` | ✅ Clean |
| **ViewModels** | None | — |
| **Models** | `Listing`, `Category`, `Setting`, `Store` | ✅ Acceptable |
| **Shared Components** | **ZERO** (replaced `shared.listing-manager`) | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

---

### ✅ Orders — Index
**Route**: `business.orders`
**File**: [`business/orders/index.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/orders/index.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/orders/index.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext` | ✅ Clean |
| **ViewModels** | None | — |
| **Models** | `OrderItem`, `Order` (via whereHas, explicit `store_id` FK) | ✅ Acceptable |
| **Shared Components** | **ZERO** (replaced `shared.orders.index`) | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

---

### ✅ Orders — Detail
**Route**: `business.orders.show`
**File**: [`business/orders/show.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/orders/show.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/orders/show.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext` | ✅ Clean |
| **ViewModels** | None | — |
| **Models** | `Order` (with `user`), `OrderItem` (with `listing`) | ✅ Acceptable |
| **Shared Components** | **ZERO** (replaced `shared.orders.show`) | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

---

### ✅ Analytics
**Route**: `business.analytics`
**File**: [`business/analytics.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/analytics.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/analytics.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext` | ✅ Clean |
| **ViewModels** | None | — |
| **Models** | `OrderItem` (filtered by explicit `store_id`), `Order` | ✅ Clean |
| **Shared Components** | **ZERO** (replaced `shared.analytics`) | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

---

### ✅ Wallet
**Route**: `business.wallet`
**File**: [`business/wallet.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/wallet.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/wallet.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext` | ✅ Clean |
| **ViewModels** | None | — |
| **Models** | `OrderItem` (by explicit `store_id`), `Withdrawal` (by `vendor_id` schema compliance) | ✅ Clean |
| **Shared Components** | **ZERO** (replaced `shared.wallet`) | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

---

### ✅ Quote Centre — Index
**Route**: `business.quotes.index`
**File**: [`business/quotes/index.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/quotes/index.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/quotes/index.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext` | ✅ Clean |
| **ViewModels** | None | — |
| **Models** | `QuoteRequest` | ✅ Clean |
| **Shared Components** | **ZERO** (replaced `shared.quotes.index`) | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

---

### ✅ Quote Centre — Respond
**Route**: `business.quotes.respond`
**File**: [`business/quotes/respond.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/quotes/respond.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/quotes/respond.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext` | ✅ Clean |
| **ViewModels** | None | — |
| **Models** | `QuoteRequest`, `QuoteResponse` (vendor_id schema compliance) | ✅ Clean |
| **Shared Components** | **ZERO** (replaced `shared.quotes.respond`) | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

---

### ✅ Business Verification
**Route**: `business.verification`
**File**: [`business/verification.blade.php`](file:///c:/PROJECTS/gusau/resources/views/livewire/business/verification.blade.php)

| Layer | Dependency | Status |
|---|---|---|
| **Volt Component** | `business/verification.blade.php` | ✅ Standalone |
| **Services** | `BusinessContext` | ✅ Clean |
| **ViewModels** | None | — |
| **Models** | None (metadata check from context state) | ✅ Clean |
| **Shared Components** | **ZERO** | ✅ Clean |
| **External Services** | None | — |
| **Prohibited Patterns** | `Auth::user()->store` | ✅ None found |

## Summary — Sprint 6.9.3 State

| Page | shared.* Free | BusinessContext | Business Language | Status |
|---|---|---|---|---|
| Dashboard | ✅ | ✅ | ✅ | ✅ Complete |
| Store Profile | ✅ | ✅ | ✅ | ✅ Complete |
| Settings | ✅ | ✅ | ✅ | ✅ Complete |
| Products | ✅ | ✅ | ✅ | ✅ Complete |
| Orders (Index) | ✅ | ✅ | ✅ | ✅ Complete |
| Orders (Detail) | ✅ | ✅ | ✅ | ✅ Complete |
| Analytics | ✅ | ✅ | ✅ | ✅ Complete |
| Wallet | ✅ | ✅ | ✅ | ✅ Complete |
| Quotes (Index) | ✅ | ✅ | ✅ | ✅ Complete |
| Quotes (Respond) | ✅ | ✅ | ✅ | ✅ Complete |
| Verification | ✅ | ✅ | ✅ | ✅ Complete |

**Completion: 11 of 11 pages migrated (100%).**

---

## Permanent Engineering Rules

> [!IMPORTANT]
> The following rules are non-negotiable and apply to ALL future Business Workspace development.

1. **Rule 1: No copy-paste migration.**
   Reconstruct the Business Workspace implementation using the existing domain logic as a reference, while preserving behavior. Do not duplicate legacy UI structure, obsolete state handling, or Vendor-specific assumptions.

2. **Rule 2: BusinessContext remains the only lifecycle authority.**
   Every Business page that performs store-related queries MUST call `BusinessContext::getState()` first. Do not use direct `$store`, `$listing`, or `$wallet` checks for lifecycle authorization.

3. **Rule 3: No Business page may instantiate another Business page.**
   Business modules/pages communicate only through Services, Repositories, Models, and Events. Never directly invoke/embed one business page component within another.

4. **Rule 4: No Business page may directly access `Auth::user()->store`.**
   All store resolution flows through `BusinessContext`.

5. **Rule 5: No `livewire:shared.*` embeds in Business Workspace pages.**
   Each Business page is a self-contained, standalone Volt component.

6. **Rule 6: No backward dependencies into the Business Workspace.**
   Shared components MUST NOT import or depend on Business-domain classes.

7. **Rule 7: Foundation classes are permanently frozen.**
   `BusinessContext`, `BusinessState`, `BusinessDashboardService`, `BusinessDashboardViewModel` must not be modified without an explicit Architecture Review sprint.

8. **Rule 8: Business language throughout.**
   No UI label, class name, variable name, or comment in Business Workspace pages may use the term "Vendor". Use: Business, Business Profile, Business Assets, Business Workspace, Quote Centre.

9. **Rule 9: Database `vendor_id` columns persist.**
   Keep `vendor_id` schema database columns as-is for now; defer schema renaming to a future database modernization sprint. Use business-friendly variable names in PHP code and UI.
