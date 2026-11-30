<?php
require __DIR__ . "/guard.php";   // first line of work: no valid key, no data

header("Content-Type: application/json");

function fail(int $code, string $message): void
{
    http_response_code($code);
    echo json_encode(["error" => $message]);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    $stmt = $pdo->query("SELECT id, name, email FROM students ORDER BY id");
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!is_array($data)) {
        fail(400, "Send a JSON body.");
    }

    $name  = is_string($data["name"] ?? null) ? trim($data["name"]) : "";
    $email = is_string($data["email"] ?? null) ? trim($data["email"]) : "";

    if ($name === "" || mb_strlen($name) > 100) {
        fail(422, "Name is required (up to 100 characters).");
    }
    if ($email !== "" && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100)) {
        fail(422, "Email is not valid.");
    }

    $stmt = $pdo->prepare("INSERT INTO students (name, email) VALUES (?, ?)");
    $stmt->execute([$name, $email === "" ? null : $email]);

    http_response_code(201);
    echo json_encode(["id" => (int) $pdo->lastInsertId(), "name" => $name, "email" => $email === "" ? null : $email]);
    exit;
}

header("Allow: GET, POST");
fail(405, "Method not allowed.");
