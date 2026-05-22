<?php

// 環境変数を使う場合
$host = getenv('DB_HOST') ?: 'mysql';
$db   = getenv('DB_DATABASE') ?: 'laravel';
$user = getenv('DB_USERNAME') ?: 'app_user';
$pass = getenv('DB_PASSWORD') ?: 'app_pass';
$port = getenv('DB_PORT') ?: 3306;

$dsn  = "mysql:host={$host};dbname={$db};port={$port};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "DB 接続成功\n";

    $stmt = $pdo->query("SELECT 1 AS result");
    $row  = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "SELECT 1 実行結果: ".$row['result']."\n";

} catch (PDOException $e) {
    echo "接続エラー: ".$e->getMessage()."\n";
}