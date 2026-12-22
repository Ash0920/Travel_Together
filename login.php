<?php
require_once "session.php";
require_once "configuration.php";

$error = "";

if(isset($_POST["submit"])){
    $username = $_POST['user'];
    $password = $_POST['pass'];

    $stmt = $conn->prepare("select username, password from users where username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if($row && password_verify($password, $row["password"])){
        // New session id on login, so an id planted beforehand is useless
        session_regenerate_id(true);
        $_SESSION["username"] = $row["username"];
        header("Location: welcome.php");
        exit;
    }
    $error = "Invalid username or password";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <style>.error { color: #b00020; text-align: center; margin-top: 15px; }</style>
    <title>Login Page</title>
</head>
<body>

    <div class="signup-box">
   

        <form action="login.php" method="post">
        
            <h2>Login</h2>
            <?php if($error !== ""): ?>
            <p class="error" role="alert"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <div class="input-box">
                <span class="icon"><ion-icon name="person-outline"></ion-icon></span>
                <input type="text" id="user" name="user" required>
                <label>Username</label>
            </div>
            
            <div class="input-box">
                <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
                <input type="password" id="pass" name="pass" required>
                <label>Password</label>
            </div>
            <button type="submit" name="submit">Login</button>
            <div class="register-link">
                <p>Don't have an account?<a href="abc.php">Register</a></p>
            </div>


        </form>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
   </form>
</body>
</html>