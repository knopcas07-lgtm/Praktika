<?php
require '../config/db.php';
session_start();

header('Content-Type: application/json');

// Отключаем вывод ошибок
error_reporting(0);
ini_set('display_errors', 0);

$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'];
$content = trim($_POST['content']);

$stmt = $pdo->prepare("
INSERT INTO comments (post_id, user_id, content)
VALUES (?, ?, ?)
");

$stmt->execute([$post_id,$user_id,$content]);

echo json_encode([
"success"=>true,
"username"=>$_SESSION['user_name'],
"content"=>htmlspecialchars($content),
"date"=>date('d.m.Y H:i')
]);