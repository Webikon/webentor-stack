# starter-2.1.12 — Contributor XSS fixes and hardening in consumer-owned files

Theme 2.1.11 → 2.1.12. Contributors (no `unfiltered_html`) control image alt text, link titles
and `data-*` attributes, and the starter printed some of them as HTML. Core's fixes arrive with
`webentor-core` 0.15.14; these files live in the project, so they need this codemod.

## What the codemod does

Each rewrite applies only to the stock code and is a no-op on a second run.

| File                                            | Change                                                                                                                                                                                                            |
| ----------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `resources/scripts/_lightbox.ts`                | Wraps `lightGallery(…)` in `sanitizeSlides(…)` and inserts the helpers above `export default Lightbox;`: every slide is rebuilt from escaped values, captions are text, images http(s) only, no iframes           |
| `resources/blocks/b-hero-banner/view.blade.php` | `alt="{!! esc_attr(\Webentor\Core\get_image_alt($img_id)) !!}"`                                                                                                                                                   |
| `web/app/mu-plugins/webikon-security.php`       | The `?author=` block checks `isset($_GET['author'])` (catches `?%61uthor=1`); a load-time filter turns the users sitemap off                                                                                      |
| `config/application.php`                        | `WP_ENV` defaults to `production` instead of `development`; the Sentry DSNs stay undefined when `SENTRY_DISABLED` is set, so it actually turns Sentry off                                                         |
| theme `package.json`                            | Adds `pnpm.overrides` `"minimatch@9": "^9.0.9"` after `packageManager` (dev tooling; `@typescript-eslint/typescript-estree` 6 pins 9.0.3, which has ReDoS advisories). Run `pnpm install` in the theme afterwards |

It also prepends the 2.1.12 block to the root and theme changelogs.

## Manual steps

- **Before applying:** check that every environment's env file sets `WP_ENV`. Without it the
  site now runs as production: no errors on screen, no plugin installs.
- A customized file is left untouched (a lightbox without `export default Lightbox;`, a hero with
  another variable, a different `?author=` check). Port the change from the starter by hand.
- Lightbox captions that pointed at an element (`data-sub-html="#id"`) now show that text
  literally. Nothing in core or the starter uses them.
- A project that loads Sentry through its own mu-plugin already honours `SENTRY_DISABLED`; the
  DSN rewrite is harmless there, and a project without the stock DSN `if`s gets none.
- A theme `package.json` that already has a `pnpm` key gets no override: add
  `"minimatch@9": "^9.0.9"` to its `overrides` by hand.
- `composer update 'symfony/*'` in the theme (http-kernel and routing advisories), then update
  core: `composer update webikon/webentor-core` and `pnpm up @webikon/webentor-core`.
- `WP_HOME` comes from the request's Host header: make sure nginx doesn't route unknown hosts to
  the site (a catch-all default server), or password-reset emails can carry a forged host.
