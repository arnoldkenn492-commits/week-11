<?php

require __DIR__ . "/../db.php";

header("Content-Type: application/json");

function deny(): void
{
    http_response_code(401);
    header("WWW-Authenticate: Bearer");
    echo json_encode(["error" => "Unauthorized"]);
    exit;   
}

$header = $_SERVER["HTTP_AUTHORIZATION"] ?? $_SERVER["REDIRECT_HTTP_AUTHORIZATION"] ?? "";
if ($header === "" && function_exists("getallheaders")) {
    $all = array_change_key_case(getallheaders(), CASE_LOWER);
    $header = $all["authorization"] ?? "";
}

if (!preg_match('/^Bearer ([a-f0-9]{64})$/', trim($header), $match)) {
    deny();
}

$stmt = $pdo->prepare("SELECT user_id FROM api_keys WHERE api_key = ? AND revoked_at IS NULL");
$stmt->execute([$match[1]]);
$keyRow = $stmt->fetch();

if ($keyRow === false) {
    deny();
}

$currentUserId = (int) $keyRow["user_id"];
