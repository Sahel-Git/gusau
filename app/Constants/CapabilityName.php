<?php

/*
----------------------------------
SETP Phase 4 — Enterprise Refinement
Purpose
Canonical capability name constants.
All capability references MUST use these constants.
Never use raw strings like 'business' in application code.
One typo in a raw string silently breaks authorization.

Blueprint Reference
Phase 4 — Section 20 (Naming Convention)

Enterprise Rule
All capabilities use lowercase snake_case.
Never rename. Never delete. Only deprecate.
----------------------------------
*/

namespace App\Constants;

final class CapabilityName
{
    // ── Phase 4 ──────────────────────────────────────────────
    public const BUSINESS = 'business';

    // ── Future Capabilities (Phase 6+) ───────────────────────
    // public const INSTALLER      = 'installer';
    // public const ACADEMY        = 'academy';
    // public const FINANCE        = 'finance';
    // public const GOVERNMENT     = 'government_partner';
    // public const PARTNER        = 'partner';

    // ── Business Sub-Capabilities (Future) ───────────────────
    // public const SELL_PRODUCTS   = 'sell_products';
    // public const OFFER_SERVICES  = 'offer_services';
    // public const MANAGE_STORE    = 'manage_store';

    /**
     * Cache Time-To-Live for capability lookups.
     * Official TTL: 30 minutes.
     * Cache is busted immediately on grant/revoke via bustCapabilityCache().
     */
    public const CACHE_TTL_MINUTES = 30;

    /**
     * Planned capability hierarchy (documentation only — not enforced in DB yet).
     *
     * BUSINESS
     *     ├── SELL_PRODUCTS
     *     ├── OFFER_SERVICES
     *     └── MANAGE_STORE
     *
     * INSTALLER
     *
     * ACADEMY
     *
     * FINANCE
     *
     * PARTNER
     *
     * GOVERNMENT
     */
}
