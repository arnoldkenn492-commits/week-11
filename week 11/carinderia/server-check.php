
<?php
// Replace this with your own secret key.
$secretKey = "080426";

// Return 404 if the correct key is not provided.
if (!isset($_GET['key']) || !hash_equals($secretKey, $_GET['key'])) {
    http_response_code(404);
    exit("404 Not Found");
}

header("Content-Type: text/plain; charset=UTF-8");

echo "1. PHP version: " . PHP_VERSION . PHP_EOL;
echo "2. Server software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . PHP_EOL;
echo "3. Server name: " . ($_SERVER['SERVER_NAME'] ?? 'Unknown') . PHP_EOL;
echo "4. Server address: " . ($_SERVER['SERVER_ADDR'] ?? 'Unknown') . PHP_EOL;
echo "5. Server port: " . ($_SERVER['SERVER_PORT'] ?? 'Unknown') . PHP_EOL;
echo "6. Document root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . PHP_EOL;
echo "7. PHP SAPI: " . PHP_SAPI . PHP_EOL;
echo "8. Loaded php.ini: " . (php_ini_loaded_file() ?: 'None') . PHP_EOL;
echo "9. Memory limit: " . ini_get('memory_limit') . PHP_EOL;
echo "10. Upload max filesize: " . ini_get('upload_max_filesize') . PHP_EOL;
echo "11. POST max size: " . ini_get('post_max_size') . PHP_EOL;
