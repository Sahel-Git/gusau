# Mobile UX Audit: Business Workspace

This document evaluates the responsiveness, touch targets, and mobile interactions of the Business Workspace components.

---

## 1. Viewport Gaps & UX Friction Points

### Sidebar Collapse & Gestures
- **Status**: Responsive.
- **Issues**: Toggling the sidebar requires tapping the hamburger icon. There is no swipe-to-close gesture support, and the overlay backdrop does not block page scroll in some mobile browsers.

### Tables (Listings, Orders, Sales)
- **Status**: **Medium Friction**.
- **Issues**: Standard horizontal scrolling is enabled, but without a sticky primary column (e.g., product name/order ID) or sticky actions column, the user loses visual context when scrolling right to perform an action.

### Modals (Product/Service CRUD)
- **Status**: **High Friction**.
- **Issues**: The Create/Edit modal is very long. On mobile screens, it stretches beyond the viewport height. The save/cancel buttons scroll off-screen, making the form feel disconnected.

### Sticky Bottom Footers (Store Profile Wizard)
- **Status**: **High Friction**.
- **Issues**: The sticky navigation footer covers form input elements when the mobile virtual keyboard is active, resulting in scrolling lockups on small devices.

### Touch Targets
- **Status**: Fair.
- **Issues**: Interactive elements (checkboxes in service coverage, status selects, delete buttons) occasionally fall below the recommended 44x44px touch target guidelines, making them prone to misclicks.

---

## 2. Recommendations for Implementation

1. **Sticky Columns**: Apply `left-0 bg-white sticky z-10` to the primary ID/Title column in all workspace tables.
2. **Fixed Modal Footer**: Pin the save/cancel actions container to the bottom of listing modals on mobile viewports.
3. **Keyboard-Safe Wizard Layout**: Adjust the CSS positioning of the wizard bottom bar from `fixed` to `sticky` relative to the wrapper context, or hide it dynamically when focus is held on text fields.
