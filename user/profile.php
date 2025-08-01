<?php
session_start();
include_once '../config.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../form/login.php");
    exit();
}

// Check if email is provided in GET
if (!isset($_GET['email'])) {
    echo "Invalid user.";
    exit();
}

$user_email = $_GET['email'];

// Fetch user data
$query = "SELECT * FROM users WHERE email = '$user_email'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) != 1) {
    echo "User not found.";
    exit();
}

$user = mysqli_fetch_assoc($result);

// Handle form submission
if (isset($_POST['update'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $update_query = "UPDATE users SET 
                        full_name = '$full_name', 
                        email = '$email', 
                        username = '$username', 
                        password = '$password' 
                     WHERE email = '$user_email'";

    if (mysqli_query($conn, $update_query)) {
        $_SESSION['email'] = $email; // update session email if changed
        header("Location: dashboard.php?updated=true");
        exit();
    } else {
        $error = "Error updating user: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profile Screen</title>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" />
  <style>
    body {
      background: #f4f6f7;
    }
    .profile-card {
      border-radius: 16px;
      padding: 2.5rem;
      background: white;
    }
    .profile-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .profile-header h4 {
      margin: 0;
    }
  </style>
</head>
<body>

  <div class="container" style="margin-top: 3rem;">
    <div class="row">
      <div class="col s12 m8 offset-m2">
        <div class="card-panel profile-card z-depth-4">

          <div class="profile-header">
            <h4 class="blue-text text-darken-3">Profile</h4>
            <a href="#!" class="btn-flat waves-effect"><i class="material-icons left">edit</i>Edit</a>
          </div>

          <div class="row valign-wrapper" style="margin-top: 2rem;">
            <div class="col s12 m4 center-align">
              <img src="https://source.unsplash.com/160x160/?portrait" alt="Profile Picture" class="circle responsive-img z-depth-3" style="border: 5px solid #1565c0;" />
              <br />
              <a class="btn small blue darken-3 waves-effect white-text" style="margin-top: 1rem; border-radius: 20px;">Change Photo</a>
            </div>
            <div class="col s12 m8">
              <form method= 'POST'>
                <div class="input-field">
                  <i class="material-icons prefix">account_circle</i>
                  <input id="full_name" type="text"  name="full_name" class="validate" value="<?= htmlspecialchars($user['full_name']) ?>" required/>
                  <label for="full_name" class="active">Name</label>
                </div>
                <div class="input-field">
                  <i class="material-icons prefix">account_circle</i>
                  <input id="username" type="text"  name="username" class="validate" value="<?= htmlspecialchars($user['username']) ?>" required />
                  <label for="username" class="active">Username</label>
                </div>
                <div class="input-field">
                  <i class="material-icons prefix">email</i>
                  <input id="email" type="email"  name="email" class="validate" value="<?= htmlspecialchars($user['email']) ?>" required/>
                  <label for="email" class="active">Email</label>
                </div>
                <div class="input-field">
                  <i class="material-icons prefix">password</i>
                  <input id="password" type="password"  name="password" class="validate" value="<?= htmlspecialchars($user['password']) ?>" required />
                  <label for="password" class="active">Password</label>
                </div>
                <button class="btn-large blue darken-3 waves-effect waves-light" type="submit" name="update" style="border-radius: 30px; padding: 0 3rem;">Save Changes</button>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
