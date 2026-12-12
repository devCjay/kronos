# Admin Panel UI Redesign and Frontend CMS Implementation Guide

## 1. Purpose

This guide defines the phased redesign of the administration panel and the implementation of a complete content management system for the public website.

The work must:

- Preserve all existing admin, user, financial, blockchain, trading-bot, authentication, and system functionality.
- Keep the established dark crypto-exchange visual identity with amber/gold accents and restrained glow.
- Allow authorized administrators to manage frontend content without editing Blade templates.
- Introduce draft, preview, publish, scheduling, revision, rollback, media, SEO, and localization workflows.
- Keep legal and compliance content protected from accidental or unauthorized changes.
- Remain deployable in phases, with each phase approved before the next begins.
- Keep the previous admin presentation recoverable until the redesigned panel and CMS have passed regression testing.

This is both a UI redesign and a CMS implementation. Business logic must not be rewritten merely to suit the new interface.

## 2. Current Project Baseline

### Existing frontend data sources

The public homepage is rendered by `app/Http/Controllers/Front/HomeController.php` and currently combines:

- Hardcoded Blade copy and section structure in `resources/views/templates/york/blades/pages/index.blade.php`.
- Global key/value records through `App\Models\Setting` and `getSetting()`.
- Trading bots through `App\Models\TradingBot`.
- Blockchain networks through `App\Models\Blockchain` and `App\Models\BlockchainToken`.
- FAQs through `App\Models\Faq`.
- reviews through `App\Models\ClientReview`.
- team members through `App\Models\ManagementTeam`.
- certificates and regulatory data through the `regulatory_compliance` setting.
- branding, offices, email, SEO, menus, modules, and other configuration through existing settings screens.
- market reference data through `FuturesServices`, with cached fallback values.
- recent deposit and withdrawal records for activity-related presentation.

### Existing admin CMS fragments

The following capabilities should be retained and integrated into the new CMS navigation instead of duplicated:

- Core branding and contact settings
- SEO settings
- Menu management and ordering
- FAQ CRUD and ordering
- Reviews CRUD
- Management-team CRUD
- Certificate and regulatory settings
- Blockchain and token management
- Trading-bot management
- Module activation
- Live-chat configuration
- Audit and system utilities

### Current limitations

- Most homepage headings, descriptions, badges, CTAs, disclosures, and section visibility rules are embedded in Blade.
- The `settings` table is suitable for global configuration but not for a full page-builder history or structured publishing workflow.
- There is no unified page list, section editor, draft preview, publishing state, revision history, scheduled publishing, or rollback workflow.
- Media is uploaded in several independent settings areas without a unified media library or usage tracking.
- Legal copy is not governed by a dedicated approval workflow.
- Live controller data and editorial content are mixed together in the homepage controller and view.

## 3. Non-Negotiable Functional Contract

The redesign must preserve:

- Existing admin authentication, OTP, social login, password reset, sessions, and security controls.
- All current route names used by forms, JavaScript, menus, and controllers.
- CSRF protection, request validation, authorization, sandbox restrictions, and AJAX response formats.
- User, deposit, withdrawal, transaction, KYC, referral, notification, bot, wallet, and blockchain operations.
- Existing pagination, filtering, exports, PDFs, modals, confirmations, loading states, and toast behavior.
- Existing frontend routes and SEO metadata.
- Dynamic homepage data such as published bots, configured blockchains, FAQs, reviews, team members, and compliance documents.
- Existing uploads until they are deliberately migrated into the media library.
- Current legal wording unless an authorized legal-content workflow explicitly changes it.

No CMS field may allow raw PHP, Blade directives, executable JavaScript, or unfiltered arbitrary HTML.

## 4. Admin Design System

### Visual direction

The redesigned admin panel should resemble a professional crypto-exchange operations console while remaining consistent with the public brand:

- Base background: near-black `#0b0e11`.
- Raised surfaces: `#11151b` to `#171c24`.
- Primary accent: amber/gold near `#f7a600`.
- Success: emerald; warning: amber; destructive: rose/red; informational: blue only where semantically appropriate.
- Thin neutral borders and subtle dark shadows.
- Glow reserved for active navigation, primary actions, selected controls, and critical status indicators.
- `Outfit` or existing heading typography for labels and page titles; `Inter` for body content; mono typography for identifiers, balances, references, and system states.

### Layout

- Persistent desktop sidebar with collapsible groups.
- Compact top bar containing page context, global search, notifications, account menu, and environment status.
- Mobile and tablet navigation drawer with focus trapping and Escape handling.
- Content width optimized for operational tables and settings forms.
- Sticky page actions for Save Draft, Preview, Publish, and contextual actions.
- Breadcrumbs that reflect the actual route hierarchy.
- Consistent empty, loading, success, warning, and error states.

### Shared components

Build reusable Blade components or partials for:

- Page headers and breadcrumbs
- Stat cards
- Filter bars
- Data tables and responsive mobile row cards
- Status badges
- Form fields, help text, counters, and validation errors
- Upload and media selectors
- Confirmations and destructive-action dialogs
- Side panels and modals
- Tabs and accordions
- Pagination
- Empty states
- Skeleton loaders
- Toasts and inline alerts
- Revision timeline
- Publish-state controls

Components must expose accessible names, keyboard behavior, visible focus, and minimum 44-pixel touch targets.

## 5. Admin Information Architecture

Recommended primary navigation:

1. Overview
2. Content
   - Pages
   - Homepage
   - Navigation
   - FAQs
   - Reviews
   - Team
   - Legal Documents
   - Media Library
3. Trading
   - Trading Bots
   - Activations
   - Bot Logs
4. Finance
   - Deposits
   - Withdrawals
   - Transactions
   - Financial Settings
5. Blockchain
   - Networks and Tokens
   - Master Wallets
6. Users
   - User Accounts
   - KYC
   - Referrals
7. Marketing and Integrations
   - SEO
   - Email
   - Live Chat
   - Login Methods
8. Platform
   - Modules
   - Security
   - General Settings
   - System
   - Audit Log
   - Updates

Navigation visibility must be authorization-aware and must not rely only on hidden frontend links.

## 6. CMS Architecture

### Do not use one large JSON setting

Global configuration may remain in `settings`, but page content requires relational records for revision history, ordering, validation, and safe publishing.

### Recommended tables

#### `cms_pages`

- `id`
- `title`
- `slug` with a unique index
- `route_name`, nullable for system-bound pages
- `page_type` such as `home`, `standard`, or `legal`
- `status`: `draft`, `scheduled`, `published`, `archived`
- `locale`
- `meta_title`
- `meta_description`
- `meta_keywords`, nullable
- `social_title`, nullable
- `social_description`, nullable
- `social_image_id`, nullable
- `canonical_url`, nullable
- `robots_index` and `robots_follow`
- `published_at`, nullable
- `scheduled_at`, nullable
- `created_by`, `updated_by`, and `published_by`
- timestamps and soft deletes

#### `cms_sections`

- `id`
- `cms_page_id`
- stable `section_key`, such as `hero`, `market_snapshot`, or `faq`
- `component_type`
- `name`
- `sort_order`
- `is_enabled`
- `content` JSON containing validated component fields
- `settings` JSON for presentation options from an approved schema
- timestamps

#### `cms_revisions`

- `id`
- `cms_page_id`
- revision number
- complete normalized page snapshot JSON
- change summary
- `created_by`
- `published_at`, nullable
- timestamp

Revisions are immutable. Rollback creates a new draft revision instead of modifying history.

#### `cms_media`

- `id`
- `disk`
- `path`
- `filename`
- `mime_type`
- `extension`
- `size`
- width and height, nullable
- `alt_text`
- caption, nullable
- checksum
- `uploaded_by`
- timestamps and soft deletes

#### `cms_media_usages`

- `cms_media_id`
- polymorphic owner fields or explicit page/section fields
- field name

This prevents deleting an asset still used by a page, review, team member, certificate, or SEO card.

#### Optional workflow tables

- `cms_publish_jobs` for scheduled publishing and failure tracking.
- `cms_approvals` where legal or compliance approval is required.
- `cms_redirects` for slug changes and SEO-safe redirects.

### Models and services

Recommended classes:

- `CmsPage`
- `CmsSection`
- `CmsRevision`
- `CmsMedia`
- `CmsMediaUsage`
- `CmsPageService`
- `CmsPublishingService`
- `CmsRevisionService`
- `CmsMediaService`
- `CmsContentResolver`
- component-schema classes or configuration under `config/cms.php`

Publishing must use a transaction, create a revision snapshot, update the published state, invalidate relevant caches, and write an audit record.

## 7. Component Schema Strategy

Each supported section type must have an explicit schema defining:

- Allowed fields
- Field types
- Required values
- Length limits
- Allowed media types
- Link rules
- Default values
- Translation behavior
- Preview component
- Public Blade component

Example homepage hero schema:

- eyebrow
- title line one
- highlighted title text
- rotating/typewriter phrases
- description
- primary CTA label and approved internal URL
- secondary CTA label and approved internal URL
- trust or disclosure note
- hero media
- background-effect preset
- enabled state

Presentation choices must use controlled options such as `default`, `compact`, or `featured`. Administrators must not enter Tailwind classes directly.

## 8. Homepage CMS Coverage

Create one editor card per public homepage section. The initial CMS must support:

| Homepage area | Editable content | Dynamic source preserved |
|---|---|---|
| Hero | Badge, headings, typewriter phrases, description, CTA labels/links, disclosure, image | Configured blockchain/market visual data where used |
| Market snapshot | Section title, supporting note, enabled state | Cached market service data |
| Exchange/venue strip | Heading, description, visibility | Configured venue list; do not imply connectivity without evidence |
| Trading-bot showcase | Heading, intro, filters, CTA text, card limit, visibility | Published `TradingBot` records |
| Platform benefits | Heading and reusable benefit cards | Editorial CMS records |
| How it works | Heading and ordered steps | Editorial CMS records |
| Projection calculator | Heading, explanatory copy, defaults, min/max boundaries, disclosure | Published bot ranges and existing calculator behavior |
| Blockchain networks | Heading, description, display limit, visibility | `Blockchain` and token records |
| Account activity | Heading, privacy-safe labels, visibility | Completed deposit/withdrawal records; never fabricate events |
| Compliance | Heading, explanatory copy, CTA | Existing certificate/regulatory data |
| Team | Heading and section copy | Existing `ManagementTeam` records |
| Reviews | Heading, section copy, display rules | Existing `ClientReview` records |
| FAQ | Heading and intro | Existing ordered active `Faq` records |
| Final CTA | Heading, description, CTA labels/links | Authentication-aware destination logic |

Every section requires:

- Enable/disable control
- Drag-and-drop ordering where structurally safe
- Desktop and mobile preview
- Reset-to-default option
- Field-level validation
- Disclosure when content is driven by another module
- Clear empty-state behavior

Dynamic modules remain authoritative. The CMS controls their surrounding copy and display options, not financial records or trading calculations.

## 9. Other Public Pages

After homepage completion, extend the CMS to:

- Trading Bots page: editorial headings, disclosures, calculator copy, and display configuration; bot records remain in Trading Bot management.
- About page: headings, company narrative, values, timeline, and team-section copy.
- License page: explanatory copy and document presentation; certificate records remain in compliance management.
- Contact page: headings, office presentation, support instructions, and response expectation; form action and validation remain unchanged.
- Privacy Policy, Terms, and Risk Disclosure: versioned legal documents with restricted publishing permissions and mandatory change summaries.

Legal pages should support effective date, version, draft, approval, publish, revision comparison, and rollback. Do not provide an unrestricted visual page builder for legal text.

## 10. Editorial Workflow

### Page states

- Draft: visible only to authorized administrators.
- Scheduled: queued for publication at a defined timezone-aware date.
- Published: active public version.
- Archived: retained for history but unavailable publicly.

### Required actions

- Save Draft
- Preview Draft
- Compare Changes
- Submit for Approval where required
- Publish Now
- Schedule Publication
- Unpublish with confirmation
- Restore a Previous Revision into a New Draft

### Preview security

- Use signed, expiring preview URLs.
- Require an authenticated authorized admin.
- Add `noindex, nofollow` to previews.
- Never expose drafts through predictable public URLs.
- Render previews through the real public components and content resolver.

## 11. Permissions and Audit

Introduce policies or gates for:

- `cms.view`
- `cms.edit`
- `cms.publish`
- `cms.schedule`
- `cms.rollback`
- `cms.media.manage`
- `cms.legal.edit`
- `cms.legal.approve`
- `cms.legal.publish`

If the project does not yet support granular admin roles, implement the policy layer first with the current admin role as the default authorized actor. This permits later role expansion without redesigning controllers.

Audit records must capture:

- Actor
- Page and section
- Action
- Previous and new publication state
- Revision number
- Change summary
- Timestamp
- IP and user agent where existing audit conventions permit

Secrets, private keys, passwords, tokens, and complete sensitive request payloads must never appear in audit records.

## 12. Validation and Security

- Use dedicated Form Request classes for create, update, publish, media, and reorder operations.
- Validate component content against the selected component schema.
- Sanitize rich text with an allowlist; plain text should remain the default.
- Permit only approved internal routes or validated `https` URLs for CTA fields.
- Validate MIME type and file signature, not only extensions.
- Generate unpredictable media filenames.
- Enforce upload size and image-dimension limits.
- Strip image metadata where appropriate.
- Escape public output by default.
- Never render CMS content with `{!! !!}` unless it has passed approved server-side sanitization.
- Protect all mutations with CSRF, authentication, authorization, throttling where appropriate, and server-side validation.
- Use optimistic locking or an `updated_at` conflict check to prevent one editor overwriting another editor's newer draft.

## 13. Caching and Publishing

- Cache only published content.
- Use page- and locale-specific cache keys.
- Invalidate the relevant page cache after publication, rollback, section reorder, module changes, or referenced media replacement.
- Keep existing market and trading-data caches separate from editorial caches.
- Scheduled publishing must run through the existing scheduler/cron infrastructure and be idempotent.
- A failed scheduled publish must remain recoverable and create an admin-visible failure notification.

## 14. Localization

The first implementation may use the current locale, but the schema must support multiple locales from the beginning.

- Store locale on pages and revisions or use a translation relation.
- Provide a locale switcher in the editor.
- Show missing-translation status.
- Allow copying content from the default locale as a starting draft.
- Preserve placeholders such as `:site_name` through validated token support.
- Do not silently publish untranslated legal content.

## 15. Migration and Backward Compatibility

### Safe rollout

1. Add CMS tables and models without changing public rendering.
2. Seed CMS pages and sections from current approved Blade copy and settings.
3. Add the admin editor behind a feature flag such as `frontend_cms_enabled`.
4. Render CMS content with explicit fallbacks to current Blade defaults.
5. Compare old and CMS-rendered pages in preview.
6. Publish CMS content page by page.
7. Remove hardcoded duplicate copy only after parity and rollback testing.

### Reversion strategy

- Keep legacy admin views available behind an environment or configuration flag during rollout.
- Do not delete old settings or uploads during migration.
- Use additive migrations first.
- Provide a documented switch back to legacy page resolution.
- A rollback must not require restoring the database from backup.

## 16. Implementation Phases

### Phase 1 — Admin foundation

- Inventory routes, controllers, forms, permissions, scripts, tables, and shared layouts.
- Build the redesigned admin shell, navigation, responsive header, breadcrumbs, shared components, and global states.
- Preserve all current route names and behaviors.

Approval gate: admin shell on dashboard, users, deposits, and settings at desktop/tablet/mobile widths.

### Phase 2 — Operational dashboards

- Redesign dashboard statistics, activity, shortcuts, notices, and system status.
- Redesign data-heavy users, transactions, deposits, withdrawals, and KYC screens.
- Standardize filters, bulk actions, pagination, detail drawers, and confirmation flows.

### Phase 3 — Trading and blockchain administration

- Redesign bot CRUD, activations, logs, network/token management, and master-wallet screens.
- Retain all financial and signing safeguards.

### Phase 4 — Settings consolidation

- Reorganize existing Core, Financial, Security, Email, SEO, Menu, Certificate, FAQ, Reviews, Team, Modules, Live Chat, and System settings within the new hierarchy.
- Remove duplicate UI only after route and controller tracing.

### Phase 5 — CMS data foundation

- Add migrations, models, policies, requests, services, cache rules, audit events, and seeders.
- Add page list, status filters, and page metadata editor.
- Add feature flag and legacy fallback.

### Phase 6 — Media library

- Add upload, search, filters, alt text, usage tracking, safe replacement, and protected deletion.
- Integrate existing branding, team, review, certificate, and SEO media gradually.

### Phase 7 — Homepage editor

- Implement schema-driven section forms.
- Add section enablement, safe ordering, draft saving, responsive preview, and reset-to-default.
- Connect existing bots, blockchains, FAQs, reviews, team, compliance, and activity sources.

### Phase 8 — Preview, publishing, and revisions

- Add signed previews, comparison, publish/schedule actions, immutable revisions, rollback, cache invalidation, and audit records.

### Phase 9 — Remaining public pages

- Implement Trading Bots, About, License, and Contact editors.
- Preserve each page's routes, forms, validation, dynamic records, and SEO.

### Phase 10 — Legal content workflow

- Add restricted legal editors, versions, effective dates, approval states, comparisons, and audit history.
- Migrate only approved legal wording.

### Phase 11 — Localization and editorial quality

- Add locale workflows, translation status, character counters, link checks, image-alt checks, and unsupported-claim warnings.

### Phase 12 — Cleanup and regression

- Remove confirmed superseded admin and frontend UI code.
- Run automated tests, security checks, route audits, Blade compilation, production builds, and real-browser testing.
- Disable the legacy resolver only after written approval.

Each phase must be reviewed and approved before implementation moves forward.

## 17. Testing Requirements

### Automated

- Model and relationship tests
- Policy and authorization tests
- Form Request validation tests
- Draft versus published resolution tests
- Revision and rollback tests
- Scheduling and timezone tests
- Cache invalidation tests
- Media validation and usage-protection tests
- Signed preview authorization tests
- Existing route and feature regression tests
- Blade compilation
- Vite production build

### Browser and accessibility

Review at 320, 375, 430, 768, 1024, 1280, and 1440 pixels:

- Navigation and sidebar behavior
- Tables, filters, forms, modals, drawers, uploads, and editors
- Keyboard-only operation
- Focus entry, trapping, return, and Escape behavior
- Visible focus and contrast
- Screen-reader names and validation errors
- Reduced-motion behavior
- Draft preview parity with the public page
- No horizontal clipping

### CMS acceptance scenarios

- Edit a hero draft without changing the live homepage.
- Preview the draft at desktop and mobile widths.
- Publish and confirm cache invalidation.
- Restore an older revision as a new draft.
- Schedule a future change and verify one-time publication.
- Attempt legal publication without permission and confirm denial.
- Attempt to delete media in use and confirm protection.
- Disable a homepage section and confirm surrounding layout remains correct.
- Disable a dynamic module and confirm its CMS section shows an intentional empty/disabled state.

## 18. Definition of Done

The redesign and CMS are complete only when:

- All current admin operations work through the redesigned interface.
- Authorized administrators can manage all intended frontend editorial content without editing Blade.
- Dynamic financial, bot, blockchain, and account data remain authoritative and cannot be overwritten by CMS copy.
- Drafts never leak publicly.
- Preview, publish, scheduling, revisions, rollback, permissions, media usage, and audit history work reliably.
- Legal publishing is separately protected.
- Public pages retain their functions, SEO, responsive behavior, and accessibility.
- Existing settings and media are migrated without data loss.
- Legacy fallback and rollback procedures have been tested.
- Automated and real-browser regression checks pass.

## 19. Phase Handoff Format

At the end of every phase, report:

- Phase and screens completed
- Files and migrations changed
- Existing functionality preserved
- New models, services, policies, and components introduced
- Data migrated or deliberately left untouched
- Desktop, tablet, and mobile checks
- Accessibility and security checks
- Tests and production-build results
- Known limitations
- Rollback method
- Exact approval question: **Approve this admin/CMS phase and proceed to the next phase?**
