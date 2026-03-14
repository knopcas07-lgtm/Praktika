<?php
require_once '../includes/admin_check.php';
require_once '../config/db.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("DELETE FROM posts WHERE id=?");
$stmt->execute([$id]);

header("Location: posts.php");
exit;