<?php
// Run from the command line only:  php make-key.php
// It makes a random key, saves it in api_keys and prints it once.
if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("Command line only.");
}

require __DIR__ . "/db.php";

$key = bin2hex(random_bytes(32));   // 64 hex characters, never typed by hand

$stmt = $pdo->prepare("INSERT INTO api_keys (api_key, user_id) VALUES (?, ?)");
$stmt->execute([$key, 1]);

echo "Your API key (copy it now):\n" . $key . "\n";
