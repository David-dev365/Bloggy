<?php
session_start();
include_once '../config.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: .../form/login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch the blog post to edit
if (!isset($_GET['id'])) {
    echo "Blog ID not provided.";
    exit();
}

$blogId = $conn->real_escape_string($_GET['id']);
$query = "SELECT * FROM blogs WHERE id = '$blogId' AND email = '$email'";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    echo "Blog not found or access denied.";
    exit();
}

$blog = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $content = $conn->real_escape_string($_POST['content']);
    $image_url = $conn->real_escape_string($_POST['image_url']);

    $updateQuery = "UPDATE blogs SET 
        title = '$title', 
        author = '$author', 
        content = '$content', 
        image_url = '$image_url' 
        WHERE id = '$blogId' AND email = '$email'";

    if ($conn->query($updateQuery)) {
        header("Location: all_blogs.php");
        exit();
    } else {
        echo "Error updating blog: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
</head>
<body class="container">
    <h4>Edit Blog Post</h4>

    <form method="POST" action="">
        <div class="input-field">
            <input type="text" name="title" value="<?= htmlspecialchars($blog['title']) ?>" required>
            <label class="active">Title</label>
        </div>

        <div class="input-field">
            <input type="text" name="author" value="<?= htmlspecialchars($blog['author']) ?>" required>
            <label class="active">Author</label>
        </div>

        <div class="input-field">
            <textarea name="content" class="materialize-textarea" required><?= htmlspecialchars($blog['content']) ?></textarea>
            <label class="active">Content</label>
        </div>

        <div class="input-field">
            <input type="text" name="image_url" value="<?= htmlspecialchars($blog['image_url']) ?>">
            <label class="active">Image URL</label>
        </div>

        <button type="submit" class="btn green">Update Blog</button>
        <a href="all_blogs.php" class="btn grey">Cancel</a>
    </form>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
