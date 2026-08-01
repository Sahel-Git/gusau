# Navigation Ownership Map
## Document Date: July 26, 2026

This document records the ownership and boundaries of layout, sidebar, and dashboard components across the platform.

---

## 1. Ownership Layout Registry

| Component | Files | Owner | Design / Constraints |
|---|---|---|---|
| **Public Website Layout** | [app.blade.php](file:///c:/PROJECTS/gusau/resources/views/user/layouts/app.blade.php) | Public Marketplace | - Standard header with marketing categories.<br>- Public footer menu. |
| **Marketplace Workspace Layout** | [workspace.blade.php](file:///c:/PROJECTS/gusau/resources/views/user/layouts/workspace.blade.php) | Marketplace Workspace | - **No Left Sidebar**.<br>- Shared workspace header component.<br>- No footer. |
| **Business Workspace Layout** | [app.blade.php](file:///c:/PROJECTS/gusau/resources/views/components/layouts/app.blade.php) | Business Workspace | - Standard Left Sidebar.<br>- Shared workspace header component. |
| **Admin Workspace Layout** | [app.blade.php](file:///c:/PROJECTS/gusau/resources/views/admin/layouts/app.blade.php) | Admin Workspace | - Admin Left Sidebar.<br>- Restrictive role validation checks. |
| **Workspace Header Component** | [header.blade.php](file:///c:/PROJECTS/gusau/resources/views/components/workspace/header.blade.php) | Reusable Component | - Renders search, switcher, notifications, messages, and profile menu.<br>- Supports optional sidebar toggle. |
| **Workspace Switcher** | [workspace-switcher.blade.php](file:///c:/PROJECTS/gusau/resources/views/livewire/workspace-switcher.blade.php) | Workspace Registry | - Capability-aware option filtering.<br>- Resolved from `WorkspaceRegistry`. |

---

## 2. Rule 15 Compliance Details

- **Dashboard Independence**:
  - Marketplace Workspace owns `/user/dashboard` ([dashboard.blade.php](file:///c:/PROJECTS/gusau/resources/views/livewire/user/dashboard.blade.php)).
  - Business Workspace owns `/business` ([dashboard.blade.php](file:///c:/PROJECTS/gusau/resources/views/livewire/business/dashboard.blade.php)).
  - Administration Workspace owns `/admin/dashboard` ([dashboard.blade.php](file:///c:/PROJECTS/gusau/resources/views/livewire/admin/dashboard.blade.php)).
- **Layout Integrity**: No workspace borrows sidebars, layouts, or menus from another. Swapping layout components dynamically on the same URL is prohibited.
