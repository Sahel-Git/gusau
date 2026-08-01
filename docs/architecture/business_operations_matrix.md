# Business Operations Matrix

This matrix evaluates current status, missing features, UX gaps, architectural risks, dependencies, and business priorities for each module in the Business Workspace.

---

## 1. Operational Matrix

| Module | Current Status | Missing Features | UX Gaps | Architecture Risks | Dependencies | Priority |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Products** | Basic CRUD operational. | Duplicate, Archive, Deactivate, Search, Sort. | Large, scroll-heavy modal. Lack of upload progress. | Direct query by User ID. | `Listing` model | **High** |
| **Services** | Reusable CRUD from products. | Duplicate, Archive, Deactivate, Search, Sort. | UI shares product fields; lacks clean service-only flow. | Same as products. | `Listing` model | **High** |
| **Orders** | Read-only listing of items. | Accept/Reject order, dispatch status, tracking. | Table breaks on mobile. | Status changes not synced with logistics. | `OrderItem`, `Order` | **Medium** |
| **Quotes** | Basic response form. | Bid editing, custom proposal attachments. | Displays *all* quotes on platform (privacy leak). | Missing pagination. | `QuoteRequest`, `QuoteResponse` | **High** |
| **Wallet** | Withdrawal requests form. | Instant payout status, bank verification. | Lacks clear validation feedback. | Balance queries are heavy. | `Withdrawal` | **Medium** |
| **Analytics** | Static stat widgets. | Conversion rates, views tracking, CSV exports. | Lacks charts/visuals. | Recalculated on load without cache. | `Order`, `OrderItem` | **Low** |
| **Verification** | Reads trust levels. | Document uploads (CAC, address, ID). | Non-interactive. | None. | `Store` model | **Low** |
| **Settings** | Editing bank details. | Profile deletion, custom notification toggles. | No sidebar sections. | Direct db saves. | `Store` model | **Low** |
