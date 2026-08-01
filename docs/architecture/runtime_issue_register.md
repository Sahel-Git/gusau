# Runtime Issue Register

This register tracks release-blocking bugs in the Business Workspace lifecycle and service navigation.

---

## Blocker Registry

### 1. Product Manager Active Store Block
- **ID**: `RUN-001`
- **Component**: Product Manager (`products.blade.php`)
- **Description**: Activated businesses with 100% complete profiles are blocked from adding listings with error: *"Your store is currently not active."*
- **Root Cause**: Store status remains `'pending'` and is never updated to `'active'` automatically upon completing the wizard.
- **Resolution**: Trigger auto-transition of store status to `'active'` when `profile_completion >= 100` inside the profile wizard's `autoSave()`.

### 2. Service Manager Action Disappeared
- **ID**: `RUN-002`
- **Component**: Sidebar navigation / `products.blade.php`
- **Description**: No route or navigation link exists for Services, hiding the "+ Add Service" button and service listings.
- **Root Cause**: Missing `/business/services` route and `NavigationRegistry` entry; default filter on `/business/products` locks users into products.
- **Resolution**: Add the services route, sidebar navigation link, path detection in `products.blade.php`, and a tab switcher to toggle filters.
