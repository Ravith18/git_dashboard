<?php
declare(strict_types=1);

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/lib/http.php";

try {
    $pdo = db_connection();
} catch (PDOException $e) {
    json_response(["error" => "Database connection failed"], 500);
    exit;
}
