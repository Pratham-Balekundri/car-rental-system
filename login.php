<?php 
include('config.php'); 
session_start(); // Ensures the user stays logged in across pages
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Car Rental</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 16px; }
        button { width: 100%; padding: 12px; background: #1a1a1a; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 16px; transition: 0.3s; }
        button:hover { background: #ff5a00; }
        .error { color: #dc3545; text-align: center; margin-top: 15px; font-size: 14px; }
        .signup-link { text-align: center; margin-top: 20px; font-size: 14px; color: #666; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login</h2>
    
    <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php
    if(isset($_POST['login'])){
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = $_POST['password'];

        $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
        
        if($user = mysqli_fetch_assoc($result)){
            // verify the plain-text password against the hashed one in DB
            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                header("Location: index.php");
                exit();
            } else {
                echo "<div class='error'>Incorrect password!</div>";
            }
        } else {
            echo "<div class='error'>No account found with that email!</div>";
        }
    }
    ?>
    
    <div class="signup-link">
        Don't have an account? <a href="signup.php" style="color: #ff5a00; text-decoration: none;">Sign Up</a>
    </div>
</div>

</body>
</html>