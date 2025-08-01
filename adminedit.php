<?php
include 'config.php';

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id = $conn->real_escape_string($_GET['id']);
$message = '';

// Fetch blog data
$sql = "SELECT * FROM blogs WHERE id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    $message = "Blog not found.";
} else {
    $blog = $result->fetch_assoc();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $email = $conn->real_escape_string($_POST['email']);
    $content = $conn->real_escape_string($_POST['content']);
    $image_url = $conn->real_escape_string($_POST['image_url']);

    $updateQuery = "
        UPDATE blogs 
        SET title = '$title', author = '$author', email = '$email', content = '$content', image_url = '$image_url' 
        WHERE id = '$id'
    ";

    if ($conn->query($updateQuery)) {
        header("Location: post.php");
        exit();
    } else {
        $message = "Error updating blog: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog Post</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="blue-grey lighten-5">

<div class="container">
    <h4 class="center-align">Edit Blog Post</h4>

    <?php if ($message): ?>
        <div class="card-panel red lighten-2 white-text"><?= $message ?></div>
    <?php endif; ?>

    <?php if (!empty($blog)): ?>
    <form method="POST">
        <div class="input-field">
            <input type="text" name="title" id="title" value="<?= htmlspecialchars($blog['title']) ?>" required>
            <label for="title" class="active">Title</label>
        </div>

        <div class="input-field">
            <input type="text" name="author" id="author" value="<?= htmlspecialchars($blog['author']) ?>" required>
            <label for="author" class="active">Author</label>
        </div>

        <div class="input-field">
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($blog['email']) ?>" required>
            <label for="email" class="active">Email</label>
        </div>

        <div class="input-field">
            <textarea name="content" id="content" class="materialize-textarea" required><?= htmlspecialchars($blog['content']) ?></textarea>
            <label for="content" class="active">Content</label>
        </div>

        <div class="input-field">
            <input type="text" name="image_url" id="image_url" value="<?= htmlspecialchars($blog['image_url']) ?>">
            <label for="image_url" class="active">Image URL</label>
        </div>

        <div class="input-field center-align">
            <button type="submit" class="btn blue">Update Post</button>
            <a href="post.php" class="btn red">Cancel</a>
        </div>
    </form>
    <?php endif; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
