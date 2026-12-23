### 2.2.3

- Acorn storage (logs, compiled views, file cache, sessions) moves from `web/app/cache/acorn/` to `storage/` in the project root, outside the web root. If PHP can't write there, Acorn keeps using the old path.
