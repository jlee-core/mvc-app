<?php
require_once __DIR__ . '/../controllers/UserController.php';

$controller = new UserController();

$action = $_GET['action'] ?? 'index';
//　許可リスト
$allowed = ['index', 'show'];
// 第一引数:値を検索 第二引数:比較方法(===), strictなしなら ==
if (in_array($action, $allowed, true)) {
  $controller->$action();
} else {
  echo "指定されたアクションは存在しません。";
}