<?php

require '../config/db.php';
require '../includes/auth_check.php';
require '../includes/admin_check.php';

$id = $_GET['id'] ?? null;

if ($id) {

    $stmt = $pdo->prepare("
        DELETE FROM comments 
        WHERE id = ?
    ");

    $stmt->execute([$id]);

}

header("Location: comments.php");
exit;