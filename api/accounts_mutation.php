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
        $name   = (string)($data["name"] ?? "");
        $mode   = (string)($data["mode"] ?? "Live");
        $type   = (string)($data["type"] ?? "Personal");
        $balance = $data["balance"] ?? 0;
        $target  = $data["target"] ?? 0;
        $dailyDD = $data["daily_dd"] ?? null;
        $maxDD   = $data["max_dd"] ?? null;

        if($name === ""){
            json_response(["error" => "Missing account name"], 400);
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO accounts (name, mode, type, balance, target, daily_dd, max_dd)
            VALUES (:name, :mode, :type, :balance, :target, :daily_dd, :max_dd)
        ");
        $stmt->execute([
            ":name" => $name,
            ":mode" => $mode,
            ":type" => $type,
            ":balance" => $balance,
            ":target" => $target,
            ":daily_dd" => $dailyDD,
            ":max_dd" => $maxDD,
        ]);

        json_response(["ok" => true, "id" => (int)$pdo->lastInsertId()]);
        exit;
    }

    if($action === "delete"){
        $id = (int)($data["id"] ?? 0);
        if($id <= 0){
            json_response(["error" => "Missing account id"], 400);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM accounts WHERE id = :id");
        $stmt->execute([":id" => $id]);
        json_response(["ok" => true, "id" => $id]);
        exit;
    }

    json_response(["error" => "Unknown action"], 400);
} catch (Throwable $e) {
    json_response(["error" => "Account mutation failed", "details" => $e->getMessage()], 500);
}

