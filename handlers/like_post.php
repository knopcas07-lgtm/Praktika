<?php

require '../config/db.php';
session_start();

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $_SESSION['user_id'];
$post_id = $data['post_id'];

$stmt = $pdo->prepare("
INSERT IGNORE INTO likes (user_id, post_id)
VALUES (?, ?)
");

$stmt->execute([$user_id,$post_id]);

$stmt = $pdo->prepare("
SELECT COUNT(*) FROM likes WHERE post_id = ?
");

$stmt->execute([$post_id]);
$likes = $stmt->fetchColumn();

echo json_encode([
"success"=>true,
"likes"=>$likes
]);