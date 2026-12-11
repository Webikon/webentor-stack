<?php

/**
 * Plugin Name: Webentor E2E render count
 * Description: Test-site only (copied by scripts/test-env-setup.sh). With ?e2e_render_count, prints how many
 * times each anchored Webentor block rendered, so E2E specs can catch duplicate render passes.
 */

if (!isset($_GET['e2e_render_count'])) {
    return;
}

$webentor_e2e_render_counts = [];

add_filter('render_blade_block', function ($content, $parsed_block) use (&$webentor_e2e_render_counts) {
    $anchor = $parsed_block['attrs']['anchor'] ?? null;
    if ($anchor) {
        $webentor_e2e_render_counts[$anchor] = ($webentor_e2e_render_counts[$anchor] ?? 0) + 1;
    }

    return $content;
}, 10, 2);

add_action('wp_footer', function () use (&$webentor_e2e_render_counts) {
    echo '<script type="application/json" id="e2e-render-count">' . wp_json_encode($webentor_e2e_render_counts) . '</script>';
}, PHP_INT_MAX);
