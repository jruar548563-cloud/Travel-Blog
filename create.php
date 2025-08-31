<?php
include 'database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $content = trim($_POST['content']);
    $image = null;

    
    if (empty($title) || empty($category) || empty($content)) {
        $error = "Please fill in all required fields.";
    } else {
        
        if (!empty($_FILES['image']['name'])) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 2 * 1024 * 1024; 

            if (!in_array($_FILES['image']['type'], $allowedTypes)) {
                $error = "Only JPG, PNG, GIF, and WEBP images are allowed.";
            } elseif ($_FILES['image']['size'] > $maxSize) {
                $error = "Image size must be less than 2MB.";
            } else {
                $image = uniqid('img_') . '_' . basename($_FILES['image']['name']);
                $uploadDir = __DIR__ . '/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $uploadPath = $uploadDir . $image;
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $error = "Image upload failed. Please try again.";
                }
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("INSERT INTO posts (title, category, content, image, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$title, $category, $content, $image]);
            $success = "Post created successfully!";
            header("Location: index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create New Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 class="center-title">Create New Travel Post</h1>

    <div class="form-wrapper">
        <?php if ($error): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success-msg"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="post-form">
            <input type="text" name="title" placeholder="Title" required><br>
            <input type="text" name="category" placeholder="Category" required><br>
            <textarea name="content" placeholder="Content" required></textarea><br>
            <input type="file" name="image" accept="image/*"><br>
            <button type="submit" class="create-btn">Create</button>
        </form>
        <br>
        <a href="index.php" class="back-btn">⬅ Back to Blog</a>
    </div>
</body>
</html>