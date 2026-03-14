<?php
require_once '../includes/admin_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

$stmt = $pdo->query("
    SELECT posts.*, users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
");

$posts = $stmt->fetchAll();
?>

<div class="container admin-page">

    <h1>Посты</h1>

    <a class="btn-add-post" href="post_create.php">Добавить пост</a>

    <table class="admin-table">

        <tr>
            <th>ID</th>
            <th>Заголовок</th>
            <th>Автор</th>
            <th>Дата</th>
            <th>Действия</th>
        </tr>


        <?php foreach($posts as $post): ?>

            <tr>

                <td><?= $post['id'] ?></td>
                <td><?= htmlspecialchars($post['title']) ?></td>
                <td><?= htmlspecialchars($post['username']) ?></td>
                <td><?= date('d.m.Y',strtotime($post['created_at'])) ?></td>

                <td>
                    <a class="btn-outline" href="post_edit.php?id=<?= $post['id'] ?>">
                        Редактировать
                    </a>

                    <a class="btn-danger"
                    href="post_delete.php?id=<?= $post['id'] ?>"
                    onclick="return confirm('Удалить пост?')">
                    Удалить
                    </a>
                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php require_once '../includes/footer.php'; ?>