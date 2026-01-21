<?php 
include 'db_config.php';
session_start();

$saved_email = isset($_COOKIE['user_email']) ? $_COOKIE['user_email'] : "";

if(isset($_POST['login_btn'])){
    $email = $_POST['u_email'];
    $pass = $_POST['u_pass'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if($user){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if(isset($_POST['remember'])){
            setcookie('user_email', $email, time() + (86400 * 30), "/"); 
            setcookie('user_pass', $pass, time() + (86400 * 30), "/"); 
        }
        if($user['role'] == 'admin'){
            header("Location: admin.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    } else {
        echo "<script>alert('Invalid Email or Password!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css?v=1.6">
</head>
<body onload="clearFields()">
    <div class="box">
        <h2>Digital Notice Board</h2>
        <form method="POST">
            <input type="email" name="u_email" id="u_email" placeholder="Email Address" required>
            <input type="password" name="u_pass" id="u_pass" placeholder="Password" required>
            <div class="remember-box">
                <input type="checkbox" name="remember" id="remember" <?php if($saved_email != "") echo "checked"; ?>>
                <label for="remember">Remember Me</label>
            </div>
            <button type="submit" name="login_btn">Log In</button>
        </form>
        <div class="links"><a href="register.php">New here? Register</a></div>
    </div>
    <script>
    function clearFields() {
        setTimeout(function() {
            document.getElementById('u_email').value = "";
            document.getElementById('u_pass').value = "";
        }, 10);
    }
    </script>
</body>
</html>