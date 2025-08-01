<?php
session_start();
include '../config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $_SESSION['reset_email'] = $email;
        header("Location: forgot.php");
        exit();
    } else {
        $message = "Email not registered.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
</head>
<body class="container" style="margin-top: 80px;">
    <h4 class="center">Enter Your Registered Email</h4>

    <?php if (!empty($message)): ?>
        <div class="card-panel red lighten-4 red-text"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="input-field">
            <input type="email" name="email" required>
            <label for="email">Email</label>
        </div>

        <button type="submit" class="btn waves-effect waves-light">Continue</button>
    </form>
</body>
</html>
