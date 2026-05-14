<?php
declare(strict_types=1);

function db_connection(): PDO
{
    $dbHost = "127.0.0.1";
    $dbPort = 3307;
    $dbName = "tsb_journal";
    $dbUser = "root";
    $dbPass = "";

    return new PDO(
        "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
}
