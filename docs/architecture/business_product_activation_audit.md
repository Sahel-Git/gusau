# Business Product Activation Audit

This document traces the exact gates, policies, and conditions surrounding the Product Manager, explaining why it blocks complete/activated stores.

---

## Access Control & Gating Audit

### 1. Route Middleware
- **Route**: `business.products`
- **Gating**: Protected by `capability:business`. This only checks if the user has the business workspace capability.

### 2. View Gating (Listing View / Modals)
- **File**: `resources/views/livewire/business/products.blade.php`
- **Line 120 (listings reload)**:
  `if (!$user->isAdmin() && (!$store || !$store->isActive()))`
- **Line 289 (listing creation)**:
  ```php
  $store = Store::find($this->storeId);
  if (!$store || !$store->isActive()) {
      session()->flash('error', 'Your store is currently not active. You cannot add listings.');
      return;
  }
  ```
- **Line 309 (editing)**:
  `if (!$user->isAdmin() && (!$store || !$store->isActive()))`

### 3. Policy / Gate
- None. Access is controlled directly at the view layer using `$store->isActive()`.

---

## Root Cause of Blockage
- The `isActive()` method on the `Store` model returns `$this->status === 'active'`.
- Upon initial self-service activation of a business, the created `Store` is set to `status = 'pending'`.
- The wizard profile completion does not automatically transition the store's status to `'active'` when the profile reaches 100%, causing the store to remain locked in the `'pending'` state indefinitely.
- Because of this, `$store->isActive()` evaluates to `false`, throwing the active store block message in the Product Manager.
