<?php
// Same connection as Week 7. Every page that needs the database requires this file.
$pdo = new PDO("mysql:host=localhost;dbname=wst_demo;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
