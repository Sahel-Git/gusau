# Runtime Route Map
## Document Date: July 25, 2026

This document presents the authoritative routing ownership map for the SahelEnergy ecosystem, detailing route prefixes, workspace boundaries, resolvers, and redirection behaviors.

---

## 1. Routing Ownership Registry

| Path | Workspace Domain | Route Name | Resolver / Redirection Target | Redirect Type | Status |
|---|---|---|---|---|---|
| `/dashboard` | Compatibility Gateway | `dashboard` | `WorkspaceResolverInterface` &rarr; Workspace Dashboard | 302 Temporary | ✅ Resolved |
| `/user/dashboard` | Marketplace | `user.dashboard` | Direct layout load (No Sidebar) | None | ✅ Resolved |
| `/business` | Business Workspace | `business.dashboard` | Direct layout load (Business Sidebar) | None | ✅ Resolved |
| `/admin/dashboard` | Administration | `admin.dashboard` | Direct layout load (Admin Sidebar) | None | ✅ Resolved |
| `/user/orders` | Marketplace | `user.orders` | Customer purchases view (No Sidebar) | None | ✅ Resolved |
| `/user/saved-items` | Marketplace | `user.saved-items` | Customer saved listings (No Sidebar) | None | ✅ Resolved |

---

## 2. Redirect Discipline Constraints

1. **One-Redirect Policy (Rule 14)**: No request may undergo more than one application-level redirect before reaching the destination page.
2. **Deterministic switching**: Workspace切换 must resolve immediately to `/business` or `/user/dashboard` based on resolver state. Swapping layouts without changing URLs is strictly prohibited.
