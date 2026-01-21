<?php 
include 'db_config.php'; 

if(isset($_POST['reg_btn'])){
    $name = $_POST['name']; 
    $email = $_POST['email']; 
    $pass = $_POST['password'];
    $role = $_POST['role'];

    $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$pass', '$role')";
    
    if(mysqli_query($conn, $sql)){ 
        echo "<script>alert('Account Created Successfully!'); window.location='index.php';</script>"; 
    } else {
        echo "<script>alert('Error: Email already exists!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h2>Create a New Account</h2>
        
        <form method="POST" autocomplete="off">
            
            <input type="text" name="name" placeholder="Full Name" required autocomplete="off">
            
            <input type="email" name="email" placeholder="Email Address" required autocomplete="off">
            
            <input type="text" name="password" placeholder="Password" required 
                   onfocus="this.type='password'" 
                   autocomplete="new-password">
            
            <label style="display:block; text-align:left; margin-top:10px;"><b>Join As:</b></label>
            <select name="role" required style="width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px;">
                <option value="user">User (Student)</option>
                <option value="admin">Admin (Staff)</option>
            </select>

            <button type="submit" name="reg_btn" style="background:#27ae60; margin-top: 10px;">Create Account</button>
        </form>
        
        <div class="links" style="margin-top: 15px;">
            <a href="index.php" style="text-decoration: none;">Back to Login</a>
        </div>
    </div>
</body>
</html>