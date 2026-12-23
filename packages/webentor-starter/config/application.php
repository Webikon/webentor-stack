<?php

/**
 * Your base production configuration goes in this file. Environment-specific
 * overrides go in their respective config/environments/{{WP_ENV}}.php file.
 *
 * A good default policy is to deviate from the production config as little as
 * possible. Try to define as much of your configuration in this file as you
 * can.
 */

use function Env\env;
use Roots\WPConfig\Config;

/**
 * Directory containing all of the site's files
 *
 * @var string
 */
$root_dir = dirname(__DIR__);

/**
 * Document Root
 *
 * @var string
 */
$webroot_dir = $root_dir . '/web';


/**
 * Use Dotenv to set required environment variables and load .env file in root
 * .env.local will override .env if it exists
 */
if (file_exists($root_dir . '/.env')) {
    $env_files = file_exists($root_dir . '/.env.local')
    ? ['.env', '.env.local']
    : ['.env'];

    $dotenv = Dotenv\Dotenv::createUnsafeImmutable($root_dir, $env_files, false);

    $dotenv->load();

    // $dotenv->required(['WP_HOME', 'WP_SITEURL']);
    if (!env('DATABASE_URL')) {
        $dotenv->required(['DB_NAME', 'DB_USER', 'DB_PASSWORD']);
    }
}

// Host root, this would be used in WP_HOME env and should fix the multisite issue where all urls are get from the main site
// See: https://github.com/roots/bedrock/issues/325
// See: https://github.com/roots/bedrock/pull/216/files
$webroot_host = (env('WP_NO_SSL') == 'true' ? 'http://' : 'https://') . (!empty($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost');

/**
 * Set up our global environment constant and load its config first
 * Default: production, so a missing WP_ENV never displays errors or allows file mods
 *
 * WP_ENV and WP_ENVIRONMENT_TYPE defined in Gitlab for staging/prod
 */
define('WP_ENV', env('WP_ENV') ?: 'production');

/**
 * Infer WP_ENVIRONMENT_TYPE based on WP_ENV
 */
if (! env('WP_ENVIRONMENT_TYPE') && in_array(WP_ENV, ['production', 'staging', 'development', 'local'])) {
    Config::define('WP_ENVIRONMENT_TYPE', WP_ENV);
}

/**
 * URLs
 */
Config::define('WP_HOME', $webroot_host);
Config::define('WP_SITEURL', "$webroot_host/wp");
Config::define('FS_METHOD', 'direct');


/**
 * Custom Content Directory
 */
Config::define('CONTENT_DIR', '/app');
Config::define('WP_CONTENT_DIR', $webroot_dir . Config::get('CONTENT_DIR'));
Config::define('WP_CONTENT_URL', $webroot_host . Config::get('CONTENT_DIR'));

/**
 * Acorn storage (logs, compiled views, file cache, sessions) outside the web root.
 * Acorn creates the folders only for its default path, web/app/cache/acorn, and fails to boot
 * without framework/cache. If PHP can't write here, keep that default instead of going down.
 */
$acorn_storage = $root_dir . '/storage';
$acorn_storage_ready = true;
foreach (['framework/cache', 'framework/views', 'framework/sessions', 'logs'] as $acorn_dir) {
    // @: concurrent first requests may race to create it
    is_dir("$acorn_storage/$acorn_dir") || @mkdir("$acorn_storage/$acorn_dir", 0755, true);
    $acorn_storage_ready = $acorn_storage_ready && is_writable("$acorn_storage/$acorn_dir");
}
if ($acorn_storage_ready) {
    Config::define('ACORN_STORAGE_PATH', $acorn_storage);
}

/**
 * DB settings
 */
if (env('DB_SSL')) {
    Config::define('MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL);
}

Config::define('DB_NAME', env('DB_NAME'));
Config::define('DB_USER', env('DB_USER'));
Config::define('DB_PASSWORD', env('DB_PASSWORD'));
Config::define('DB_HOST', env('DB_HOST') ?: 'localhost');
Config::define('DB_CHARSET', 'utf8mb4');
Config::define('DB_COLLATE', '');
$table_prefix = env('DB_PREFIX') ?: 'wp_';

if (env('DATABASE_URL')) {
    $dsn = (object) parse_url(env('DATABASE_URL'));

    Config::define('DB_NAME', substr($dsn->path, 1));
    Config::define('DB_USER', $dsn->user);
    Config::define('DB_PASSWORD', isset($dsn->pass) ? $dsn->pass : null);
    Config::define('DB_HOST', isset($dsn->port) ? "{$dsn->host}:{$dsn->port}" : $dsn->host);
}

/**
 * Authentication Unique Keys and Salts
 */
Config::define('AUTH_KEY', env('AUTH_KEY'));
Config::define('SECURE_AUTH_KEY', env('SECURE_AUTH_KEY'));
Config::define('LOGGED_IN_KEY', env('LOGGED_IN_KEY'));
Config::define('NONCE_KEY', env('NONCE_KEY'));
Config::define('AUTH_SALT', env('AUTH_SALT'));
Config::define('SECURE_AUTH_SALT', env('SECURE_AUTH_SALT'));
Config::define('LOGGED_IN_SALT', env('LOGGED_IN_SALT'));
Config::define('NONCE_SALT', env('NONCE_SALT'));

/**
 * Custom Settings
 */
Config::define('AUTOMATIC_UPDATER_DISABLED', true);
Config::define('DISABLE_WP_CRON', env('DISABLE_WP_CRON') ?: false);

// Disable the plugin and theme file editor in the admin
Config::define('DISALLOW_FILE_EDIT', true);

// Disable plugin and theme updates and installation from the admin
Config::define('DISALLOW_FILE_MODS', true);

// Limit the number of post revisions
Config::define('WP_POST_REVISIONS', env('WP_POST_REVISIONS') ?? true);

// Multisite
if (env('DOMAIN_CURRENT_SITE')) {
    Config::define('WP_ALLOW_MULTISITE', true);
    Config::define('MULTISITE', true);
    Config::define('SUBDOMAIN_INSTALL', false);
    $base = '/';
    Config::define('DOMAIN_CURRENT_SITE', env('DOMAIN_CURRENT_SITE'));
    Config::define('PATH_CURRENT_SITE', '/');
    Config::define('SITE_ID_CURRENT_SITE', 1);
    Config::define('BLOG_ID_CURRENT_SITE', 1);
    Config::define('SUNRISE', true);
}

/**
 * REDIS CLIENT
 */
// Only override when set: empty strings beat the drop-in's 127.0.0.1:6379 defaults, and phpredis needs an int port
if (env('REDIS_HOST')) {
    Config::define('WP_REDIS_HOST', env('REDIS_HOST'));
}
if (env('REDIS_PORT')) {
    Config::define('WP_REDIS_PORT', (int) env('REDIS_PORT'));
}
Config::define('WP_REDIS_DISABLED', env('WP_REDIS_DISABLED'));
// Default on: sites often share one Redis db, where a full flush would wipe every site's cache
Config::define('WP_REDIS_SELECTIVE_FLUSH', env('WP_REDIS_SELECTIVE_FLUSH') ?? true);

/**
 * Define SENTRY vars.
 */
$sentry_php_dsn = env('WP_SENTRY_PHP_DSN') ?: env('SENTRY_PHP_DSN') ?: env('SENTRY_DSN_PHP');
if ($sentry_php_dsn && !env('SENTRY_DISABLED')) {
    Config::define('WP_SENTRY_PHP_DSN', $sentry_php_dsn);
}
$sentry_js_dsn = env('WP_SENTRY_BROWSER_DSN') ?: env('SENTRY_BROWSER_DSN') ?: env('SENTRY_DSN_JS');
if ($sentry_js_dsn && !env('SENTRY_DISABLED')) {
    Config::define('WP_SENTRY_BROWSER_DSN', $sentry_js_dsn);
}
Config::define('SENTRY_DISABLED', env('SENTRY_DISABLED') ?? false);
/**
 * Override per environment with WP_SENTRY_ERROR_TYPES. An env value is a STRING
 * and `E_ALL & ~E_DEPRECATED` cannot be evaluated from one safely, so two forms
 * are accepted:
 *   WP_SENTRY_ERROR_TYPES=4437      an explicit bitmask
 *   WP_SENTRY_ERROR_TYPES=all       everything, while chasing something specific
 *   WP_SENTRY_ERROR_TYPES=fatals    fatals only, for a noisy legacy site
 */
$sentry_error_presets = [
    'all'     => E_ALL,
    'default' => E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_USER_DEPRECATED & ~E_USER_NOTICE,
    'fatals'  => E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR,
];
$sentry_error_types = env('WP_SENTRY_ERROR_TYPES');

if (is_numeric($sentry_error_types)) {
    // Tested numerically, not by truthiness: 0 means "report nothing" and is a
    // legitimate value a truthiness check would silently replace with the default.
    Config::define('WP_SENTRY_ERROR_TYPES', (int) $sentry_error_types);
} else {
    $sentry_error_preset = is_string($sentry_error_types)
        ? strtolower(trim($sentry_error_types))
        : '';

    Config::define(
        'WP_SENTRY_ERROR_TYPES',
        $sentry_error_presets[$sentry_error_preset] ?? $sentry_error_presets['default']
    );
}

/**
 * WP Rocket settings.
 * So we can use plugin from Composer
 */
if (env('WP_ROCKET_KEY')) {
    Config::define('WP_ROCKET_KEY', env('WP_ROCKET_KEY'));
}
if (env('WP_ROCKET_EMAIL')) {
    Config::define('WP_ROCKET_EMAIL', env('WP_ROCKET_EMAIL'));
}

/**
 * Debugging Settings
 */
Config::define('WP_DEBUG_DISPLAY', env('WP_DEBUG_DISPLAY'));
Config::define('WP_DEBUG_LOG', env('WP_DEBUG_LOG'));
Config::define('SCRIPT_DEBUG', env('SCRIPT_DEBUG'));
Config::define('WP_DEVELOPMENT_MODE', env('WP_DEVELOPMENT_MODE'));
ini_set('display_errors', '0');

/**
 * Allow WordPress to detect HTTPS when used behind a reverse proxy or a load balancer
 * See https://codex.wordpress.org/Function_Reference/is_ssl#Notes
 */
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

$env_config = __DIR__ . '/environments/' . WP_ENV . '.php';

if (file_exists($env_config)) {
    require_once $env_config;
}

Config::apply();

/**
 * Bootstrap WordPress
 */
if (! defined('ABSPATH')) {
    define('ABSPATH', $webroot_dir . '/wp/');
}
