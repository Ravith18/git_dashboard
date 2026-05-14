<?php
declare(strict_types=1);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/lib/http.php";

header("Access-Control-Allow-Origin: *");

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);
if(!is_array($data)){
    json_response(["error" => "Invalid JSON payload"], 400);
    exit;
}

$action = (string)($data["action"] ?? "");

try {
    if($action === "create"){
        $sessionDate = $data["session_date"] ?? null;
        if(!$sessionDate){
            json_response(["error" => "Missing session_date"], 400);
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO sessions (
                session_date, sessions_json,
                bias, market_condition,
                asian_high, asian_low,
                support_level, resistance_level,
                notes
            ) VALUES (
                :session_date, :sessions_json,
                :bias, :market_condition,
                :asian_high, :asian_low,
                :support_level, :resistance_level,
                :notes
            )
        ");
        $stmt->execute([
            ":session_date" => $sessionDate,
            ":sessions_json" => $data["sessions_json"] ?? null,
            ":bias" => $data["bias"] ?? null,
            ":market_condition" => $data["market_condition"] ?? null,
            ":asian_high" => $data["asian_high"] ?? null,
            ":asian_low" => $data["asian_low"] ?? null,
            ":support_level" => $data["support_level"] ?? null,
            ":resistance_level" => $data["resistance_level"] ?? null,
            ":notes" => $data["notes"] ?? null,
        ]);
        json_response(["ok" => true, "id" => (int)$pdo->lastInsertId()]);
        exit;
    }

    if($action === "update"){
        $id = (int)($data["id"] ?? 0);
        if($id <= 0){
            json_response(["error" => "Missing session id"], 400);
            exit;
        }
        $sessionDate = $data["session_date"] ?? null;
        if(!$sessionDate){
            json_response(["error" => "Missing session_date"], 400);
            exit;
        }

        $stmt = $pdo->prepare("
            UPDATE sessions SET
                session_date = :session_date,
                sessions_json = :sessions_json,
                bias = :bias,
                market_condition = :market_condition,
                asian_high = :asian_high,
                asian_low = :asian_low,
                support_level = :support_level,
                resistance_level = :resistance_level,
                notes = :notes
            WHERE id = :id
        ");
        $stmt->execute([
            ":id" => $id,
            ":session_date" => $sessionDate,
            ":sessions_json" => $data["sessions_json"] ?? null,
            ":bias" => $data["bias"] ?? null,
            ":market_condition" => $data["market_condition"] ?? null,
            ":asian_high" => $data["asian_high"] ?? null,
            ":asian_low" => $data["asian_low"] ?? null,
            ":support_level" => $data["support_level"] ?? null,
            ":resistance_level" => $data["resistance_level"] ?? null,
            ":notes" => $data["notes"] ?? null,
        ]);
        json_response(["ok" => true, "id" => $id]);
        exit;
    }

    if($action === "delete"){
        $id = (int)($data["id"] ?? 0);
        if($id <= 0){
            json_response(["error" => "Missing session id"], 400);
            exit;
        }

        // remove linked trades first to keep DB consistent
        $pdo->prepare("DELETE FROM trades WHERE session_id = :id")->execute([":id" => $id]);
        $pdo->prepare("DELETE FROM sessions WHERE id = :id")->execute([":id" => $id]);
        json_response(["ok" => true, "id" => $id]);
        exit;
    }

    json_response(["error" => "Unknown action"], 400);
} catch (Throwable $e) {
    json_response(["error" => "Session mutation failed", "details" => $e->getMessage()], 500);
}

