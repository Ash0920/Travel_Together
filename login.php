
<?php
require_once "configuration.php";
    if(isset($_POST["submit"])){
        $username = mysqli_real_escape_string($conn,$_POST['user']);
        $password = mysqli_real_escape_string($conn,$_POST['pass']);

        $sql = "select * from users where username = '$username'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        if($row){
            if(password_verify($password, $row["password"])){
                header("Location:welcome.php");
            }
        }else{
            echo '<script>
            alert("Invalid username or password");
            window.location.href = "login.php";
            </script>';
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login Page</title>
</head>
<body>

    <div class="signup-box">
   

        <form action="login.php" method="post">
        
            <h2>Login</h2>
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