<?php
session_start();
include_once '../config.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$query = "SELECT full_name, email, username, password FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard - Bloggy</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
  <style>
    body { font-family: 'Inter', sans-serif; background: #f5f5f5; }
    nav { margin-bottom: 2rem; }
    .welcome { margin: 2rem 0; }
    .card-panel { padding: 2rem; }
    /* Make sure the main content gets pushed right when sidenav is open on large screens */
    @media (min-width: 993px) {
      main {
        margin-left: 300px;
      }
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
    }}
  </style>
</head>
<body>


  <!-- SideNav -->
  <ul id="slide-out" class="sidenav sidenav-fixed">
    <li><a  class="active"><i class="material-icons">dashboard</i>Dashboard</a></li>
    <li><a href="blog.php"><i class="material-icons">create</i>New Blog</a></li>
    <li><a href="all_blogs.php"><i class="material-icons">list</i>All Blogs</a></li>
    <li><a href="logout.php"><i class="material-icons">exit_to_app</i>Logout</a></li>
    
  </ul>

  <!-- Main content -->
  <main>
    <div class="container">
      <h4 class="welcome">Welcome, <?= htmlspecialchars($user['full_name']) ?></h4>
      <div class="row">
        <div class="col s12 m6">
          <div class="card-panel white z-depth-2">
            <h5>Your Latest Posts</h5>
            <p>Create your latest post. click the button to create a blog.</p>
            <a class="btn blue darken-4" href="blog.php">Create Post</a>
          </div>
        </div>
        <div class="col s12 m6">
          <div class="card-panel white z-depth-2">
            <h5>Account Details</h5>
            <p>full name: <?= htmlspecialchars($user['full_name']) ?></p>
            <p>Username: <?= htmlspecialchars($user['username']) ?></p>
            <p>Email: <?= htmlspecialchars($user['email']) ?></p>
            <p>Password: <?= htmlspecialchars($user['password']) ?></p>
            <a href="profile.php?email=<?= urlencode($user['email']) ?>" class="btn grey darken-3"><i class="material-icons left">edit</i>Edit Profile</a>

          </div>
        </div>
      </div>
    </div>
  </main>

 

  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Initialize sidenav for mobile
      var elems = document.querySelectorAll('.sidenav');
      M.Sidenav.init(elems, {
        edge: 'left'
      });

      // Highlight active link based on current page (optional, simple version)
      var links = document.querySelectorAll('#slide-out a');
      links.forEach(function(link) {
        link.addEventListener('click', function() {
          links.forEach(l => l.classList.remove('active'));
          this.classList.add('active');
        });
      });
    });
  </script>
</body>
</html>