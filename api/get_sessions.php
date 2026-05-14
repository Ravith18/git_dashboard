<?php
declare(strict_types=1);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/lib/http.php";

header("Access-Control-Allow-Origin: *");

try {
    $stmt = $pdo->query("
        SELECT
            id,
            session_date,
            sessions_json,
            bias,
            market_condition,
            asian_high,
            asian_low,
            support_level,
            resistance_level,
            notes,
            created_at
        FROM sessions
        ORDER BY session_date DESC, id DESC
        LIMIT 500
    ");

    json_response($stmt->fetchAll(), 200);
} catch (Throwable $e) {
    json_response(["error" => "Failed to fetch sessions"], 500);
}

