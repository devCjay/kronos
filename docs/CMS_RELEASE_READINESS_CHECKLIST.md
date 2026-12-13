# CMS Release Readiness Checklist

This checklist is the final gate for the admin redesign and frontend CMS rollout.
Do not enable CMS rendering in production until every required item is complete.

## Automated verification

- [x] CMS route audit passes: 37 routes registered under `admin/cms`.
- [x] Blade compilation passes with `php artisan view:cache`.
- [x] Production assets build with `npm run build`.
- [x] Unit suite passes: 8 tests and 29 assertions.
- [x] Composer dependency update reported no known security advisories.
- [x] Test configuration uses the isolated `kronos_testing` MySQL database.
- [x] Test bootstrap rejects environments other than `testing`.
- [x] Test bootstrap rejects database names that do not contain `test`.
- [ ] Start MySQL and create the disposable `kronos_testing` database.
- [ ] Run the complete Feature suite with `php artisan test --testsuite=Feature`.

## CMS acceptance scenarios

- [ ] Save a homepage hero draft and confirm the live page is unchanged.
- [ ] Preview the homepage draft at desktop and mobile widths.
- [ ] Publish a page and confirm its public cache is invalidated.
- [ ] Restore an older revision and confirm a new draft is created.
- [ ] Schedule a future publication and confirm it runs exactly once.
- [ ] Confirm an editor without legal-publish permission receives HTTP 403.
- [ ] Confirm media referenced by a section cannot be deleted.
- [ ] Disable each homepage section and check surrounding layout flow.
- [ ] Disable a dynamic module and verify its intentional empty state.
- [ ] Confirm the audit log records publish, schedule, rollback, and media actions.

## Responsive and accessibility review

Test public pages and admin CMS screens at 320, 375, 430, 768, 1024, 1280,
and 1440 pixels.

- [ ] No horizontal clipping or inaccessible off-screen controls.
- [ ] Sidebar and mobile drawer open, close, trap focus, and return focus.
- [ ] Escape closes dialogs, drawers, media pickers, and confirmations.
- [ ] All controls have visible keyboard focus and accessible names.
- [ ] Form errors are associated with their fields and announced clearly.
- [ ] Touch targets are at least 44 pixels where practical.
- [ ] Reduced-motion preference disables nonessential motion and glow animation.
- [ ] Draft preview matches the published public component styling.

## Production activation

1. Back up the production database and uploaded media.
2. Deploy code with `CMS_ENABLED=false`.
3. Run migrations and confirm the CMS Health screen has no blockers.
4. Publish approved page snapshots and legal versions.
5. Run the public-route smoke test while the legacy resolver remains active.
6. Set `CMS_ENABLED=true`, clear configuration/cache, and repeat smoke tests.
7. Keep the legacy resolver available throughout the observation period.

## Rollback

Set `CMS_ENABLED=false` and clear the configuration and application caches. This
returns public rendering to the legacy content without deleting CMS records,
revisions, media, settings, or uploads.

## Current environment limitations

- The local `MySQL80` service exists but could not be started with the current
  Windows permissions; Feature tests remain pending for that reason.
- No in-app browser was attached during this verification run, so responsive,
  keyboard, and focus checks remain pending and must not be marked as passed.
