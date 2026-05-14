<?php
declare(strict_types=1);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/lib/http.php";

// Allow browser requests from the same origin
header("Access-Control-Allow-Origin: *");

try {
    $stmt = $pdo->query("
        SELECT
            id,
            name,
            mode,
            type,
            balance,
            target,
            daily_dd,
            max_dd,
            created_at
        FROM accounts
        ORDER BY id DESC
    ");

    json_response($stmt->fetchAll(), 200);
} catch (Throwable $e) {
    json_response(["error" => "Failed to fetch accounts"], 500);
}

