<?php
require_once "configuration.php";

if(isset($_POST['submit'])){
    $username = $_POST['user'];
    $email= $_POST['email'];
    $password = $_POST['pass'];
    $cpassword = $_POST['cpass'];
    

    $stmt = $conn->prepare("select 1 from users where username = ? or email = ? limit 1");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $user_exists = $stmt->get_result()->num_rows > 0;

    if(!$user_exists)
    {
        if($password===$cpassword){
            $hash =password_hash($password,PASSWORD_DEFAULT);
            $stmt = $conn->prepare("insert into users(username, email, password) values (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hash);
            try {
                $stmt->execute();
                header("Location: login.php");
                exit;
            } catch (mysqli_sql_exception $e) {
                // 1062: another sign-up took the username or email after the check above
                if($e->getCode() !== 1062){
                    throw $e;
                }
                echo '<script>
                alert("User already exists");
                window.location.href = "abc.php";
                </script>';
            }
        }
        else{
            echo '<script>
            alert("Password do not match");
            window.location.href = "abc.php";
            </script>';
        }
    }
    else
    {
        echo '<script>
        alert("User already exists");
        window.location.href = "abc.php";
        </script>';
    }
}
// Include config file

//Define variables and initialize with empty values
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Registration Page</title>
</head>
<body>



    <div class="signup-box">
   

        <form action="abc.php" method="post">
        
            <h2>Registration</h2>
            <div class="input-box">
                <span class="icon"><ion-icon name="person-outline"></ion-icon></span>
                <input type="text" id="user" name="user" required>
                <label>Username</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="mail-outline"></ion-icon></span>
                <input type="email" id="email" name="email" required>
                <label>Email</label>
            </div>
        
            <div class="input-box">
                <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
                <input type="password" id="pass" name="pass" required>
                <label>Password</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
                <input type="password" id="cpass" name="cpass" required>
                <label>Confirm Password</label>
            </div>
            
            <button type="submit" name="submit">SignUp</button>
            <div class="register-link">
                <p>Already have an account?<a href="login.php">Login</a></p>
            </div>


        </form>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
   </form>
</body>
</html>