# Listing Management Audit: Products & Services

This document audits the lifecycle capabilities of the SahelEnergy Products and Services listing manager.

---

## 1. Lifecycle Capability Status

| Action | Supported | Details / Deficiencies |
| :--- | :--- | :--- |
| **Create** | ✅ Yes | Direct wizard creation, saves listings with `'pending'` status by default. |
| **Edit** | ✅ Yes | Modal form editing for all listing fields. |
| **Duplicate** | ❌ No | Missing. No cloning capability, forcing manual recreation for similar items. |
| **Archive** | ❌ No | Missing. No soft-archiving option. Items must be active or deleted. |
| **Deactivate** | ❌ No | Missing. No way to mark a listing as "draft" or "inactive" temporarily. |
| **Reactivate** | ❌ No | Missing. |
| **Delete** | ✅ Yes | Hard deletion from database is supported. |
| **Preview** | ❌ No | Missing. No draft storefront preview link exists. |
| **Search** | ❌ No | Missing. No text search input for listings. |
| **Filter** | ⚠️ Partial | Only supports filtering by listing type (`product` vs `service`). No category or status filters. |
| **Sort** | ❌ No | Missing. hardcoded to `latest()`. |
| **Bulk Action** | ❌ No | Missing. No checkboxes or bulk edit/delete actions. |

---

## 2. Listing Fields & Validation Rules

- **Products**: Requires `title`, `description`, `price`, `stock`, `category_id`.
- **Services**: Requires `title`, `description`, `price` (optional), `city`, `state`.
- **Images**: Bound to Livewire file uploads. Maximum size restricted to configuration variable.
