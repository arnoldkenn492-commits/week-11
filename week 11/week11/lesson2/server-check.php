<?php
/*
Week 11 L2 Task 1 - server-check.php  (diagnostic page, READ ONLY - changes nothing)

IMPORTANT: I do not have "card 13", so the eleven facts below are my choice of the standard ones.
If your card lists different eleven, swap them in the $facts array.

HOW TO USE:  http://localhost/week11/lesson2/server-check.php?key=YOUR_SECRET
Wrong or missing key -> 404, exactly like a page that does not exist (reveals nothing).
Delete this file before any real deployment.
*/
declare(strict_types=1);

const SECRET_KEY = 'change-me-to-a-long-random-string';   // <<< put your own secret key here

$given = $_GET['key'] ?? '';
if (!is_string($given) || !hash_equals(SECRET_KEY, $given)) {
    http_response_code(404);
    echo '<!DOCTYPE html><html><head><title>404 Not Found</title></head><body><h1>Not Found</h1>',
         '<p>The requested URL was not found on this server.</p></body></html>';
    exit;
}

header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex');

$facts = [
    '1. Web server software'        => $_SERVER['SERVER_SOFTWARE'] ?? 'unknown',
    '2. Server API (SAPI)'          => PHP_SAPI,
    '3. PHP version'                => PHP_VERSION,
    '4. Operating system'           => PHP_OS_FAMILY . ' (' . php_uname('s') . ' ' . php_uname('r') . ')',
    '5. Loaded php.ini'             => php_ini_loaded_file() ?: 'none',
    '6. Extra ini files scanned'    => php_ini_scanned_files() ?: 'none',
    '7. Document root'              => $_SERVER['DOCUMENT_ROOT'] ?? 'unknown',
    '8. This script path'           => __FILE__,
    '9. display_errors'             => (string) ini_get('display_errors'),
    '10. upload_max_filesize / post_max_size' => ini_get('upload_max_filesize') . ' / ' . ini_get('post_max_size'),
    '11. HTTPS in use?'             => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'yes' : 'no',
];

foreach ($facts as $label => $value) {
    echo str_pad($label, 42), ': ', $value, "\n";
}

echo "\nApache modules (mod_rewrite loaded?): ";
echo function_exists('apache_get_modules')
    ? (in_array('mod_rewrite', apache_get_modules(), true) ? 'yes' : 'no')
    : 'not available (not running as an Apache module)';
echo "\n";
