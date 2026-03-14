<?php
require_once '../includes/admin_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    $image_path = null;

    if (!empty($_FILES['image']['name'])) {
        $target = "../uploads/";
        $filename = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target . $filename;

        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

        $image_path = "uploads/" . $filename;
    }

    $stmt = $pdo->prepare("
        INSERT INTO posts(title, content, image, user_id)
        VALUES(?, ?, ?, ?)
    ");

    $stmt->execute([$title, $content, $image_path, $user_id]);

    header("Location: posts.php");
    exit;
}
?>

<div class="container edit-post-page">

    <h1 class="page-title">Создать пост</h1>

    <form class="form post-form" method="POST" enctype="multipart/form-data">

        <label>Заголовок</label>
        <input type="text" name="title" placeholder="Введите заголовок" required>

        <label>Текст</label>
        <textarea name="content" rows="10" placeholder="Введите текст поста" required></textarea>

        <label>Картинка</label>
        <input type="file" name="image" accept="image/*">

        <button class="btn">Создать</button>

    </form>

</div>

<?php require_once '../includes/footer.php'; ?>