# Public Front-End UI Redesign Guide

## 1. Purpose

This guide defines the phased redesign of every public-facing page in the York template. The goal is a modern, professional crypto-platform experience inspired by the clarity and information density of major exchanges while retaining the platform's own identity.

This is a UI redesign only. Routes, controller behavior, database content, validation, authentication decisions, module settings, translations, SEO data, analytics, and public functionality must remain intact unless a separate functional change is explicitly approved.

Work must proceed one phase at a time. At the end of each page phase, stop for review and approval before changing the next page.

## 2. Core Principles

- Preserve the platform's dark exchange identity, amber/gold accent, restrained glow, and existing logo.
- Do not imitate another exchange's trademarks, copy, proprietary illustrations, or exact layouts.
- Prefer clear financial hierarchy, compact information, predictable navigation, and strong conversion paths.
- Use visual effects purposefully. Glow should identify active controls, important values, and primary actions rather than decorate every surface.
- Keep all public content driven by existing settings, models, controller variables, and translations.
- Do not remove a section merely because its dataset is empty. Provide a designed empty or fallback state where appropriate.
- Design mobile-first, then verify tablet and desktop behavior.
- Maintain light-free dark presentation unless a separate theme project is approved.

## 3. Reversibility and Change Control

Each phase must be independently reversible.

- Create a focused commit or clearly isolated file set for each approved page.
- Do not combine backend refactors with UI redesign work.
- Preserve existing route names, form actions, field names, DOM hooks, data attributes, IDs, and JavaScript contracts.
- Before deleting an old component, prove it has no route, controller, include, JavaScript, CSS, or dynamic-render consumer.
- Keep a phase handoff containing the files changed, behavior preserved, verification performed, and known limitations.
- Avoid introducing a second design system beside the existing York/Tailwind stack.

## 4. Brand and Visual System

### Color hierarchy

- Application background: `#0b0e11` or the existing York near-black token.
- Elevated surfaces: `#111318` through `#151a21`.
- Primary accent: platform amber/gold, approximately `#f7a600`.
- Positive values: emerald.
- Negative or destructive values: rose/red.
- Informational values: slate or restrained blue only where semantically useful.
- Borders: low-opacity white or amber for active emphasis.

Do not reintroduce cyan, neon blue, or a second competing primary accent.

### Typography

- Use the existing heading, interface, and mono font families.
- Headings should be compact, high-contrast, and responsive.
- Use monospace for prices, percentages, codes, references, and technical values.
- Body text must remain readable; avoid essential text below 9px.
- Maintain consistent uppercase tracking for small section labels.

### Surfaces and effects

- Standard public card: rounded 16–24px, subtle border, near-black fill.
- Use amber glow only for active states, primary CTAs, selected controls, and key highlights.
- Keep shadows soft and dark so cards retain a professional exchange appearance.
- Motion should be short, smooth, and optional under `prefers-reduced-motion`.
- Avoid layout shift from delayed images, live data, carousels, or fonts.

### Controls

- Primary button: solid amber/gold with dark text.
- Secondary button: dark surface with a subtle neutral border.
- Destructive button: rose/red only for destructive actions.
- Inputs must have visible labels, clear focus states, readable errors, and 44px minimum touch height.
- Interactive cards must remain keyboard accessible and must not replace proper links or buttons.

## 5. Shared Public Layout Contract

Primary layout: `resources/views/templates/york/blades/layouts/front.blade.php`

The following must remain functional during every phase:

- Logo and home navigation
- Desktop links for Home and AI Trading Bots
- Auth-aware Dashboard or Sign In/Open Account actions
- Desktop and mobile language switchers
- Mobile navigation sheet and its open/close/focus behavior
- Command palette, search input, keyboard navigation, and close behavior
- Global preloader where still required
- Footer navigation and legal links
- Cookie consent banner, acceptance persistence, and Privacy Policy link
- Global AJAX form, toast, modal, and shared script behavior
- SEO title, description, canonical, Open Graph, structured data, favicon, and analytics hooks

Shared layout redesign should improve consistency without changing public route availability or authentication decisions.

## 6. Responsive Standards

Required review widths:

- 320px: minimum supported mobile
- 375px: common mobile
- 430px: large mobile
- 768px: tablet portrait
- 1024px: tablet landscape/small desktop
- 1280px and 1440px: desktop

At every width:

- No page-level horizontal clipping.
- Navigation, modals, filters, cards, carousels, and legal content must remain usable.
- Tables or dense datasets must become cards or controlled horizontal scrollers.
- CTAs must wrap without overlapping adjacent content.
- Fixed elements must respect safe areas and not obscure content.
- Decorative graphics must not trap focus or interfere with touch events.

## 7. Functional Preservation Matrix

| Area | Contract that must remain intact |
|---|---|
| Home | Market statistics and fallbacks, featured bots, blockchains, live transactions, team, reviews, FAQs, compliance data, typewriter, sliders, and CTAs |
| Trading Bots | Module-enabled 404 behavior, dynamic bots, recommended bots, filters, search, sort, market pills, result count, calculator, and activation links |
| About | Dynamic management team and fallback team presentation |
| License | Regulatory metadata, regulators, certificate assets, and PDF modal/download behavior |
| Contact | POST action, CSRF, field names, server validation, reCAPTCHA setting, AJAX reset, success/error messages, and office/contact data |
| Legal | Complete approved legal copy, headings, anchors, metadata, and CTA links |
| Layout | Auth-aware navigation, language switching, command palette, mobile menu, footer, cookie consent, SEO, and shared scripts |

## 8. Phased Page Roadmap

### Phase 1 — Front design foundation and shared layout

Files:

- `blades/layouts/front.blade.php`
- `blades/partials/brand.blade.php`
- `blades/partials/cookie-consent.blade.php`
- Shared front CSS and JavaScript only where necessary

Scope:

- Normalize page width, section spacing, type scale, colors, cards, buttons, focus rings, and glow.
- Redesign desktop header while preserving the existing navigation contract.
- Redesign mobile navigation without removing any current route or language option.
- Improve footer hierarchy and legal navigation.
- Standardize the command palette and cookie banner.
- Establish reusable public hero, section-header, CTA, empty-state, and content-card patterns.

Approval gate: shared header, mobile menu, footer, command palette, and cookie banner must be approved before page redesign begins.

### Phase 2 — Homepage

Route: `home` (`/`)

File: `blades/pages/index.blade.php`

Redesign in reviewable section groups if necessary because the page is large:

1. Hero, typewriter headline, market deck, primary CTAs, and supported-chain presentation
2. Exchange connectivity and product/value proposition sections
3. Featured trading bots and strategy cards
4. Live settlement/activity, infrastructure, security, and process sections
5. Compliance, team, testimonials, FAQ, and final CTA

Preserve:

- `$marketStats` including positive/negative formatting and fallback data
- `$heroBlockchains`
- `$featuredBots` and auth-aware activation destinations
- `$botTrading` exchanges and market data
- `$recentDeposits` and `$recentWithdrawals`
- `$regulatoryCompliance`
- `$management_team`, `$reviews`, and `$faqs`
- Existing section IDs used by anchor links
- Typewriter back-and-forth behavior and approved slower timing
- Any intentionally hidden section as hidden until separately approved

### Phase 3 — Public AI Trading Bots page

Route: `trading-bots` (`/trading-bots`)

Files:

- `blades/pages/trading-bots.blade.php`
- `blades/pages/partials/bot_card.blade.php`

Preserve:

- Module-disabled 404 behavior
- `$allBots`, `$recommendedBots`, `$botTypes`, `$botMarkets`, and `$botTrading`
- Bot search, type filters, market filters, sorting, clearing, and visible count
- Card data attributes consumed by JavaScript
- Empty-result state
- Profit calculator controls and disclaimer that results are projections
- Links to the authenticated bot marketplace

The redesign must clearly distinguish historical/configured returns from guaranteed outcomes.

### Phase 4 — About page

Route: `about` (`/about`)

File: `blades/pages/about.blade.php`

Preserve the company narrative, `$management_team`, fallback-team behavior, brand values, and registration CTA. Team cards must handle missing photos, long names, and variable team sizes.

### Phase 5 — Regulatory compliance and license page

Route: `license` (`/license`)

File: `blades/pages/license.blade.php`

Preserve `$regulatoryCompliance`, regulator records, certificate images/files, PDF actions, registration CTA, and empty states for missing compliance data. Do not make unverified regulatory claims through decorative UI or rewritten copy.

### Phase 6 — Contact page

Routes:

- `contact` (`GET /contact`)
- `contact.send` (`POST /contact`)

File: `blades/pages/contact.blade.php`

Preserve:

- `name`, `email`, `subject`, and `message` fields
- CSRF, `ajax-form`, `data-action="reset"`, and JSON response handling
- Existing maximum lengths and validation feedback
- Conditional dark reCAPTCHA
- Dynamic email, phone, office, and support information
- Loading, success, error, and retry states

The redesign must not imply live chat or response times that the platform does not actually provide.

### Phase 7 — Legal content pages

Routes and files:

- `privacy-policy` — `blades/pages/privacy-policy.blade.php`
- `terms-and-conditions` — `blades/pages/terms-and-conditions.blade.php`
- `risk-disclosure` — `blades/pages/risk-disclosure.blade.php`

Use one shared legal-document visual system with page-specific content. Preserve all legal wording unless legal copy changes are separately supplied and approved.

Required design elements:

- Clear title, effective/updated date where available, and readable measure
- Sticky or collapsible table of contents only when generated from real headings
- Anchor targets with fixed-header scroll offset
- Consistent callouts for important warnings
- Print-friendly behavior
- Registration CTA presented after, not inside, the legal document body

### Phase 8 — Cross-page interactions and shared components

Audit and normalize:

- Reusable bot cards
- PDF/certificate modal
- Cookie consent
- Language menus
- Command palette
- Mobile navigation sheet
- Accordions, sliders, tickers, marquees, tabs, and filters
- Toasts, loading indicators, empty states, and error states
- Link and button focus styles
- Reduced-motion behavior

Do not move inline page JavaScript into shared files unless all dependencies and selectors are verified.

### Phase 9 — Accessibility and content integrity audit

Verify:

- Semantic heading order and landmark structure
- One meaningful page-level `h1`
- Keyboard access and visible focus
- Modal labels, focus entry/return, escape handling, and background scroll lock
- Accessible names for icon-only controls
- Alt text or decorative treatment for images
- Color contrast and non-color status indicators
- Form labels, instructions, errors, and autocomplete values
- Language and translation compatibility
- No fabricated statistics, guarantees, exchange connections, certifications, or testimonials

### Phase 10 — UI cleanup

- Trace every candidate through routes, controllers, includes, JavaScript, CSS, and dynamic view rendering.
- Remove only confirmed unused public UI components and styles.
- Retain assets used by auth, user, admin, email, PDF, or error layouts.
- Rebuild the Vite manifest after cleanup.

### Phase 11 — Automated verification

Run, where available:

- PHP syntax checks for changed controllers/helpers
- Blade clear and cache compilation
- Public route listing
- Relevant unit and feature tests
- `git diff --check`
- Vite production build
- Dependency audit when network access permits

Report fixture failures, timeouts, and unreachable advisory services separately from product regressions.

### Phase 12 — Live desktop/tablet/mobile regression

Test every public route at the required responsive widths in a real browser.

Verify:

- Initial load and no-console-error state
- Header, mobile menu, command palette, language switching, and footer
- CTA destinations for guests and authenticated users
- Live/fallback market states
- Bot filters, sorting, result count, cards, and calculator
- Contact validation, CAPTCHA presence when enabled, success, and error handling
- Certificate/PDF behavior
- Cookie acceptance persistence
- Legal anchors and print behavior
- Slow network, missing image, empty dataset, and long translated-copy states

## 9. Page Completion Checklist

Every page must satisfy all applicable checks before approval:

| Area | Required checks |
|---|---|
| Routing | Existing public route and middleware behavior remain unchanged |
| Data | All controller variables, empty states, and fallback states render safely |
| Forms | Action, method, CSRF, names, limits, CAPTCHA, loading, success, and errors |
| Interaction | Existing IDs, classes, data attributes, keyboard behavior, and JS hooks |
| SEO | Title, description, canonical, social metadata, structured data, and headings |
| Responsive | 320, 375, 430, 768, 1024, 1280, and 1440px review |
| Accessibility | Keyboard, focus, contrast, labels, alt text, dialogs, and reduced motion |
| Performance | Responsive images, stable layout, restrained animation, and no duplicate libraries |
| Security | Escaped output, safe URLs, no secret exposure, and unchanged validation |
| Build | Blade compilation and Vite production build |
| Regression | Header, footer, auth links, language, cookie consent, and unrelated pages |

## 10. Phase Handoff Format

At the end of every phase, report:

- Page, route, and phase completed
- Files changed
- Dynamic data and functionality preserved
- Shared components introduced or reused
- Desktop, tablet, and mobile states checked
- Accessibility checks performed
- Tests and production build results
- Known limitations or manual checks still required
- Exact approval question: **Approve this front page and proceed to the next phase?**

## 11. Definition of Done

The public redesign is complete only when:

- All eight public pages and the shared layout use one coherent branded system.
- All current public functions and dynamic data remain operational.
- No public route, legal content, form control, language option, or auth-aware CTA is lost.
- Mobile pages have no unintended clipping or inaccessible controls.
- Accessibility and SEO audits are complete.
- Superseded UI code is removed only after usage proof.
- Blade compilation, applicable tests, and production build have been run.
- A real-browser regression review is completed and any limitations are documented.
