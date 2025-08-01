<?php
session_start();
include_once '../config.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Handle delete request
if (isset($_GET['delete'])) {
    $deleteId = $conn->real_escape_string($_GET['delete']);
    $conn->query("DELETE FROM blogs WHERE id = '$deleteId' AND email = '$email'");
    header("Location: all_blogs.php");
    exit();
}

// Fetch blogs for the logged-in user
$sql = "SELECT id, title, author, content, date_created, image_url FROM blogs WHERE email = '$email'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Blogs Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Materialize CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
       .sidenav {
        width: 240px; /* Set a fixed width for the sidenav */
        transform: translateX(0) !important;
        position: fixed;
        left: 0;
        top: 0;
        height: 100%;
        z-index: 999;
      }
    
    .sidenav .active {
      background: #e3eafc;
    }
    .sidenav .material-icons {
      vertical-align: middle;
      margin-right: 16px;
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
        .action-buttons a {
            margin: 0 5px;
        }
    </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="blue-grey darken-3">
    <div class="nav-wrapper">
        <a href="#!" class="brand-logo center">Blog Dashboard</a>
        <a href="#" data-target="slide-out" class="sidenav-trigger show-on-large"><i class="material-icons">menu</i></a>
    </div>
</nav>

<!-- Sidebar / Sidenav -->
<ul id="slide-out" class="sidenav sidenav-fixed">
    <li><a href="dashboard.php" class="active"><i class="material-icons">dashboard</i>Dashboard</a></li>
    <li><a href="blog.php"><i class="material-icons">create</i>New Blog</a></li>
    <li><a href="all_blogs.php"><i class="material-icons">list</i>All Blogs</a></li>
    <li><a href="logout.php"><i class="material-icons">exit_to_app</i>Logout</a></li>
    
  </ul>

<!-- Main Content -->
<main>
    <div class="containe">
        <h5 class="center-align">All Your Blog Posts</h5>

        <div class="card">
            <div class="card-content">
                <table class="highlight responsive-table centered">
                    <thead class="blue-grey lighten-1 white-text">
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Content</th>
                            <th>Date</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                    <td><?= htmlspecialchars($row['author']) ?></td>
                                    <td><?= htmlspecialchars(substr($row['content'], 0, 100)) ?>...</td>
                                    <td><?= htmlspecialchars($row['date_created']) ?></td>
                                    <td>
                                        <img src="<?= htmlspecialchars($row['image_url']) ?>" width="100" height="60" style="object-fit: cover;">
                                    </td>
                                    <td class="action-buttons">
                                        <a href="edit_blog.php?id=<?= $row['id'] ?>" class="btn-small orange">
                                            <i class="material-icons">edit</i>
                                        </a>
                                        <a href="all_blogs.php?delete=<?= $row['id'] ?>" class="btn-small red" onclick="return confirm('Are you sure you want to delete this blog?');">
                                            <i class="material-icons">delete</i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6">No blog posts found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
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
