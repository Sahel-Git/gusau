# Business Profile & Trust Foundation Blueprint — Sprint 7.1
## Document Date: July 29, 2026
## Status: Approved for Implementation

This blueprint outlines the complete architecture, data model, UX flows, and implementation roadmap for the **Business Profile & Trust Foundation** within the SahelEnergy Ecosystem.

---

## 1. Product Philosophy & Core Principles

SahelEnergy serves diverse businesses across Northern Nigeria. Because formal credentials (like CAC registration, utility bills, or commercial office addresses) are not universally held by legitimate service providers and local retailers in this region, the platform treats trust as a **progressive asset** rather than a rigid onboarding gate.

### Core Principles
1. **Progressive Trust Verification**: Businesses can activate and start trading immediately. Trust scores and verification levels are earned progressively.
2. **Hybrid Business Model**: Every business model is assumed to handle **Products, Services, or Both**. The profile architecture, dashboard, and public profiles natively support this hybrid duality.
3. **Mobile First**: Workflows are fully responsive and optimized starting from the mobile screen up to wide desktop screens.
4. **Low-Digital-Literacy Design**: Multi-step wizard structures, small guided steps, auto-saves, and inline helpers are preferred over long, intimidating forms.

### Permanent Rule: Business Profile Rule
The Business Profile is the single authoritative source for all business identity, operational, trust, and public profile information. No other module may duplicate or independently maintain business identity data. Products, Services, Quotes, Orders, Search, and future Public Profiles must resolve business information through the Store model and BusinessContext.

---

## 2. Business Profile Information Architecture

The Business Profile is divided into 10 structured sections to balance rich discovery information with clean readability:

```mermaid
graph TD
    Profile[Business Profile] --> Sec1[1. Core Identity]
    Profile --> Sec2[2. Operations]
    Profile --> Sec3[3. Contact Details]
    Profile --> Sec4[4. Location Details]
    Profile --> Sec5[5. Business Story]
    Profile --> Sec6[6. Customer Interaction]
    Profile --> Sec7[7. Trust Overview]
    Profile --> Sec8[8. Social & Web Presence]
    Profile --> Sec9[9. Customer Reputation]
    Profile --> Sec10[10. Platform Status]
```

### Information Hierarchy & Section Breakdown

1. **Section 1: Core Identity**
   - **Business Name** (String, Required)
   - **Business Logo** (Image Path, Required - standard dimensions)
   - **Business Cover Photo** (Image Path, Optional)
   - **Business Gallery** (Placeholder for future Sprint - showcase of installations, projects, store photos)
   - **Business Category** (Relationship, Required - e.g., Solar Installer, Retailer)
   - **Business Specializations** (Array/JSON, Optional - e.g., Residential Solar, Inverter Repair, Panel Cleaning)
2. **Section 2: Operations**
   - **Business Type** (Array/JSON, Required - e.g., Retail Shop, Installer, Distributor)
   - **Trade Mode** (Enum, Required - Products, Services, or Both)
   - **Operating Hours** (JSON Array, e.g., Mon-Fri, 08:00 - 17:00)
   - **Service Radius** (String, Required - e.g., Within Gusau, Within 20 km, Entire Zamfara, Northwest Nigeria)
   - **Service Coverage Areas** (JSON Array, e.g., Gusau, Sokoto, Talata Mafara)
   - **Operational Flags**:
     - Emergency Service (Boolean)
     - Home Service (Boolean)
     - Walk-in (Boolean)
     - Quote Acceptance (Boolean)
3. **Section 3: Contact Details**
   - **Primary Phone** (String, Required)
   - **Secondary Phone** (String, Optional)
   - **WhatsApp Number** (String, Optional)
   - **Email Address** (String, Optional)
   - **Preferred Contact Method** (Enum, Required - Phone, WhatsApp, Email)
4. **Section 4: Location Details**
   - **State** (String, Required - e.g., Sokoto, Zamfara)
   - **LGA** (String, Required)
   - **Town/District** (String, Optional)
   - **Street Address** (String, Optional)
   - **GPS Coordinates / Map Pin** (String/Decimal, Future-ready placeholder)
5. **Section 5: Business Story**
   - **About Business** (Text, Required - short overview of operations)
   - **Mission** (Text, Optional)
   - **Experience** (Integer, Required - years in operation)
6. **Section 6: Customer Interaction**
   - **Contact Priority** (Array, e.g., WhatsApp first, then Call)
7. **Section 7: Trust Overview (Informational Mode)**
   - **Profile Completion Score** (Percentage - calculated by engine but displayed simply as progress)
   - **Trust Level Indicators** (Progressive stages badge)
8. **Section 8: Social & Web Presence**
   - **Social Links** (JSON/Strings - Facebook, Instagram, LinkedIn, Website. *Hidden automatically if empty*)
9. **Section 9: Customer Reputation (Reserved for Future Sprint)**
   - Future placeholders for: Reviews, Ratings, Completed Jobs, Response Rate, Response Time, Completion Rate.
10. **Section 10: Platform Status (System Generated)**
    - **Active state, suspension flags, capability status, verification audit timestamps**.

---

## 3. Business Profile Dual Views

### Internal Owner View (Editable Dashboard Settings)
Allows the business owner to update and manage all administrative and operational settings via a step-by-step progress wizard with Auto-Save and Resume capability.

### Public Customer View (Trust & Discovery Profile)
Renders a clean, verified display optimized for buying confidence. Located at `/business/{slug}` (Google indexable, shareable landing page).
- **Identity Banner**: Logo, Cover Photo, Category, and Verified Status Badge.
- **Trust level indicators** (Trust Level Badge).
- **Core Interactions**: Direct Call buttons, WhatsApp direct chat link, and Quote Request CTA based on Preferred Contact Method.
- **Operational Metrics**: Active listings (Products/Services), Years Active, and Service Coverage radius details.
- **Social & Story**: About Business, Mission, Experience, and social links.

---

## 4. Database Impact Assessment

To preserve the clean database design, we reuse existing fields on the `stores` table where possible and plan extensions in a backward-compatible manner.

### 1. Reusable Columns (Currently in `stores` table)
- `user_id` -> Link to `users` owner.
- `name` -> Business name.
- `slug` -> URL slug.
- `bio` -> Description / bio.
- `logo_path` -> Business logo.
- `banner_path` -> Cover / banner image.
- `state` -> State selection.
- `city` -> City/town selection.
- `status` -> Status (`pending`, `active`, `suspended`).
- `is_verified` & `verification_status` -> Trust states.
- `contact` -> Primary contact phone.

### 2. Proposed New Columns (Backward-compatible migration plan)
To support the expanded parameters, we will add the following columns to the `stores` table in a future migration:
- `business_types` (JSON, Nullable)
- `specializations` (JSON, Nullable)
- `lga` (String, Nullable)
- `street_address` (Text, Nullable)
- `gps_coordinates` (String, Nullable)
- `whatsapp_number` (String, Nullable)
- `secondary_phone` (String, Nullable)
- `email` (String, Nullable)
- `preferred_contact_method` (String, Default 'phone')
- `operating_hours` (JSON, Nullable)
- `operating_flags` (JSON, Nullable)
- `experience_years` (Integer, Nullable)
- `about_business` (Text, Nullable)
- `mission` (Text, Nullable)
- `service_radius` (String, Nullable)
- `service_coverage` (JSON, Nullable)
- `social_presence` (JSON, Nullable)
- `profile_completion` (Integer, Default 0)

*Note: No migration files will be created in this planning phase. Database queries will fallback to default states safely.*

---

## 5. Business Trust Architecture & Progressive Trust Model

The Progressive Trust model ensures new businesses can list products/services and receive quotes without document approvals. Trust is built progressively over 5 levels:

```
[Marketplace Member]
      ↓ (Completes business activation form)
[Business Activated]   <-- Full access to listing products/services, receiving quotes
      ↓ (Completes Business Profile to 100% & validates phone)
[Identity Verified]    <-- Trusted badge, higher display rank
      ↓ (Local representative site visit / physical coordinate verify)
[Location Verified]    <-- Premium badge, escrow eligibility
      ↓ (Corporate registration document audit: CAC)
[Verified Business]    <-- Verified Corporate status, institutional contracts
```

### Profile Completion Engine
The profile completion percentage is dynamically calculated by weighting sections as follows:
- **Core Identity**: **25%**
- **Contact Details**: **20%**
- **Location Details**: **20%**
- **Operations & Flags**: **15%**
- **Business Story**: **10%**
- **Service Coverage & Radius**: **10%**

---

## 6. UI/UX Onboarding & Layout Proposal

The form is presented in a **Progressive Accordion Wizard** with **Auto-Save Capability** and a prominent progress bar visible at every step.

### Progress Bar Styling
Visible at every wizard step:
```
Business Profile
██████░░░░░ 60% Complete
```

### Layout Details
- **Mobile (390px)**: Sticky bottom navigation bar with "Back" and "Continue / Save" buttons. Only one section expanded at a time to prevent keyboard and viewport issues. Text inputs use native SMS autofill helpers.
- **Tablet (768px)**: 2-column layout. Left column shows profile completeness progress tracker and trust roadmaps; right column displays the active section of the wizard.
- **Desktop (1920px)**: Fixed left navigation sidebar containing wizard progress checklist (e.g. "Section 1: Core Details ✓", "Section 2: Contact ✓", etc.) and the completion dial. Center page displays form fields with large touch targets.

---

## 7. Implementation Roadmap

We recommend breaking Sprint 7.1 into three logical phases:

- **Sprint 7.1A: Business Profile Foundation (Database)**
  - Add migrations, define Eloquent casts, update factories.
- **Sprint 7.1B: Business Profile Engine (Services)**
  - Build calculation logic and validation rules.
- **Sprint 7.1C: Business Profile Experience (UI)**
  - Create the onboarding accordion wizard interface in the Business Workspace settings page.

---

## 8. Risk Assessment & Mitigations

1. **Legacy Compatibility**: Reusing `stores` table avoids creating new joins or breaking older vendor logic. Default fallback states will handle incomplete profiles gracefully.
2. **Performance Constraints**: Storing specializations and hours inside indexed JSON fields prevents query bloat and preserves the < 3.0s page budget.
3. **Validation Errors**: Low-literacy users can skip non-required sections, and validation messages are presented in plain Hausa/English terms.

---

## 9. Closing Statement
The Business Profile & Trust Foundation blueprint is now complete and approved.

**Ready for Sprint 7.1 Implementation**
