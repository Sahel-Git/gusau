# Forensic Audit: Business Dashboard

This document details the forensic audit of the SahelEnergy Business Dashboard (`dashboard.blade.php`), identifying dead widgets, placeholder content, visual hierarchy issues, and UX inconsistencies.

---

## 1. Metric Widget Audit

### Total Revenue
- **Status**: Operational.
- **Source**: Calculated using completed `OrderItem` prices.
- **Issues**: None.

### Total Sales
- **Status**: Operational.
- **Source**: Count of completed orders.
- **Issues**: None.

### Active Offerings
- **Status**: Operational.
- **Source**: Count of approved listings (products + services).
- **Issues**: None.

### Open Quotes
- **Status**: **Defective/Privacy Risk**.
- **Source**: `QuoteRequest::where('status', 'active')->count()`.
- **Issues**: Queries the entire platform's open requests instead of filtering by the vendor's matching category or service area (Sokoto/Zamfara). This is a data leak and irrelevant to the vendor.

### Won Projects
- **Status**: Operational.
- **Source**: Count of accepted `QuoteResponse` records for the authenticated user.
- **Issues**: None.

### Store Views
- **Status**: **Placeholder/Dead Widget**.
- **Source**: Hardcoded to `0` in `BusinessDashboardService.php`.
- **Issues**: Displays static zero. Needs integration with a page views tracking system or graceful deprecation.

### Expiring Opportunities
- **Status**: **Placeholder/Dead Widget**.
- **Source**: Hardcoded to `0`.
- **Issues**: Static placeholder. Should query quotes expiring within 48 hours or be removed.

---

## 2. Component & Layout Audit

### Recent Sales
- **Status**: Operational.
- **Issues**: Table cells do not wrap well on mobile, and the status badge is styled statically using `zinc-800`.
- **Empty State**: Renders a clean box but lacks a call-to-action (CTA) to create listings or promote storefront.

### Quote Centre Widget
- **Status**: Operational.
- **Issues**: Duplicates the metrics displayed in the top row stats (Open Quotes, Won Projects, Pending Responses). This leads to information redundancy.

---

## 3. Visual & Responsive Hierarchy

- **Spacing**: The grid layout transitions abruptly from 1 column on mobile to 2 columns on tablet and 3 columns on desktop. Spacing is tight on smaller screens.
- **Action Hierarchy**: There is no dedicated "Quick Actions" panel for common operations (e.g. Add Product, View Wallet, Update Availability).
