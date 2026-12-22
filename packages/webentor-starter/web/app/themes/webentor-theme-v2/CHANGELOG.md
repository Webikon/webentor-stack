# Webentor Theme Changelog

### Version 2.2.3

- `config/logging.php`: Acorn logs go to `storage/logs/` in the project root, outside the web
  root, instead of `web/app/cache/acorn/logs/`. See the starter changelog for the migration.

### Version 2.2.2

- Locks `webentor-core` 0.16.3 (no more mbstring deprecation from `@sliderContent`). See the
  starter changelog.

### Version 2.2.1

- Locks `webentor-core` 0.16.2 (query-loop ordering and sticky posts, button escaping, hidden
  tabs). See the starter changelog.

### Version 2.2.0

- `webentor-core` `^0.16`: nested blocks render once. See the starter changelog for the
  migration.

### Version 2.1.12

- Security: the lightbox rebuilds every slide from escaped values and the hero `alt` is escaped.
  Symfony 7.4.24+ and patched dev dependencies (`minimatch@9` override). See the starter
  changelog for the migration.

### Version 2.1.11

- `translate:pot` also extracts `webentor-core`'s frontend strings from `vendor/`, so they can be
  translated in the theme's `.po` files. See the starter changelog for the migration.

### Version 2.1.10

- Security updates: Symfony 7.4.23 (runtime, via Acorn), Vite 8.3.7 and patched transitive dev deps.
  Locks `webentor-core` 0.15.11 (custom block colours). See the starter changelog for the migration.

### Version 2.1.9

- **Fix: the lock installs on PHP 8.3 again.** 2.1.7 and 2.1.8 locked Symfony 8.1 (PHP >=8.4.1)
  through Acorn; it is back on Symfony 7.4 LTS. `config.platform.php` is pinned to `8.3.0`, so
  updates resolve for the floor. See the starter changelog for the migration.

### Version 2.1.8

- Locks `webentor-core` 0.15.10 (npm and Composer), up from 0.15.9. See the core changelog.

### Version 2.1.7

- **Node 24 floor** (`engines.node >=24.0.0`), the same as `webentor-core`. Node 20 is past
  end of life.
- Version aligned with the starter: both are 2.1.7 (2.1.6 skipped for the theme).
- **`@wordpress/*` ranges describe WordPress 7.1.2**, which bundles block-editor 16,
  components 37, compose 8.4, element 8.3 and icons 15.2. These run from `window.wp`, so
  the ranges only drive types and lint. The same ranges are set in `webentor-core`. The
  unused `@wordpress/block-library` is removed.
- Locks `webentor-core` 0.15.9 (npm and Composer), up from 0.15.4.
- `@webikon/webentor-configs` `^1.1.1`: its Stylelint preset exempts Tailwind at-rules, so
  `lint:css` passes on `@apply` again.
- Dependency refresh within range: Vite 8.3, Tailwind 4.3.3, typescript-eslint 8.71, Acorn 6.3,
  acf-composer 3.4.7 and smaller patches. Dev: PHP_CodeSniffer 4, `lint-staged` 17 (needs
  Node 22.22 or later, covered by the new floor).
- Held majors, with the reason:
  - ESLint 10 and `@eslint/js` 10: `eslint-plugin-react` supports ESLint up to 9.7.
  - React 19: WordPress 7.1 still ships React 18.
  - TypeScript 7: `typescript-eslint` needs a version below 6.1.
  - `vite-plugin-external` 8: `@kucrut/vite-for-wp` 0.12 requires 6.

### Version 2.1.5

- Version bump in lockstep with starter 2.1.5; no theme code changes. Verified against
  WordPress 7.1 (all blocks valid, no deprecations).

### Version 2.1.4

- **Gravity Forms button filters no longer rebuild GF's markup.** `gform_submit_button` used to
  emit a hand-written `<button>`, dropping the `onclick` and `data-submission-type` GF 3 submits
  through — GF logged "Unsupported submission flow detected" on every render. The filters now append
  classes with `WP_HTML_Tag_Processor`, leaving every other attribute untouched, so the form editor's
  full-width setting survives too. `gform_next_button` and `gform_previous_button` are now filtered
  as well, so multi-page forms no longer mix themed and default buttons.
- Add `resources/styles/misc/_datepicker.css` — GF 3 replaced the jQuery UI datepicker with a
  WhatSock calendar, so the old `.ui-datepicker*` rules were dead. `dashicons` is enqueued per-form
  for the toggle glyph.
- Drop the dead `input[type='submit'].gform_button` rule from `_form.css`; the theme has emitted a
  `<button>` for years.

### Version 2.1.3

- Version-sync release only: kept in lockstep with starter `2.1.3`, whose change is the project-metadata file at the starter root (`.webikon/project.json`). No theme file changed — no consumer action.

### Version 2.1.2

- **Align `@wordpress/*` devDependencies with the WP 7.0 runtime.** These imports are externalized to `window.wp.*`, so the WP-bundled versions are what actually runs; declared ranges now match them instead of npm latest: `components` `^32.2.1`, `icons` `^11.7.1`, `block-editor` `^15.13.2`, `blocks` `^15.13.1`, `block-library` `^9.40.2`, `i18n` `^6.13.1`. Newly declares the externalized imports the theme/core code uses (`compose` `^7.40.1`, `data` `^10.40.1`, `element` `^6.40.1`, `hooks` `^4.40.1`, `html-entities` `^4.40.1`) and removes the unused webpack-era `@wordpress/dependency-extraction-webpack-plugin`. Types/lint-only; runtime is unchanged.
- Bump `webentor-core` to `0.15.4` (within the existing `^0.15` range — no constraint change). Transparent patch: restores inspector-control spacing under WordPress 7.0 (`__nextHasNoMarginBottom` default flip in `@wordpress/components` 32) — editor-only, no template or API changes.
- Existing projects can apply the manifest alignment via `pnpm dlx @webikon/webentor-codemods run starter-2.1.2` (dry-run by default, `--apply` to write), then `pnpm up @webikon/webentor-core` and `composer update webikon/webentor-core`.

### Version 2.1.1

- Bump `roots/acorn` to `^6.0` (from `^5.0`) — Acorn 6 ships Laravel 13 components.
  - **Breaking runtime behavior for existing sites:** Laravel 13 changes the default cache-prefix / session-cookie / Redis-prefix separators (underscores → hyphens), which **invalidates existing caches and logs out all sessions** unless `CACHE_PREFIX`, `SESSION_COOKIE`, and `REDIS_PREFIX` are pinned in `.env`. The SMTP `MAIL_ENCRYPTION` env var is renamed to `MAIL_SCHEME`. Requires PHP `>=8.3` (already the theme floor).
  - After upgrading, run `composer update` then `wp acorn optimize:clear` to rebuild Acorn's cached bootstrap files.
- Bump `webentor-core` to `0.15.1` (within the existing `^0.15` range — no constraint change). Transparent patch: fixes focal-point cropping in responsive `<source srcset>` (no API change for consumers).
- The `roots/acorn` bump is reproducible in existing projects via `pnpm dlx @webikon/webentor-codemods run starter-2.1.1`; the `.env` changes above are a manual step (documented in the codemod README).

### Version 2.1.0

- Bump `webentor-core` to `^0.15` (from `^0.13`), which also brings the `0.14.0` overlay/`l-section` extensibility work and the `0.14.1` frontend `wp-i18n` fix transparently via core.
- **Vite 8 / Rolldown toolchain migration:**
  - Dependency bumps: `vite` `^8`, `@roots/vite-plugin` `^2.2.0`, `@vitejs/plugin-react` `^6`, `laravel-vite-plugin` `^3`, `@webikon/webentor-configs` `^1.1.0`.
  - `vite.config.js`: replace the local `wp_scripts()` + `react()` plugins with `...wordpressExternals(command)` from `@webikon/webentor-configs/vite`, and wrap the config as `defineConfig(({ command }) => ({ … }))`.
  - `resources/scripts/app.ts`: the static-asset glob now uses `import.meta.glob([...], { eager: true, query: '?url', import: 'default' })` so Rolldown versions images/fonts into the manifest.
- All theme dependency bumps and the `app.ts` change are reproducible in existing projects via `pnpm dlx @webikon/webentor-codemods run 0.15.0`; apply the `vite.config.js` change by hand (documented in the codemod README).

### Version 2.0.7

- Bump `webentor-core` to `^0.13` (WordPress 7.0 / PHP 8.4 block-editor deprecation fixes).
- Enqueue theme block-editor styles on `enqueue_block_assets` (guarded by `is_admin()`) instead of `enqueue_block_editor_assets`, so WordPress routes them into the editor iframe correctly (fixes "added to the iframe incorrectly" on WP 7.0). Styles remain off the public frontend.
- Update `@wordpress/*` dev dependencies to latest stable (block-editor/blocks 15.21, components 35, block-library 9.48, i18n 6.21, icons 14, dependency-extraction 6.48), `@10up/block-components` 1.22.2, `@alpinejs/intersect` 3.15.12.
- Update dev tooling, including majors: `stylelint` 17 + `stylelint-config-recommended` 18, `@types/wordpress__block-editor` 15, `prettier-plugin-tailwindcss` 0.8 (plus `typescript-eslint` 8.61, `prettier` 3.8, `postcss` 8.5, `tailwindcss` 4.3). ESLint 10, React 19, Vite 8, TypeScript 6, lint-staged 17 held back.
- All theme dependency bumps for 0.13.0 are reproducible in existing projects via `pnpm dlx @webikon/webentor-codemods run 0.13.0`.

### Version 2.0.6

- Bump `webentor-core` to `^0.12`
- Remove `require_once WEBENTOR_CORE_PHP_PATH . '/init.php'` from `functions.php` — webentor-core now auto-loads via `WebentorCoreServiceProvider` (Acorn auto-discovery). The `WEBENTOR_CORE_PHP_PATH` constant define is kept because `config/view.php` still uses it for core view paths.

### Version 2.0.5

- Remove Blade directives (`@sliderContent`, `@enqueueScripts`, `@xdebugBreak`) — now registered by `WebentorCoreServiceProvider`
- Remove `Button` and `Slider` View Components — now provided by `webentor-core`, themes can override by extending `Webentor\Core\View\Components\Button`
- Remove core block `data.php` glob from `ThemeServiceProvider` — now loaded by `WebentorCoreServiceProvider`

### Version 2.0.4

- Move from alias `@webentorCore` to direct imports with `@webikon/webentor-core`

### Version 2.0.3

- Fix Vite blocks build for Windows using Herd
- Add buildSafelist to webentor-config
- Add `@webikon/webentor-configs`

### Version 2.0.2

- Add `opacity-30` class to safelist
- Remove link decoration in `theme.json`
- Add icon name class to Button
- Add Flexbox Order values to webentor-config
- Fix global font-family style
- Fix eslint tsconfigRootDir warning
- Fix Vite publicDir error
- Add theme icons register
- Remove WP auto sizes for images
- **BREAKING:** Add gallery Lightbox variant
- **BREAKING:**: Add `aspect-ratio` config to `webentor-config.ts`
- **BREAKING:**: Change view paths for Blade `blocks` and `core-components`. Now these folder names doesn't need to be included in the path when including views from them.
  - Replace `core-components.button.button` and `core-components.slider.slider` with `button.button` and `slider.slider`
  - If you included blocks as `blocks.blockName.view`, remove `blocks.` and leave just `blockName.view`
- **BREAKING:** Change `webentor-config.ts` to simplified version which gets its default values from core

### Version 2.0.1

- Update node deps
- Update composer deps
- Add `.npmrc`, remove `globals` node package
- Replace `yarn` with `pnpm`
- Fix stylelint config

### Version 2.0.0

- Upgrade to Tailwind v4
- Refactor BudJS to Vite
- Refactor to ESM modules
- Update ESLint to v9
- Extract core functionality to separate packages

### Version 1.3.0

- BREAKING CHANGES!!!
- Rework all blocks to native
- Add Typescript
- Refactor block register with BudJS API
- Remove ACF blocks

### Version 1.2.0

- Rework Mix to BudJS
- Fix stylelint
- Backport features and improvements
- Bake theme into Bedrock stack

### Version 1.1.0

- Completely reworked **webentor/e-slider** block
- Rework block Responsive settings
- Add native blocks
- Switch to yarn

### Version 1.0.1

- Add Image block and helpers

### Version 1.0.0

- Initial version
