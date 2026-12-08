### 2.1.11

- Bump the bundled theme to `2.1.11`: `translate:pot` also extracts `webentor-core`'s frontend strings (slider labels, breadcrumbs, 404, post card) from `vendor/`, so they can be translated in the theme's `.po` files. Run `pnpm translate` in the theme afterwards.
- `webentor-core` `0.15.13` (security fixes) is in range of `^0.15`: `composer update webikon/webentor-core` and `pnpm up @webikon/webentor-core`.
