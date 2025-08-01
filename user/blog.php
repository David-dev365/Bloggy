<?php
session_start();
include '../config.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
if (isset($_POST['submit'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $content = $conn->real_escape_string($_POST['content']);
    $date_created = $conn->real_escape_string($_POST['date_created']);
    $image_url = $conn->real_escape_string($_POST['image_url']);

    $sql = "INSERT INTO blogs (title, author, content, date_created, image_url, email) 
            VALUES ('$title', '$author', '$content', '$date_created', '$image_url', '$email')";

    if ($conn->query($sql) === TRUE) {
        $message = 'Blog post created successfully!';
    } else {
        $message = 'Error: ' . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Blog Post</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Materialize CSS & Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  <style>
    .sidenav {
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
    .input-field input, .input-field textarea {
        background-color: #f0f0f0;
        padding-left: 10px;
    }
  </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="blue-grey darken-3">
    <div class="nav-wrapper">
        <a href="#!" class="brand-logo center">Create Blog</a>
        <a href="#" data-target="slide-out" class="sidenav-trigger show-on-large"><i class="material-icons">menu</i></a>
    </div>
</nav>

<!-- Sidebar / Sidenav -->
<ul id="slide-out" class="sidenav sidenav-fixed">
    <li><a href="dashboard.php" class="active"><i class="material-icons">dashboard</i>Dashboard</a></li>
    <li><a href="blog.php"><i class="material-icons">create</i>New Blog</a></li>
    <li><a a href="all_blogs.php"><i class="material-icons">list</i>All Blogs</a></li>
    <li><a href="logout.php"><i class="material-icons">exit_to_app</i>Logout</a></li>
    
  </ul><style>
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
        margin-left: 240px; /* Adjust margin to match sidenav width */
        padding: 20px;
    }

    @media screen and (max-width: 992px) {
        .sidenav {
            width: 0; /* Hide sidenav on smaller screens */
        }

        main {
            margin-left: 0; /* Remove margin for smaller screens */
        }
    }

    .input-field input, .input-field textarea {
        background-color: #f0f0f0;
        padding-left: 10px;
    }
</style>

<!-- Main Content -->
<main>
    <h5 class="center-align">Create New Blog Post</h5>

    <?php if ($message): ?>
        <div class="card-panel green lighten-4 green-text text-darken-4"><?= $message ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-content">
            <form method="POST" action="">
                <div class="row">
                    <div class="input-field col s12">
                        <input id="title" name="title" type="text" required>
                        <label for="title">Blog Title</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12">
                        <input id="author" name="author" type="text" required>
                        <label for="author">Author Name</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12">
                        <textarea id="content" name="content" class="materialize-textarea" required></textarea>
                        <label for="content">Blog Content</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s6">
                        <input id="date_created" name="date_created" type="date" required>
                        <label for="date_created">Date Created</label>
                    </div>
                    <div class="input-field col s6">
                        <input id="image_url" name="image_url" type="url">
                        <label for="image_url">Blog Image URL</label>
                    </div>
                </div>

                <button class="btn waves-effect waves-light" type="submit" name="submit">
                    Submit
                    <i class="material-icons right">send</i>
                </button>
            </form>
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
