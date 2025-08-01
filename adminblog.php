<?php
include 'config.php';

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

     // Set email to admin's default
     $email = 'admin@gmail.com';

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
<ul id="slide-out" class="sidenav sidenav-fixed blue-grey lighten-5">
    <li>
        <div class="user-view">
            <div class="background blue-grey darken-1"></div>
            <!-- <a href="#user"><img class="circle" src="https://via.placeholder.com/100"></a> -->
            <a href="#user"><img class="circle" src="https://via.placeholder.com/100" alt="Admin Avatar"></a>
            <!-- <a href="#email"><span class="black-text"><?= htmlspecialchars($email) ?></span></a> -->
        </div>
    </li>
    <li><a href="admin.php"><i class="material-icons">dashboard</i>Dashboard</a></li>
    <li><a href="user.php"><i class="material-icons">group</i>Users</a></li>
    <li><a href="post.php"><i class="material-icons">article</i>Posts</a></li>
    <li><a href="adminblog.php"><i class="material-icons">article</i>Create Blog</a></li>
    <li><a href="adminlogin.php"><i class="material-icons">exit_to_app</i>Logout</a></li>
</ul>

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
