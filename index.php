<?php include 'database.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Travel Blog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 class="center-title">Travel Blog</h1>
    <div class="create-btn-wrapper">
        <a href="create.php" class="create-btn big-btn">+ Create New Post</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="success-msg">Blog post deleted successfully.</div>
    <?php endif; ?>

    <?php
    $stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
    while ($row = $stmt->fetch()) {
        echo "<div class='post'>";
        echo "<h2>" . htmlspecialchars($row['title']) . "</h2>";
        echo "<p><i>Category: " . htmlspecialchars($row['category']) . "</i></p>";
        if ($row['image']) {
           
            echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' width='300' style='margin-bottom:10px;'><br>";
        }
        echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
        echo "<small>Posted on: " . htmlspecialchars($row['created_at']) . "</small><br>";
        echo "<div class='btn-group'>";
        echo "<a class='edit-btn' href='edit.php?id=" . $row['id'] . "'>Edit</a> ";
        echo "<a class='delete-btn' href='delete.php?id=" . $row['id'] . "' onclick=\"return confirm('Delete this post?');\">Delete</a>";
        echo "</div>";
        echo "<hr>";
        echo "</div>";
    }
    ?>
</body>
</html>