<?php
/**
 * Integrity Plumbing — Centralized Configuration
 */

/**
 * Read a private setting from the server environment or the .env file in the
 * site root. Secrets belong there, never in this file. See .env.example.
 */
function env_setting($key, $default = '') {
    static $file_values = null;

    if ($file_values === null) {
        $file_values = [];
        $path = __DIR__ . '/../.env';
        $lines = is_readable($path) ? file($path, FILE_IGNORE_NEW_LINES) : [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            list($name, $value) = array_map('trim', explode('=', $line, 2));
            if (preg_match('/^(["\'])(.*)\1$/', $value, $match)) {
                $value = $match[2];
            }
            $file_values[$name] = $value;
        }
    }

    $value = getenv($key);
    if ($value === false) {
        $value = $file_values[$key] ?? '';
    }
    return $value === '' ? $default : $value;
}

// OpenAI API Key (optional, enables live chatbot replies)
define('OPENAI_API_KEY', env_setting('OPENAI_API_KEY'));

// Company Info
define('COMPANY_NAME', 'Integrity Plumbing');
define('COMPANY_PHONE', '(918) 955-4160');
define('COMPANY_EMAIL', 'integrityplumbingdc@me.com');
define('COMPANY_ADDRESS', '17713 E 92nd St N, Owasso, OK 74055');

// Where new leads are sent
define('LEADS_EMAIL', env_setting('LEADS_EMAIL', COMPANY_EMAIL));

// SMTP Configuration (values come from .env)
define('SMTP_HOST', env_setting('SMTP_HOST'));
define('SMTP_PORT', (int) env_setting('SMTP_PORT', '587'));       // 587 for TLS, 465 for SSL
define('SMTP_ENCRYPTION', env_setting('SMTP_ENCRYPTION', 'tls')); // 'tls', 'ssl' or 'none'
define('SMTP_USERNAME', env_setting('SMTP_USERNAME'));
define('SMTP_PASSWORD', env_setting('SMTP_PASSWORD'));
define('SMTP_FROM_EMAIL', env_setting('SMTP_FROM_EMAIL', SMTP_USERNAME));
define('SMTP_FROM_NAME', 'Integrity Plumbing');

// Lead timestamps use local Oklahoma time
date_default_timezone_set('America/Chicago');

// Rate Limiting
define('RATE_LIMIT_MAX', 20);          // Max requests per window
define('RATE_LIMIT_WINDOW', 3600);     // Window in seconds (1 hour)
define('RATE_LIMIT_DIR', __DIR__ . '/../.rate_limits/');

// Error Reporting — suppress display, log to server
ini_set('display_errors', '0');
error_reporting(E_ALL);
ini_set('log_errors', '1');

// Blog Settings
define('BLOG_POSTS_DIR', __DIR__ . '/../blog/posts/');
define('BLOG_BASE_URL', '/blog/');
