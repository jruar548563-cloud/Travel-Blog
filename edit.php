<?php
include 'database.php';

$error = '';
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    echo "Post not found.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $content = trim($_POST['content']);
    $image = $post['image']; 

    if (!empty($_FILES['image']['name'])) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 2 * 1024 * 1024; 
        $fileType = $_FILES['image']['type'];
        $fileSize = $_FILES['image']['size'];
        $fileTmp = $_FILES['image']['tmp_name'];

        if (!in_array($fileType, $allowedTypes)) {
            $error = "Only JPG, PNG, GIF, and WEBP images are allowed.";
        } elseif ($fileSize > $maxSize) {
            $error = "Image size must be less than 2MB.";
        } else {
            if ($image && file_exists(__DIR__ . '/uploads/' . $image)) {
                @unlink(__DIR__ . '/uploads/' . $image);
            }
            $image = uniqid('img_') . '_' . basename($_FILES['image']['name']);
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $uploadPath = $uploadDir . $image;
            if (!move_uploaded_file($fileTmp, $uploadPath)) {
                $error = "Failed to upload image.";
            }
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare("UPDATE posts SET title=?, category=?, content=?, image=? WHERE id=?");
        $stmt->execute([$title, $category, $content, $image, $id]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 class="center-title">Edit Travel Post</h1>
    <div class="form-wrapper">
        <?php if ($error): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="post-form">
            <input type="text" name="title" value="<?= htmlspecialchars($post['title']); ?>" placeholder="Title" required><br>
            <input type="text" name="category" value="<?= htmlspecialchars($post['category']); ?>" placeholder="Category" required><br>
            <textarea name="content" placeholder="Content" required><?= htmlspecialchars($post['content']); ?></textarea><br>
            <?php if ($post['image']): ?>
                <div>
                    <img src="uploads/<?= htmlspecialchars($post['image']); ?>" width="200" style="margin-bottom:10px;"><br>
                    <small>Current Image</small>
                </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*"><br>
            <button type="submit" class="create-btn">Update</button>
        </form>
        <br>
        <a href="index.php" class="back-btn">⬅ Back to Blog</a>
    </div>
</body>
</html>