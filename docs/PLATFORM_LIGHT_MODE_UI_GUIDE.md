# Platform Light Mode UI Design and Implementation Guide

## 1. Purpose

This guide defines a safe, phased light-mode implementation for the public website,
authentication experience, user platform, and administration/CMS panel.

Light mode must:

- Preserve the established amber/gold crypto-exchange identity.
- Maintain every existing route, form, modal, table, chart, workflow, and permission.
- Present financial data, statuses, warnings, and validation messages clearly.
- Avoid washed-out white surfaces, low-contrast gray text, and uncontrolled glare.
- Preserve the compact card geometry and restrained glow used by the current UI.
- Be switchable without a visible theme flash during page load.
- Remain independently reversible without reverting unrelated UI work.

This is a visual-system change. It must not alter business logic or financial behavior.

## 2. Current UI Audit

The platform is currently dark-first and contains both shared theme utilities and many
hard-coded dark values. The present Blade templates include approximately:

- 2,100 `border-white/*` uses.
- 1,600 `text-white` uses.
- 1,200 `bg-white/*` uses.
- 1,000 `text-slate-400` uses.
- 450 `#151a21` surfaces.
- 400 `#0b0e11` canvases.
- Additional `#111318`, black overlays, dark gradients, and inline chart colors.

These values must not be globally inverted. They need to be migrated to semantic
tokens because the same color currently represents different purposes.

## 3. Theme Architecture

### Theme attribute

Apply the active theme to the root document:

```html
<html data-theme="dark">
```

Supported values are `dark` and `light`. Components must consume semantic CSS
variables rather than checking the theme in Blade wherever possible.

### Preference priority

Resolve the active theme in this order:

1. Authenticated user preference stored in the database.
2. Guest preference stored in local storage or a cookie.
3. Operating-system `prefers-color-scheme` setting.
4. Dark mode as the final platform default.

The theme must be applied by a small inline script in `<head>` before CSS paints.
This prevents a bright or dark flash during navigation. The server should render the
saved authenticated preference when it is already available.

### Shared semantic tokens

Introduce tokens in the shared York theme layer and use the same names everywhere:

| Role | Dark mode | Light mode |
|---|---:|---:|
| Page canvas | `#0b0e11` | `#f4f6f8` |
| Secondary canvas | `#0f1318` | `#eef1f4` |
| Primary surface | `#151a21` | `#ffffff` |
| Raised surface | `#1a1f27` | `#f9fafb` |
| Muted surface | dark white tint | `#eef1f4` |
| Strong border | white 10% | `#cbd2da` |
| Subtle border | white 6% | `#dfe4e9` |
| Primary text | `#f8fafc` | `#111827` |
| Secondary text | `#94a3b8` | `#475569` |
| Muted text | `#64748b` | `#64748b` |
| Disabled text | `#475569` | `#94a3b8` |
| Brand amber | `#f7a600` | `#c77800` |
| Primary button | `#f7a600` | `#f2a000` |
| Button text | `#0b0e11` | `#111827` |
| Focus ring | amber 40% | `#b66d00` at 45% |
| Positive | `#10b981` | `#047857` |
| Negative | `#f43f5e` | `#be123c` |
| Warning | `#f59e0b` | `#a15c00` |
| Information | `#38bdf8` | `#0369a1` |

Recommended variable families:

```css
--canvas-primary
--canvas-secondary
--surface-primary
--surface-raised
--surface-muted
--surface-overlay
--border-subtle
--border-strong
--text-primary
--text-secondary
--text-muted
--text-disabled
--brand-primary
--brand-primary-hover
--brand-on-primary
--state-success
--state-warning
--state-error
--state-info
--shadow-panel
--glow-brand
```

Do not name new tokens after a visual color such as `white-border` or `dark-card`.

## 4. Brand Treatment in Light Mode

- Retain amber/gold as the primary brand accent.
- Use a darker amber for text and thin icons on light backgrounds to maintain contrast.
- Keep black or near-black text on solid amber buttons.
- Reduce glow opacity by roughly 50–65% because glow spreads more visibly on white.
- Replace large dark ambient orbs with pale warm gradients at 4–8% opacity.
- Use neutral gray shadows rather than black, oversized shadows.
- Preserve the current 3–4px card radius; light mode must not become softer or rounder.
- Provide light-compatible rectangular and square logo assets if the existing logo has
  white lettering or disappears on a white surface.

## 5. Component Rendering Rules

### Cards and panels

- Primary cards use white surfaces, subtle cool-gray borders, and a small neutral shadow.
- Nested cards use a slightly gray surface rather than another strong shadow.
- Double-bezel components become a white outer panel with a pale gray inner panel.
- Selected cards use an amber border and pale amber fill; never amber text on white at
  insufficient contrast.

### Typography

- Headings use near-black, not pure black.
- Body copy uses slate 600 or an equivalent semantic secondary token.
- Metadata and timestamps use slate 500 but must still meet contrast requirements.
- Monetary values remain visually dominant and use tabular/monospace numerals.
- Positive and negative values must include signs or labels, not color alone.

### Inputs and forms

- Inputs use white or lightly tinted surfaces with visible gray borders.
- Focus uses a dark amber border plus an outer focus ring.
- Placeholder text must be distinguishable from entered values.
- Read-only and disabled fields require distinct background, text, and cursor states.
- Browser autofill must be explicitly styled for both themes.
- Validation errors use dark red text, a pale red surface, and an icon/message.

### Buttons

- Primary: amber fill, dark text, slightly darker amber on hover.
- Secondary: white surface, strong neutral border, dark text.
- Tertiary: transparent background with dark text and a visible hover surface.
- Destructive: red text/border or red fill depending on severity.
- Disabled controls must not rely only on reduced opacity.

### Tables

- Use white table surfaces and pale gray headers.
- Row dividers must remain visible without becoming heavy.
- Hover and selected rows require separate neutral and amber-tinted states.
- Sticky headers need an opaque light surface and shadow/border separation.
- Responsive row cards must use the same semantic table tokens.

### Badges and statuses

- Success: dark green text on pale green.
- Pending/warning: dark amber/brown text on pale amber.
- Failed/rejected: dark red text on pale red.
- Informational: dark blue text on pale blue.
- Neutral: slate 700 text on slate 100.
- Always retain a text label or icon; color alone is insufficient.

### Modals, drawers, dropdowns, and tooltips

- Overlays use a neutral black scrim around 35–45% opacity.
- Modal and drawer surfaces use opaque white with a strong boundary shadow.
- Dropdowns must not use transparency that allows underlying text to show through.
- Tooltips may remain near-black with white text in both themes for clarity.
- Focus trapping, Escape handling, scroll locking, and focus return must remain intact.

### Charts and financial visuals

- Every chart must receive a theme-aware background, grid, axis, label, and tooltip set.
- Light grid lines use cool gray at low opacity; axes use slate 500 or darker.
- Profit and loss series use accessible green and red values.
- Amber should identify the platform or primary series, not imply profit.
- Tooltips use white surfaces, dark text, borders, and a small shadow.
- Reinitialize or update charts immediately when the theme changes.
- QR codes remain black on pure white with the required quiet zone.

### Images, icons, and media

- SVG icons should use `currentColor` unless a brand color is essential.
- Give transparent cryptocurrency logos a subtle neutral backing where needed.
- Add borders behind white logos so they remain visible.
- Do not apply broad CSS filters to photographs, uploaded certificates, or QR codes.

## 6. Area-by-Area Platform Map

### Public header and navigation

- White or lightly translucent header with an opaque fallback on scroll.
- Dark navigation labels, amber active indicator, visible neutral separators.
- Search input uses a light surface and clear focus state.
- Desktop dropdowns use opaque white surfaces and strong shadows.
- Mobile drawer uses the primary light surface with a visible close control and scrim.
- Theme control belongs near language/account controls and must have an accessible label.

### Public homepage

- Hero: pale warm radial gradient, near-black headline, dark amber highlighted phrase.
- Typewriter cursor must remain visible in both themes.
- Market cards: white surfaces, dark values, subdued labels, accessible movement colors.
- Trading-bot cards: clear surface hierarchy and darker risk/disclosure text.
- Projection calculator: light form controls, distinct output panel, readable chart grid.
- Blockchain assets: neutral tiles with icon boundaries and legible network metadata.
- Benefits/how-it-works: remove dark-only inner glows and use subtle amber accents.
- Activity: protect privacy while making timestamps and state labels readable.
- Compliance/team/reviews/FAQ: white panels with strong headings and visible dividers.
- Final CTA: may retain a dark branded panel as an intentional contrast section, but all
  copy and controls inside it must use dark-theme tokens locally.

### Other public pages

- Trading Bots: strategy filters, cards, calculator, disclosures, and modal states.
- About: story, principles, timeline, team, and CTA contrast.
- License: document cards, regulatory references, download/open actions, warnings.
- Contact: office details, form controls, success/error responses, security notice.
- Legal: long-form reading width, dark body text, visible headings, links, lists, tables,
  effective dates, and print styling.

### Authentication

- Login, registration, OTP, forgotten password, and reset pages share one tokenized shell.
- Illustration panels may retain dark artwork if enclosed as an intentional branded panel.
- Form panels use a light surface and must remain visually separate from the page canvas.
- Password strength, OTP boxes, social-login buttons, alerts, and footer links require
  explicit light states.
- The top logo and footer must use light-compatible branding and remain correctly placed.

### User platform shell

- Fixed desktop sidebar: white or pale-gray surface, dark labels, amber active state.
- Sidebar border must distinguish it from the content canvas without a heavy shadow.
- Mobile drawer follows the same tokens; its behavior must not change.
- Top bar, language menu, notification panel, and account menu use opaque light surfaces.
- Main canvas uses light gray so white cards retain clear separation.

### User dashboard and operations

- Balance hero: either a white premium panel or a controlled dark branded exception.
- Deposit, withdrawal, transaction, referral, and bot cards use shared surface tokens.
- Wallet addresses, hashes, references, and copy controls require strong mono-text contrast.
- Deposit and withdrawal network selectors must show selected, hover, disabled, and
  unavailable states clearly on first render and after selection.
- Trading bot marketplace, activations, logs, daily summary, and PnL modals require
  theme-aware profit/loss values, filters, charts, disclosures, and empty states.
- Account profile, security, KYC, sessions, notifications, and referrals must retain
  warning prominence without using dark-only translucent fills.

### Admin shell

- Sidebar uses a light neutral surface, dark labels, and the existing fixed behavior.
- Active navigation uses pale amber with dark amber text and a compact left indicator.
- Header tools and notification/account dropdowns use opaque white surfaces.
- Environment and system status indicators preserve semantic severity.
- Breadcrumbs and page context remain visually secondary but readable.

### Admin dashboard

- “Requires attention” cards define the compact card geometry for both themes.
- Statistics cards use white surfaces, restrained shadows, and semantic icon wells.
- Charts, operational queues, system health, recent records, and quick actions use
  consistent tokenized surfaces rather than dark-specific gradients.
- Amber glows become subtle warm highlights, never broad yellow haze.

### Admin operational pages

- Users, KYC, deposits, withdrawals, transactions, bots, blockchain, and wallets require
  light table, filter, bulk-action, drawer, modal, and confirmation states.
- Sensitive wallet/private-key warnings retain high visual priority.
- Code, hashes, wallet addresses, and transaction IDs use pale neutral code surfaces.
- Destructive actions stay red and clearly separated from routine actions.

### Admin settings and CMS

- Settings sidebar remains square/minimal and uses clear active and hover states.
- Editors use white form panels with pale section separation.
- Sticky Save Draft, Preview, Publish, and Schedule controls remain visible while scrolling.
- Media picker thumbnails, selection state, upload progress, and usage warnings need light
  treatments.
- Revision comparison must clearly distinguish additions, deletions, and unchanged text.
- Legal approval warnings and publishing permissions must remain prominent.
- Audit and CMS Health statuses must remain readable and not rely on colored dots alone.

## 7. Implementation Strategy

### Do not perform blind class replacement

Replacing every `text-white` with one dark text class would break text inside dark branded
sections, amber buttons, images, overlays, and status components. Convert by component role.

### Recommended migration pattern

1. Define semantic variables for both themes.
2. Add semantic component utilities such as `surface-panel`, `text-content`, and
   `border-panel` where they reduce repetition.
3. Convert shared layouts first.
4. Convert reusable cards, forms, tables, modals, badges, and alerts.
5. Convert pages area by area.
6. Remove hard-coded dark values only after visual parity is confirmed.
7. Keep dark mode as the fallback during rollout.

Dark branded exceptions should use a local container such as `data-theme="dark"` or a
dedicated `theme-inverse` class so their descendants resolve correct contrast tokens.

## 8. Theme Control and Persistence

- Provide a labeled theme control on public, user, and admin shells.
- Do not place separate controls inside every page.
- Guests: save preference in local storage and a cookie usable by server rendering.
- Authenticated users: persist the preference to their profile and mirror it locally.
- Synchronize theme changes across open tabs using the `storage` event.
- Respect system theme only until the user makes an explicit choice.
- The control must communicate its current state to assistive technology.

## 9. Accessibility Requirements

- Normal text contrast: at least 4.5:1.
- Large text and essential graphical elements: at least 3:1.
- Focus indicators: at least 3:1 against adjacent colors.
- Hover, selected, disabled, error, and success states must not depend on color alone.
- Test browser zoom at 200% and text spacing overrides.
- Preserve reduced-motion behavior for glows, typewriter effects, charts, and transitions.
- Test forced-colors/high-contrast mode for essential actions and form boundaries.

## 10. Implementation Phases

### Phase 1 — Theme foundation

- Semantic tokens, root theme resolver, no-flash script, preference storage, theme control.
- Dark rendering must remain visually unchanged.

### Phase 2 — Shared components

- Buttons, fields, cards, tables, badges, alerts, modals, dropdowns, pagination, loaders,
  toasts, empty states, and focus styling.

### Phase 3 — Public shell and authentication

- Header, footer, navigation, mobile drawer, login, registration, OTP, and password flows.

### Phase 4 — Public pages

- Homepage, Trading Bots, About, License, Contact, and legal pages.

### Phase 5 — User shell and dashboard

- Sidebar, top bar, dashboard, notifications, menus, charts, and responsive navigation.

### Phase 6 — User operations

- Deposits, withdrawals, transactions, bots, PnL, referrals, KYC, profile, and security.

### Phase 7 — Admin shell and dashboard

- Navigation, header, dashboard cards, charts, operational queues, and status panels.

### Phase 8 — Admin operations, settings, and CMS

- Data-heavy screens, forms, wallets, settings, editors, media, audit, legal, and health.

### Phase 9 — Regression and release

- Contrast audit, responsive browser checks, visual snapshots, functional regression,
  production build, preference persistence, no-flash verification, and rollback test.

Each phase requires approval before the next begins.

## 11. Testing Matrix

Test dark, light, and system modes at 320, 375, 430, 768, 1024, 1280, and 1440 pixels.

Required scenarios:

- First visit with light and dark operating-system preferences.
- Guest theme change, refresh, navigation, and new tab.
- Login and logout without theme flash or preference loss.
- Authenticated preference synchronization.
- Page load with JavaScript delayed and unavailable.
- Forms: default, hover, focus, filled, autofill, disabled, read-only, and invalid.
- Tables: empty, loading, populated, filtered, selected, paginated, and mobile card mode.
- Modals/drawers: open, nested content, keyboard trap, Escape, and focus return.
- Charts: initial theme, live theme change, tooltip, legend, positive, negative, and no-data.
- Every status badge, alert severity, toast, and confirmation dialog.
- Uploaded media, transparent logos, certificates, QR codes, and missing-image states.
- Print/PDF output must not inherit inappropriate screen-theme colors.

## 12. Definition of Done

Light mode is complete only when:

- All public, auth, user, admin, settings, and CMS pages use semantic theme tokens.
- No essential content disappears or loses hierarchy in either theme.
- Financial values and operational statuses remain unambiguous.
- Theme selection persists correctly without a paint flash.
- Charts, overlays, uploaded media, QR codes, and third-party widgets render correctly.
- Contrast and keyboard requirements pass.
- Existing functionality and responsive behavior remain unchanged.
- Dark mode has no visual regression.
- Production assets build and automated/real-browser regression checks pass.

## 13. Rollback

Keep the feature behind a configuration flag such as `LIGHT_MODE_ENABLED=false` during
rollout. When disabled:

- Render the root document with `data-theme="dark"`.
- Hide the theme control.
- Ignore stored light preferences without deleting them.
- Leave semantic tokens in place so rollback requires no template restoration.

This makes the feature reversible without removing user preferences or reverting other UI
changes.
