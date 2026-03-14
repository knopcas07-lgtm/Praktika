<?php

require_once 'config/db.php';
require_once 'includes/header.php';

$posts_per_page = 4;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $posts_per_page;

$stmt = $pdo->prepare("
    SELECT posts.*, users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $posts_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$posts = $stmt->fetchAll();

$count_stmt = $pdo->query("SELECT COUNT(*) FROM posts");
$total_posts = $count_stmt->fetchColumn();

$total_pages = ceil($total_posts / $posts_per_page);

?>

<div class="container">

    <h2 class="page-title">Последние статьи</h2>

    <div class="posts-grid">

        <?php foreach ($posts as $post): ?>

            <div class="post-card">

                <?php if (!empty($post['image'])): ?>
                    <img 
                        src="<?= htmlspecialchars($post['image']) ?>" 
                        class="post-image"
                        alt="Изображение статьи"
                    >
                <?php endif; ?>

                <h2>
                    <a class="post-name"  href="post.php?id=<?= $post['id'] ?>">
                        <?= htmlspecialchars($post['title']) ?>
                    </a>
                </h2>

                <p class="post-meta">
                    Автор: <?= htmlspecialchars($post['username']) ?> |
                    <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?>
                </p>

                <p>
                    <?= htmlspecialchars(mb_substr($post['content'], 0, 200)) ?>...
                </p>

                <a 
                    class="read-more" 
                    href="post.php?id=<?= $post['id'] ?>"
                >
                    Читать далее →
                </a>

            </div>

        <?php endforeach; ?>

    </div>

    <div class="pagination">

        <?php if ($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>">
                ← Предыдущая
            </a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>

            <a 
                class="<?= ($i == $page) ? 'active' : '' ?>" 
                href="?page=<?= $i ?>"
            >
                <?= $i ?>
            </a>

        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <a href="?page=<?= $page + 1 ?>">
                Следующая →
            </a>
        <?php endif; ?>

    </div>

</div>

<?php require_once 'includes/footer.php'; ?>