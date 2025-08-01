<?php
include '../config.php';

$full_name = "";
$username = "";
$email = "";
$password = "";
$message = "";

if (isset($_POST['submit'])) {
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validation
    if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
        $message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email!";
    } else {
        // Check if email already exists
        $check_query = "SELECT * FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "Email already exists!";
        } else {
            // Proceed with inserting the new user
            $sql = "INSERT INTO users (full_name, username, email, password) 
                    VALUES ('$full_name','$username', '$email', '$password')";
            if (mysqli_query($conn, $sql)) {
                header("Location: ../user/dashboard.php");
                exit();
            } else {
                $message = "Database error: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up - Bloggy</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../materialize-v1.0.0/materialize/css/materialize.min.css" />
  <style>
    body { font-family: 'Inter', sans-serif; background: #f5f5f5; }
    .signup-container { max-width: 500px; margin: 5rem auto; padding: 3rem; background: #fff; border-radius: 8px; }
    h4 { text-align: center; margin-bottom: 2rem; }
    .btn { border-radius: 30px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="signup-container z-depth-2">
      <h4>Create Your Bloggy Account</h4>
      <?php if (!empty($errors)): ?>
        <div class="card-panel red lighten-4 red-text">
          <?php foreach ($errors as $error) echo "<div>$error</div>"; ?>
        </div>
      <?php endif; ?>
      <?php if (!empty($success)): ?>
        <div class="card-panel green lighten-4 green-text"> <?= $success ?> </div>
      <?php endif; ?>
      <form method="post">
        <div class="input-field">
          <input id="full_name" name="full_name" type="text"  class="validate"value="<?= htmlspecialchars($full_name?? '') ?>">
          <label for="name">Full Name</label>
        </div>
        <div class="input-field">
          <input id="username" name="username" type="text"  class="validate"value="<?= htmlspecialchars($username ?? '') ?>">
          <label for="name">Username</label>
        </div>
        <div class="input-field">
          <input id="email" name="email" type="email" class="validate" value="<?= htmlspecialchars($email ?? '') ?>">
          <label for="email">Email</label>
        </div>
        <div class="input-field">
          <input id="password" name="password" type="password" class="validate" value="<?= htmlspecialchars($password ?? '') ?>">
          <label for="password">Password</label>
        </div>
        <div class="center-align">
          <button class="btn blue darken-4" type="submit" name="submit">Sign Up</button>
        </div>
        <div class="center-align" style="margin-top:1rem;">
          <p>Already have an account? <a href="login.php">Login</a></p>
          <p><a href="email.php">Forgot Password?</a><p>

        </div>
      </form>
    </div>
  </div>
  <script src="../materialize-v1.0.0/materialize/js/materialize.min.js"></script>
</body>
</html>
