<?php
if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("Command line only.");
}

require __DIR__ . "/db.php";

$key = bin2hex(random_bytes(32));  
$stmt = $pdo->prepare("INSERT INTO api_keys (api_key, user_id) VALUES (?, ?)");
$stmt->execute([$key, 1]);

echo "Your API key (copy it now):\n" . $key . "\n";
