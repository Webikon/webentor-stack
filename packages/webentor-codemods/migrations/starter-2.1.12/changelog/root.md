### 2.1.12

- Bump the bundled theme to `2.1.12`: the lightbox no longer runs editor-supplied HTML, the hero `alt` is escaped, `?%61uthor=1` no longer gets past the username block, the users sitemap is off, a missing `WP_ENV` means `production` and `SENTRY_DISABLED=true` turns Sentry off.
- `webentor-core` `0.15.14` (Contributor XSS fixes) is in range of `^0.15`: `composer update webikon/webentor-core` and `pnpm up @webikon/webentor-core`.
