<?php
// config/db.php

function getPDO(): PDO
{
    $host = 'localhost';
    $dbname = 'testdb';
    $user = 'root';
    $pass = '';

    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    try {
        return new PDO($dsn, $user, $pass, [
            // エラー時に例外を投げる
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // 結果を連想配列で受け取る
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    } catch (PDOException $e) {
        exit('DB接続エラー: ' . $e->getMessage());
    }
}
