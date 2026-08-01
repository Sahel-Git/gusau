# Marketplace Workspace Layout Audit
## Date: July 26, 2026

This document presents the layout boundaries and classifications after the Sprint 6.9.5A refactoring, adhering strictly to the **Workspace Layout Rule** and **Workspace Shell Principle**.

---

## 1. Workspace Layout Rule
- **Public website pages** may never inherit Workspace layouts.
- **Workspace pages** may never inherit Website layouts.
- Mixing layouts or dynamically guessing layouts on the same URL route is strictly prohibited.

---

## 2. Layout Classifications

### Public Website Pages
These pages serve anonymous and browsing users, rendering the website header, navigation menu, and footer.
- **Layout**: `user.layouts.app`
- **Pages**:
  - Homepage (`/`)
  - Products Discovery (`/products`)
  - Services Discovery (`/services`)
  - Product/Service Details (`/listing/{slug}`)
  - FAQ (`/faq`)
  - Contact Page (`/contact`)
  - CMS Pages (e.g., `/about-us`, `/privacy-policy`, etc.)

### Marketplace Workspace Pages (Authenticated Client Area)
These pages serve authenticated clients within their customer control centre workspace, rendering no sidebar and no public website footer, utilizing the reusable workspace header.
- **Layout**: `user.layouts.workspace`
- **Pages Migrated**:
  - Marketplace Dashboard (`/user/dashboard`)
  - Customer Orders Index (`/user/orders`)
  - Customer Saved Items (`/user/saved-items`)
  - Profile Settings (`/user/settings/profile`)
  - Password Settings (`/user/settings/password`)
  - Appearance Settings (`/user/settings/appearance`)

### Business Workspace Pages (Authenticated Business Area)
These pages serve business partners managing their products, services, and transactions, rendering the left sidebar navigation, with no footer, utilizing the reusable workspace header.
- **Layout**: `components.layouts.app` (which loads `components/layouts/app/sidebar.blade.php`)
- **Pages**:
  - Business Dashboard (`/business`)
  - Business Products (`/business/products`)
  - Orders Index (`/business/orders`)
  - Orders Detail (`/business/orders/{id}`)
  - Quotes Index (`/business/quotes`)
  - Quotes Respond (`/business/quotes/{id}/respond`)
  - Wallet (`/business/wallet`)
  - Analytics (`/business/analytics`)
  - Verification (`/business/verification`)

### Administration Pages
These pages serve administrators, rendering the admin-specific sidebar, with no footer.
- **Layout**: `admin.layouts.app`
- **Pages**:
  - Admin Dashboard (`/admin/dashboard`)
  - Admin Users/Vendors/Orders Management

---

## 3. Verification & Performance Checklist

- [x] **No Public Website Footer**: Audited and verified that `user.layouts.workspace` does not contain `@include('user.partials.footer')` or any other footer elements.
- [x] **No Marketing Navigation**: Audited and verified that `user.layouts.workspace` does not contain homepage navigation menus.
- [x] **Workspace Header Present**: Reusable component `<x-workspace.header>` is shared across Marketplace and Business workspaces.
- [x] **Test Compliance**: All 35 tests verified green.
