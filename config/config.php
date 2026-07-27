<?php
/**
 * CyberShield - Core Configuration
 * Version: 1.0.0
 */

// ─── Load Env File ───────────────────────────────────────────────────────────
if (file_exists(dirname(__DIR__) . '/.env')) {
    $lines = file(dirname(__DIR__) . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $key   = trim($parts[0]);
            $value = trim($parts[1]);
            // Remove wrapping quotes
            if (str_starts_with($value, '"') && str_ends_with($value, '"')) {
                $value = substr($value, 1, -1);
            }
            if (!getenv($key)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
    }
}

// ─── Environment ────────────────────────────────────────────────────────────
define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('APP_DEBUG', APP_ENV === 'development');

// ─── Paths ───────────────────────────────────────────────────────────────────
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH',   dirname(__DIR__));
}
define('APP_PATH',    ROOT_PATH . '/app');
define('CORE_PATH',   ROOT_PATH . '/core');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('HELPER_PATH', ROOT_PATH . '/helpers');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/assets/uploads');
define('VIEW_PATH',   APP_PATH  . '/Views');

// ─── Application ─────────────────────────────────────────────────────────────
define('APP_NAME',    'CyberShield');
define('APP_VERSION', '1.0.0');
define('APP_URL',     rtrim(getenv('APP_URL') ?: 'http://localhost/cybershield/public', '/'));
define('ASSET_URL',   APP_URL . '/assets');

// ─── Session ─────────────────────────────────────────────────────────────────
define('SESSION_NAME',     'cybershield_sess');
define('SESSION_LIFETIME', 7200); // 2 hours in seconds

// ─── Security ────────────────────────────────────────────────────────────────
define('CSRF_TOKEN_NAME', '_csrf_token');
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// ─── Upload Settings ─────────────────────────────────────────────────────────
define('MAX_UPLOAD_SIZE',  2097152); // 2MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// ─── Pagination ──────────────────────────────────────────────────────────────
define('DEFAULT_PER_PAGE', 10);

// ─── Error Reporting ─────────────────────────────────────────────────────────
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', ROOT_PATH . '/logs/error.log');
}

// ─── Timezone ────────────────────────────────────────────────────────────────
date_default_timezone_set('UTC');
