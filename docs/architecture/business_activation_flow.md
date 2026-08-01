# Business Activation Flow Audit

This document traces where and how the store status is evaluated and changed in the SahelEnergy ecosystem.

---

## Store Status Evaluations

### 1. `Store->isActive()`
- **Where**: `app/Models/Store.php` (line 74)
- **Why**: Used as the primary gate to allow or deny listing creation, order processing, and storefront display.
- **Who changes it**: Currently only modified during manual review/verification or in testing.
- **Validity**: **Highly Valid**. It is the single authoritative method for store operational status.

### 2. `BusinessContext->isVerified()`
- **Where**: `app/Services/BusinessContext.php` (line 57)
- **Why**: Evaluates whether the store is active, setting workspace publish and trade flags.
- **Validity**: **Highly Valid**. Exposes the model-level `isActive()` state to controllers and middleware.

### 3. `products.blade.php` check
- **Where**: `resources/views/livewire/business/products.blade.php` (lines 120, 289, 309)
- **Why**: Redirects or flashes errors if the store is not active.
- **Validity**: **Valid**, but depends on the store model status transition.

---

## Core Operational State Transition

The business becomes operational under the following conditions:
1. `User` has `business` capability.
2. `Store` is created.
3. `profile_completion` score reaches `100%`.
4. Status transitions from `'pending'` to `'active'` in `autoSave()`.
5. No manual verification (CAC/ID) is required to publish or trade.
