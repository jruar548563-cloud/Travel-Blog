
<?php
include 'database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
   
    $stmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch();
    if ($post && $post['image']) {
        @unlink('uploads/' . $post['image']);
    }

    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?deleted=1");
    exit;
}
?>