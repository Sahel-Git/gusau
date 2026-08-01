# Business Workspace Lifecycle Audit

This document audits the access control configurations, required capabilities, store states, and policies for every module in the SahelEnergy Business Workspace.

---

## Module Audit Registry

### 1. Business Dashboard
- **Route**: `/business`
- **Required Capability**: `business` (granted to user)
- **Required Store State**: Optional (handles empty state and prompts the user to create a store if missing).
- **Required Profile Completion**: `0%` (not gated)
- **Required Verification**: `unverified` (accessible by any activated business)
- **Middleware Used**: `auth`, `verified`, `capability:business`
- **Policy Used**: None
- **Gate Used**: None

### 2. Product Manager (Products View)
- **Route**: `/business/products` (defaults to `filter=product`)
- **Required Capability**: `business` (granted to user)
- **Required Store State**: Must exist and be active (`$store->isActive() === true`) to manage or add listings.
- **Required Profile Completion**: `100%` (required to make store active)
- **Required Verification**: `unverified` (does not require CAC or ID verification)
- **Middleware Used**: `auth`, `verified`, `capability:business`
- **Policy Used**: None
- **Gate Used**: None

### 3. Service Manager (Services View)
- **Route**: `/business/services` (Volt mapping to same products component with `filter=service`)
- **Required Capability**: `business` (granted to user)
- **Required Store State**: Must exist and be active (`$store->isActive() === true`) to manage or add listings.
- **Required Profile Completion**: `100%` (required to make store active)
- **Required Verification**: `unverified` (does not require CAC or ID verification)
- **Middleware Used**: `auth`, `verified`, `capability:business`
- **Policy Used**: None
- **Gate Used**: None

### 4. Orders Centre
- **Route**: `/business/orders`
- **Required Capability**: `business` (granted to user)
- **Required Store State**: Must exist (`$hasStore === true`).
- **Required Profile Completion**: `0%` (non-gated at page level; handles empty states)
- **Required Verification**: `unverified`
- **Middleware Used**: `auth`, `verified`, `capability:business`
- **Policy Used**: None
- **Gate Used**: None

### 5. Quote Centre
- **Route**: `/business/quotes`
- **Required Capability**: `business` (granted to user)
- **Required Store State**: Must exist (`$hasStore === true`).
- **Required Profile Completion**: `0%` (handles empty states)
- **Required Verification**: `unverified`
- **Middleware Used**: `auth`, `verified`, `capability:business`
- **Policy Used**: None
- **Gate Used**: None

### 6. Wallet & Payouts
- **Route**: `/business/wallet`
- **Required Capability**: `business` (granted to user)
- **Required Store State**: Must exist (`$hasStore === true`).
- **Required Profile Completion**: `0%` (handles empty state)
- **Required Verification**: `unverified`
- **Middleware Used**: `auth`, `verified`, `capability:business`
- **Policy Used**: None
- **Gate Used**: None

### 7. Analytics
- **Route**: `/business/analytics`
- **Required Capability**: `business` (granted to user)
- **Required Store State**: Must exist (`$hasStore === true`).
- **Required Profile Completion**: `0%` (handles empty state)
- **Required Verification**: `unverified`
- **Middleware Used**: `auth`, `verified`, `capability:business`
- **Policy Used**: None
- **Gate Used**: None

### 8. Verification (Trust)
- **Route**: `/business/verification`
- **Required Capability**: `business` (granted to user)
- **Required Store State**: Must exist (`$hasStore === true`).
- **Required Profile Completion**: `0%` (renders progressive trust level metrics)
- **Required Verification**: `unverified` (used to request progressive verification)
- **Middleware Used**: `auth`, `verified`, `capability:business`
- **Policy Used**: None
- **Gate Used**: None

### 9. Store Profile Wizard
- **Route**: `/business/store`
- **Required Capability**: `business` (granted to user)
- **Required Store State**: Optional (creates new store if missing)
- **Required Profile Completion**: `0%` (acts as the entry point to complete profile)
- **Required Verification**: `unverified`
- **Middleware Used**: `auth`, `verified`, `capability:business`
- **Policy Used**: None
- **Gate Used**: None

### 10. Settings
- **Route**: `/business/settings`
- **Required Capability**: `business` (granted to user)
- **Required Store State**: Must exist (`$hasStore === true`).
- **Required Profile Completion**: `0%`
- **Required Verification**: `unverified`
- **Middleware Used**: `auth`, `verified`, `capability:business`
- **Policy Used**: None
- **Gate Used**: None
