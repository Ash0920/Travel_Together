<?php
require_once __DIR__ . '/session.php';

if (!empty($_SESSION['alogin'])) {
    header('Location: admin.php');
    exit;
}

$error = '';
if (isset($_POST['login'])) {
    require_once __DIR__ . '/configuration.php';

    $username = is_string($_POST['username'] ?? null) ? $_POST['username'] : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    $stmt = $conn->prepare('SELECT UserName, Password FROM admin WHERE UserName = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin['Password'])) {
        // A new session id stops a session id planted before sign-in from being reused.
        session_regenerate_id(true);
        $_SESSION['alogin'] = $admin['UserName'];
        header('Location: admin.php');
        exit;
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelTogether | Admin Sign In</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="signup-box">
        <form action="index.php" method="post">
            <h2>Admin Sign In</h2>
            <?php if ($error): ?>
                <p class="sign-in-error" role="alert"><?= e($error) ?></p>
            <?php endif; ?>
            <div class="input-box">
                <input type="text" id="username" name="username" autocomplete="username" required>
                <label for="username">Username</label>
            </div>
            <div class="input-box">
                <input type="password" id="password" name="password" autocomplete="current-password" required>
                <label for="password">Password</label>
            </div>
            <button type="submit" name="login">Sign In</button>
            <div class="register-link">
                <p><a href="../index.php">Back to home</a></p>
            </div>
        </form>
    </div>
</body>
</html>
