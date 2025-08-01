<?php
include 'config.php';

// Handle Delete Request
if (isset($_GET['delete'])) {
    $deleteId = $conn->real_escape_string($_GET['delete']);
    $conn->query("DELETE FROM blogs WHERE id = '$deleteId'");
    header("Location: post.php");
    exit();
}

// Fetch all blog posts
$blogQuery = "SELECT id, title, author, content, email, date_created, image_url FROM blogs";
$blogResult = $conn->query($blogQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Blog Posts</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Materialize CSS & Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        .sidenav {
            width: 220px;
        }
        main {
            margin-left: 240px;
            padding: 20px;
        }
        @media screen and (max-width: 992px) {
            main {
                margin-left: 0;
            }
        }
        .blog-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="blue-grey darken-3">
    <div class="nav-wrapper">
        <a href="#!" class="brand-logo center">Blog Posts</a>
        <a href="#" data-target="slide-out" class="sidenav-trigger show-on-large"><i class="material-icons">menu</i></a>
    </div>
</nav>

<!-- Sidebar / Sidenav -->
<ul id="slide-out" class="sidenav sidenav-fixed blue-grey lighten-5">
    <li>
        <div class="user-view">
            <div class="background blue-grey darken-2"></div>
            <a href="#user"><img class="circle" src="https://via.placeholder.com/100" alt="Admin Avatar"></a>
        </div>
    </li>
    <li><a href="admin.php"><i class="material-icons">dashboard</i>Dashboard</a></li>
    <li><a href="user.php"><i class="material-icons">people</i>Users</a></li>
    <li><a href="post.php"><i class="material-icons">article</i>Posts</a></li>
    <li><a href="adminblog.php"><i class="material-icons">create</i>Create Blog</a></li>
    <li><a href="adminlogin.php"><i class="material-icons">exit_to_app</i>Logout</a></li>
</ul>

<!-- Main Content -->
<main>
    <div class="card">
        <div class="card-content">
            <span class="card-title">All Blog Posts</span>
            <table class="striped responsive-table highlight">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Email</th>
                        <th>Content</th>
                        <th>Date</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $blogResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['author']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars(substr($row['content'], 0, 50)) ?>...</td>
                            <td><?= htmlspecialchars($row['date_created']) ?></td>
                            <td>
                                <?php if ($row['image_url']): ?>
                                    <img src="<?= htmlspecialchars($row['image_url']) ?>" class="blog-img" alt="Blog Image">
                                <?php else: ?>
                                    No Image
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="adminedit.php?id=<?= $row['id'] ?>" class="btn-small blue"><i class="material-icons">edit</i></a>
                                <a href="post.php?delete=<?= $row['id'] ?>" class="btn-small red" onclick="return confirm('Are you sure you want to delete this post?');"><i class="material-icons">delete</i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Materialize JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var elems = document.querySelectorAll('.sidenav');
        M.Sidenav.init(elems);
    });
</script>
</body>
</html>
