<?php
declare(strict_types=1);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/lib/http.php";

// Allow browser requests from the same origin (and locally even if CORS is strict)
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
        $trade_date   = $data["trade_date"] ?? null;
        $symbol       = $data["symbol"] ?? null;
        $side         = $data["side"] ?? null;
        $entry_price  = $data["entry_price"] ?? null;
        $exit_price   = $data["exit_price"] ?? null;
        $pnl          = $data["pnl"] ?? null;
        $rr           = $data["rr"] ?? null;
        $session_name = $data["session_name"] ?? null;
        $notes        = $data["notes"] ?? null;
        $account_id   = $data["account_id"] ?? null;
        $session_id   = $data["session_id"] ?? null;
        $setup        = $data["setup"] ?? null;
        $checks_json  = $data["checks_json"] ?? null;
        $disc_score   = $data["disc_score"] ?? null;
        $reviewed     = (int)($data["reviewed"] ?? 0);

        if(!$trade_date || !$symbol || !$side){
            json_response(["error" => "Missing required fields"], 400);
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO trades (
                trade_date, symbol, side,
                entry_price, exit_price,
                pnl, rr,
                session_name, notes,
                account_id, session_id, setup,
                checks_json, disc_score, reviewed
            ) VALUES (
                :trade_date, :symbol, :side,
                :entry_price, :exit_price,
                :pnl, :rr,
                :session_name, :notes,
                :account_id, :session_id, :setup,
                :checks_json, :disc_score, :reviewed
            )
        ");
        $stmt->execute([
            ":trade_date" => $trade_date,
            ":symbol" => $symbol,
            ":side" => $side,
            ":entry_price" => $entry_price,
            ":exit_price" => $exit_price,
            ":pnl" => $pnl,
            ":rr" => $rr,
            ":session_name" => $session_name,
            ":notes" => $notes,
            ":account_id" => $account_id,
            ":session_id" => $session_id,
            ":setup" => $setup,
            ":checks_json" => $checks_json,
            ":disc_score" => $disc_score,
            ":reviewed" => $reviewed,
        ]);

        json_response(["ok" => true, "id" => (int)$pdo->lastInsertId()]);
        exit;
    }

    if($action === "update"){
        $id = (int)($data["id"] ?? 0);
        if($id <= 0){
            json_response(["error" => "Missing trade id"], 400);
            exit;
        }

        $trade_date   = $data["trade_date"] ?? null;
        $symbol       = $data["symbol"] ?? null;
        $side         = $data["side"] ?? null;
        $entry_price  = $data["entry_price"] ?? null;
        $exit_price   = $data["exit_price"] ?? null;
        $pnl          = $data["pnl"] ?? null;
        $rr           = $data["rr"] ?? null;
        $session_name = $data["session_name"] ?? null;
        $notes        = $data["notes"] ?? null;
        $account_id   = $data["account_id"] ?? null;
        $session_id   = $data["session_id"] ?? null;
        $setup        = $data["setup"] ?? null;
        $checks_json  = $data["checks_json"] ?? null;
        $disc_score   = $data["disc_score"] ?? null;
        $reviewed     = (int)($data["reviewed"] ?? 0);

        if(!$trade_date || !$symbol || !$side){
            json_response(["error" => "Missing required fields"], 400);
            exit;
        }

        $stmt = $pdo->prepare("
            UPDATE trades SET
                trade_date = :trade_date,
                symbol = :symbol,
                side = :side,
                entry_price = :entry_price,
                exit_price = :exit_price,
                pnl = :pnl,
                rr = :rr,
                session_name = :session_name,
                notes = :notes,
                account_id = :account_id,
                session_id = :session_id,
                setup = :setup,
                checks_json = :checks_json,
                disc_score = :disc_score,
                reviewed = :reviewed
            WHERE id = :id
        ");
        $stmt->execute([
            ":id" => $id,
            ":trade_date" => $trade_date,
            ":symbol" => $symbol,
            ":side" => $side,
            ":entry_price" => $entry_price,
            ":exit_price" => $exit_price,
            ":pnl" => $pnl,
            ":rr" => $rr,
            ":session_name" => $session_name,
            ":notes" => $notes,
            ":account_id" => $account_id,
            ":session_id" => $session_id,
            ":setup" => $setup,
            ":checks_json" => $checks_json,
            ":disc_score" => $disc_score,
            ":reviewed" => $reviewed,
        ]);

        json_response(["ok" => true, "id" => $id]);
        exit;
    }

    if($action === "delete"){
        $id = (int)($data["id"] ?? 0);
        if($id <= 0){
            json_response(["error" => "Missing trade id"], 400);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM trades WHERE id = :id");
        $stmt->execute([":id" => $id]);
        json_response(["ok" => true, "id" => $id]);
        exit;
    }

    if($action === "set_reviewed"){
        $id = (int)($data["id"] ?? 0);
        if($id <= 0){
            json_response(["error" => "Missing trade id"], 400);
            exit;
        }
        $reviewed = (int)($data["reviewed"] ?? 0);
        $stmt = $pdo->prepare("UPDATE trades SET reviewed = :reviewed WHERE id = :id");
        $stmt->execute([":reviewed" => $reviewed, ":id" => $id]);
        json_response(["ok" => true, "id" => $id, "reviewed" => $reviewed]);
        exit;
    }

    json_response(["error" => "Unknown action"], 400);
} catch (Throwable $e) {
    json_response(["error" => "Trade mutation failed", "details" => $e->getMessage()], 500);
}

