# Business Capability Matrix

This document defines what unlocks each major business feature, detailing current rules, expected architectural rules, and conflicts.

---

## Capability Mapping

| Business Feature | Current Rule | Expected Rule | Conflict / Resolution |
| :--- | :--- | :--- | :--- |
| **Product Management** | Checks `$store->isActive()`. Status is `'pending'` by default, so it blocks users even if profile is 100% complete. | Accessible once `business` capability exists and profile is completed (`profile_completion >= 100`). | **Conflict**: Lack of automatic status transition on profile completion. **Resolution**: Transition status to `'active'` when profile completion hits 100%. |
| **Service Management** | Same as products. Also, navigation was missing from the sidebar, making the page unreachable. | Accessible once `business` capability exists and profile is completed. | **Conflict**: Route and navigation link missing. **Resolution**: Expose `/business/services` route and register it in `NavigationRegistry`. |
| **Quotes** | Checks `$hasStore`. Allows bidding for any user with a store. | Accessible once `business` capability exists and profile is completed. | **Conflict**: None. Fully accessible for onboarding. |
| **Orders** | Checks `$hasStore`. | Accessible once `business` capability exists. | **Conflict**: None. |
| **Wallet** | Checks `$hasStore`. | Accessible once `business` capability exists. | **Conflict**: None. |
| **Analytics** | Checks `$hasStore`. | Accessible once `business` capability exists. | **Conflict**: None. |
