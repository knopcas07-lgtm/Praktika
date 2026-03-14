<?php
require_once '../includes/admin_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if(!$post){
    echo "Пост не найден";
    exit;
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $title = $_POST['title'];
    $content = $_POST['content'];

    $image_path = $post['image'];

    if(!empty($_FILES['image']['name'])){

        $filename = time()."_".$_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/".$filename
        );

        $image_path = "uploads/".$filename;

    }

    $stmt = $pdo->prepare("
    UPDATE posts
    SET title=?,content=?,image=?
    WHERE id=?
    ");

    $stmt->execute([$title,$content,$image_path,$id]);

    header("Location: posts.php");
    exit;
}
?>

<div class="container edit-post-page">

    <h1>Редактировать пост</h1>

    <form class="form" method="POST" enctype="multipart/form-data">

        <label>Заголовок</label>
        <input type="text" name="title"
        value="<?= htmlspecialchars($post['title']) ?>">

        <label>Текст</label>
        <textarea name="content" rows="10">
            <?= htmlspecialchars($post['content']) ?>
        </textarea>

        <?php if($post['image']): ?>

            <img src="../<?= $post['image'] ?>"
            style="max-width:200px;margin:10px 0;">

        <?php endif; ?>

        <label>Новая картинка</label>
        <input type="file" name="image">

        <button class="btn">Сохранить</button>

    </form>

</div>

<?php require_once '../includes/footer.php'; ?>