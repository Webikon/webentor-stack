# Recipe: Query loop customizations

Adjust `WP_Query` args for `e-query-loop` and `e-picker-query-loop`.

```php
add_filter('webentor/query_loop_args', function ($args, $queryId) {
  if ($queryId === 'homepage-featured') {
    $args['posts_per_page'] = 3;
    $args['ignore_sticky_posts'] = false; // sticky posts first (both loops ignore them since 0.16.2)
  }
  return $args;
}, 10, 2);
```

Both loops set `ignore_sticky_posts` to `true` by default (since core 0.16.2); the filter can turn
it back off per query. Don't do that for `e-picker-query-loop`: it would add posts nobody picked.

Tip: Use with ACF Options to toggle featured content per locale.

