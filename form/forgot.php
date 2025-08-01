<?php
session_start();
include '../config.php';

// Redirect if no reset email in session
if (!isset($_SESSION['reset_email'])) {
    header("Location: email.php");
    exit();
}

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['confirm'];

    if ($newPassword !== $confirmPassword) {
        $message = "Passwords do not match.";
    } else {
        $email = $_SESSION['reset_email'];
        $update = "UPDATE users SET password = '$newPassword' WHERE email = '$email'";

        if (mysqli_query($conn, $update)) {
            unset($_SESSION['reset_email']);
            header("Location: login.php");
            exit();
        } else {
            $message = "Failed to update password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Password</title>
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
                    <span class="card-title center">Reset Your Password</span>

                    <?php if (!empty($message)): ?>
                        <div class="card-panel red lighten-4 red-text"><?= $message ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="input-field">
                            <input type="password" name="password" id="password" required>
                            <label for="password">New Password</label>
                        </div>

                        <div class="input-field">
                            <input type="password" name="confirm" id="confirm" required>
                            <label for="confirm">Confirm Password</label>
                        </div>

                        <div class="center">
                            <button type="submit" class="btn waves-effect waves-light">Update Password</button>
                        </div>
                    </form>
                </div>
                <div class="card-action center">
                    <a href="login.php">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Materialize JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
    // Re-initialize labels if needed (for Materialize)
    document.addEventListener('DOMContentLoaded', function () {
        M.updateTextFields();
    });
</script>
</body>
</html>
