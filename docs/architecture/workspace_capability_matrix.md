# Workspace Capability Matrix
## Document Date: July 25, 2026

This document defines the capability requirements and visibility rules for all workspaces inside the SahelEnergy platform.

---

## 1. Capability & Workspace Matrix

| Workspace | Workspace ID | Required Capability | Required Role | Accessible By |
|---|---|---|---|---|
| **Marketplace** | `marketplace` | None (Baseline) | None | All authenticated users. |
| **Business Workspace** | `business` | `business` | `vendor` (Implicit) | Users possessing the `business` capability or user accounts with the legacy `vendor` role. |
| **Administration** | `admin` | None | `admin` | Only administrators. |

---

## 2. Dynamic Discovery Visibility Rules

- **Workspace Registry**: The `WorkspaceRegistry` acts as the single source of truth for visibility checking.
- **Selectable Workspaces**: The workspace switcher displays only the workspaces returned by `WorkspaceRegistry::getAvailableWorkspacesForUser(Auth::user())`.
- **Security Guard**:
  - Non-administrators can never view or select the **Administration** workspace option.
  - Users without the `business` capability (or `vendor` role) can never view or select the **Business Workspace** option.
  - Active workspace validation is enforced at the middleware level, preventing unauthorized deep links or direct URL entry.
