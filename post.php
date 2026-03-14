<?php
require 'config/db.php';
session_start();

$post_id = $_GET['id'] ?? null;

if (!$post_id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT posts.*, users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    WHERE posts.id = ?
");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    echo "Пост не найден";
    exit;
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
$stmt->execute([$post_id]);
$likes = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT comments.*, users.username
    FROM comments
    JOIN users ON comments.user_id = users.id
    WHERE comments.post_id = ?
    ORDER BY comments.created_at DESC
");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll();

require 'includes/header.php';
?>

<div class="post-card">
    <h2><?= htmlspecialchars($post['title']) ?></h2>
      
    <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="post-image">
    
    <p class="post-meta">
        Автор: <?= htmlspecialchars($post['username']) ?> | <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?>
    </p>
    <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>

    <button class="like-btn" data-post="<?= $post_id ?>">
        ❤️ <span id="like-count"><?= $likes ?></span>
    </button>

    <div class="comments">
        <h2>Комментарии</h2>

        <div id="comments-list">
            <?php foreach ($comments as $comment): ?>
                <div class="comment">
                    <p class="comment-author"><?= htmlspecialchars($comment['username']) ?></p>
                    <p class="comment-text"><?= htmlspecialchars($comment['content']) ?></p>
                    <p class="comment-date"><?= date('d.m.Y H:i', strtotime($comment['created_at'])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form id="comment-form">
                <input type="hidden" name="post_id" value="<?= $post_id ?>">
                <textarea name="content" placeholder="Написать комментарий..." required></textarea>
                <button class="btn">Отправить</button>
            </form>
        <?php else: ?>
            <p>Чтобы оставить комментарий <a href="/auth/login.php">войдите</a></p>
        <?php endif; ?>
    </div>
</div>

<script src="/assets/js/comments.js"></script>
<script src="/assets/js/likes.js"></script>

<?php require 'includes/footer.php'; ?>