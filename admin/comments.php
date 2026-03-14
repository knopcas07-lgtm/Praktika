<?php

require '../config/db.php';
require '../includes/auth_check.php';
require '../includes/admin_check.php';

$stmt = $pdo->query("
    SELECT comments.*, users.username, posts.title
    FROM comments
    JOIN users ON comments.user_id = users.id
    JOIN posts ON comments.post_id = posts.id
    ORDER BY comments.created_at DESC
");

$comments = $stmt->fetchAll();

require '../includes/header.php';
?>

<div class="table-responsive">

    <h1>Комментарии</h1>

    <table class="admin-table">

        <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Пост</th>
            <th>Комментарий</th>
            <th>Дата</th>
            <th>Действие</th>
        </tr>

        <?php foreach ($comments as $comment): ?>

            <tr>

                <td>
                    <?= $comment['id'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($comment['username']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($comment['title']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($comment['content']) ?>
                </td>

                <td>
                    <?= date('d.m.Y H:i', strtotime($comment['created_at'])) ?>
                </td>

                <td>

                    <a
                        class="btn-danger"
                        href="comment_delete.php?id=<?= $comment['id'] ?>"
                        onclick="return confirm('Удалить комментарий?')"
                    >
                        Удалить
                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php require '../includes/footer.php'; ?>