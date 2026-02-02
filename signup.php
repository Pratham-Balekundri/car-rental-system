<?php include('config.php'); ?>
<!DOCTYPE html>
<html>
<head><title>Sign Up - Car Rental</title></head>
<body style="font-family: sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding-top: 50px;">
    <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px;">
        <h2 style="text-align: center;">Join Revv Clone</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" style="width:100%; margin-bottom:10px; padding:10px;" required>
            <input type="email" name="email" placeholder="Email" style="width:100%; margin-bottom:10px; padding:10px;" required>
            <input type="password" name="password" placeholder="Password" style="width:100%; margin-bottom:10px; padding:10px;" required>
            <button type="submit" name="signup" style="width:100%; padding:10px; background:#ff5a00; color:white; border:none; cursor:pointer;">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>

        <?php
        if(isset($_POST['signup'])){
            $name = $_POST['name'];
            $email = $_POST['email'];
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (full_name, email, password) VALUES ('$name', '$email', '$pass')";
            if(mysqli_query($conn, $sql)) {
                echo "<p style='color:green;'>Success! You can now login.</p>";
            }
        }
        ?>
    </div>
</body>
</html>