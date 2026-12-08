# starter-2.1.11 — core strings in the theme's translation catalog

Theme 2.1.10 → 2.1.11. Core prints its frontend strings (slider labels, breadcrumbs, 404 page,
post card) in the theme's `webentor` text domain, but neither the theme's `translate:pot` nor
Loco scanned `vendor/`, so they never reached the `.po` files.

## What the codemod does

Rewrites the theme `package.json` `translate:pot` include list, only when it is the stock one:

```diff
- --include=\"parts,templates,app,resources\"
+ --include=\"vendor/webikon/webentor-core/app,vendor/webikon/webentor-core/resources,parts,templates,app,resources\"
```

and prepends the 2.1.11 block to the root and theme changelogs.

## Manual steps

- A customized include list is left untouched: add the two vendor paths by hand, **first** in
  the list. `make-pot` uses the first include that matches a file, and `app` matches
  `vendor/…/app` with a lower score than the default `vendor` exclude, so later entries are ignored.
- Run `pnpm translate` in the theme and translate the new strings.
- Update core: `composer update webikon/webentor-core` and `pnpm up @webikon/webentor-core`.
