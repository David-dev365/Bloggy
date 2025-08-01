<?php
include 'config.php';

// Handle Delete Request
if (isset($_GET['delete'])) {
    $deleteId = $conn->real_escape_string($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id = '$deleteId'");
    header("Location: admin.php");
    exit();
}

// Fetch users
$userQuery = "SELECT id, full_name, email, username FROM users";
$userResult = $conn->query($userQuery);
$totalUsers = $userResult->num_rows;

// Fetch total blog posts
$blogQuery = "SELECT COUNT(*) AS total FROM blogs";
$blogResult = $conn->query($blogQuery);
$blogRow = $blogResult->fetch_assoc();
$totalBlogs = $blogRow['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Materialize CSS & Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        .sidenav { width: 220px; }
        main { margin-left: 240px; padding: 20px; }
        @media screen and (max-width: 992px) {
            main { margin-left: 0; }
        }
        .input-field input, .input-field textarea {
            background-color: #f0f0f0;
            padding-left: 10px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="blue-grey darken-3">
    <div class="nav-wrapper">
        <a href="#!" class="brand-logo center">Admin Dashboard</a>
        <a href="#" data-target="slide-out" class="sidenav-trigger show-on-large"><i class="material-icons">menu</i></a>
    </div>
</nav>

<!-- Sidebar -->
<ul id="slide-out" class="sidenav sidenav-fixed blue-grey lighten-5">
    <li>
        <div class="user-view">
            <div class="background blue-grey darken-2"></div>
            <a href="#user"><img class="circle" src="https://via.placeholder.com/100" alt="Admin Avatar"></a>
        </div>
    </li>
    <li><a href="admin.php"><i class="material-icons">dashboard</i>Dashboard</a></li>
    <li><a href="user.php"><i class="material-icons">group</i>Users</a></li>
    <li><a href="post.php"><i class="material-icons">article</i>Posts</a></li>
    <li><a href="adminblog.php"><i class="material-icons">article</i>Create Blog</a></li>
    <li><a href="adminlogin.php"><i class="material-icons">exit_to_app</i>Logout</a></li>
</ul>

<main>
    <h4 class="center-align">Admin Dashboard</h4>

    <div class="row">
        <div class="col s12 m6">
            <div class="card-panel teal lighten-4 teal-text text-darken-4 center-align">
                <strong>Total Registered Users: <?= $totalUsers ?></strong>
            </div>
        </div>
        <div class="col s12 m6">
            <div class="card-panel blue lighten-4 blue-text text-darken-4 center-align">
                <strong>Total Blog Posts: <?= $totalBlogs ?></strong>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var elems = document.querySelectorAll('.sidenav');
        M.Sidenav.init(elems);
    });
</script>
</body>
</html>
