# 0.16.0 — webentor-core 0.16 (theme 2.2.0)

Theme 2.1.12 → 2.2.0. `webentor-core` 0.16.0 renders nested blocks once instead of once per
ancestor. It is a minor release, outside `^0.15`, so the theme's constraints have to move.

## What the codemod does

| File                  | Change                                             |
| --------------------- | -------------------------------------------------- |
| theme `composer.json` | `"webikon/webentor-core": "^0.15…"` → `"^0.16"`    |
| theme `package.json`  | `"@webikon/webentor-core": "^0.15…"` → `"^0.16.0"` |

Only a `^0.15` range in `require`/`require-dev` or `dependencies`/`devDependencies`/`peerDependencies` is
rewritten (never `conflict` or `pnpm.overrides`): a pinned, `dev-*`, linked or already-bumped constraint is left
alone. It also prepends the 2.2.0 block to the root and theme changelogs.

## Manual steps

- **WordPress 6.8 or newer is required.** Older versions build nested blocks before the
  `render_block_data` filter core relies on, so saved wrapper markup would reach the views.
- In the theme: `composer update webikon/webentor-core` and `pnpm install`, then
  `wp acorn optimize:clear`.
- `render_block` filters now also run on nested Webentor blocks. A nested block an editor marked
  hidden ("Hide block", Block Visibility) is now hidden on the frontend; check pages that rely on
  such blocks still showing.
- Custom blocks that render their own children per item (like a query loop calling
  `new WP_Block(...)->render()`) should set `supports.webentor.skipInnerBlocks: true` in
  `block.json`, or the template also renders once in the page's own context.
