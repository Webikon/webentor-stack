# starter-2.2.3 — Acorn storage outside the web root

Acorn keeps its logs, compiled views, file cache and sessions in `web/app/cache/acorn/`, inside
the web root. A web server without a rule for that folder serves `laravel.log` as a download.

## What the codemod does

Adds a block to `config/application.php`, after the stock `WP_CONTENT_URL` define. It creates
`storage/framework/{cache,views,sessions}` and `storage/logs` in the project root and sets
`ACORN_STORAGE_PATH`. If PHP can't write to all four, the constant stays undefined and Acorn keeps
using `web/app/cache/acorn/`, so the site stays up.

It also prepends the 2.2.3 block to the root and theme changelogs.

A file without the stock `WP_CONTENT_URL` line or `$root_dir`, or one that already mentions
`ACORN_STORAGE_PATH`, is left alone: copy the block from the starter by hand.

## Manual steps

- Add `/storage/` to the root `.gitignore`.
- The deploy needs no step to create the folders: the first request or `wp` command does it. A
  deploy that rsyncs the whole project root with `--delete` must exclude `/storage/`.
- After the deploy, open a page, then check that `storage/framework/cache/packages.php` exists and
  that the web server's PHP user can write to `storage/`. When `wp` runs as a different user, it
  can create `storage/` first and lock PHP out: the site then stays on the old path while
  `wp acorn optimize:clear` clears the new one. Fix the owner of `storage/`.
- Once `storage/` is in use, delete `web/app/cache/acorn/` on every server. Old logs stay
  downloadable until then.
- Update anything that names `web/app/cache/acorn` (CI variables, cleanup scripts).
