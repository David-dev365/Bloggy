
<?php
session_start();

// If already logged in as admin, redirect to admin dashboard
if (isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

$message = '';

// Handle admin login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hardcoded admin credentials
    if ($email === 'admin@gmail.com' && $password === 'admin@123') {
        $_SESSION['admin'] = $email;
        header("Location: admin.php");
        exit();
    } else {
        $message = "Invalid admin credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Materialize CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
</head>
<body style="background: #f1f1f1;">

<div class="container" style="margin-top: 80px;">
    <div class="row">
        <div class="col s12 m6 offset-m3">
            <div class="card">
                <div class="card-content">
                    <span class="card-title center">Admin Login</span>

                    <?php if (!empty($message)): ?>
                        <div class="card-panel red lighten-4 red-text"><?= $message ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="input-field">
                            <input type="email" name="email" id="email" required>
                            <label for="email">Admin Email</label>
                        </div>

                        <div class="input-field">
                            <input type="password" name="password" id="password" required>
                            <label for="password">Password</label>
                        </div>

                        <div class="center">
                            <button type="submit" name="login" class="btn waves-effect waves-light">Login</button>
                        </div>
                    </form>
                </div>
                <div class="card-action center">
                    <a href="login.php">Back to User Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Materialize JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        M.updateTextFields();
    });
</script>
</body>
</html>
