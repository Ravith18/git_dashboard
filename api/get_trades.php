<?php
declare(strict_types=1);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/lib/http.php";

try {
    $stmt = $pdo->query("
        SELECT
            id,
            trade_date,
            symbol,
            side,
            entry_price,
            exit_price,
            pnl,
            rr,
            session_name,
            notes,
            account_id,
            session_id,
            setup,
            checks_json,
            disc_score,
            reviewed
        FROM trades
        ORDER BY trade_date DESC, id DESC
        LIMIT 200
    ");

    json_response($stmt->fetchAll(), 200);
} catch (Throwable $e) {
    json_response(["error" => "Failed to fetch trades"], 500);
}
