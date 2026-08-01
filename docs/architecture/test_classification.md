# Test Failures Classification Register
## Document Date: July 25, 2026

This document registers and classifies all failing tests in the test suite following the implementation of the new Business Workspace architecture and route separation.

---

## 1. Summary of Failures

| Test File | Test Case | Classification | Rationale |
|---|---|---|---|
| `tests/Feature/DashboardTest.php` | `authenticated users can visit the dashboard` | **Category C** (Invalid Assumption) | The test assumes that `/dashboard` returns `200 OK` directly. Under the new architecture (Amendment 1), `/dashboard` is strictly a compatibility gateway that issues a `302` redirect to `/user/dashboard` (Marketplace) or `/business` (Business Workspace) based on the resolver. |
| `tests/Feature/Settings/ProfileUpdateTest.php` | `profile page is displayed` | **Category C** (Invalid Assumption) | The test assumes that `/settings/profile` directly displays the page (`200 OK`). In the separated workspace layout, `/settings/profile` is a compatibility helper that redirects (`302`) to the role-specific workspace URL (e.g. `/user/settings/profile` for standard users). |

---

## 2. Rationale & Action Plan

### A. Dashboard Route Test (`DashboardTest.php`)
- **Old Assumption**: Visiting `/dashboard` loads the dashboard view directly.
- **New Reality**: The route redirects to the active workspace dashboard.
- **Action Plan**: The test needs to be updated to assert a redirect to `/user/dashboard` or `/business` depending on user capability, rather than expecting a `200 OK` directly.

### B. Settings Route Test (`ProfileUpdateTest.php`)
- **Old Assumption**: `/settings/profile` renders the profile update form directly.
- **New Reality**: Workspace separation isolates profile settings under `/user/settings/profile` or `/business/settings`.
- **Action Plan**: The test should visit the workspace-isolated settings route (e.g., `/user/settings/profile`) directly or assert the 302 redirect from the compatibility helper.
