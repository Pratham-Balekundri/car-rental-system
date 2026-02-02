<?php include('config.php'); session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us - CR.COM</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; margin: 0; }
        .contact-container { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .send-btn { background: #ff5a00; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="contact-container">
        <h2>Get in Touch</h2>
        <p>Have questions about a rental? Send us a message!</p>
        <form method="POST">
            <input type="text" name="name" placeholder="Your Name" value="<?php echo $_SESSION['user_name'] ?? ''; ?>" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" rows="5" placeholder="How can we help you?" required></textarea>
            <button type="submit" name="send" class="send-btn">Send Message</button>
        </form>

        <?php
        if(isset($_POST['send'])){
            $name = mysqli_real_escape_string($conn, $_POST['name']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $msg = mysqli_real_escape_string($conn, $_POST['message']);

            $sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$msg')";
            if(mysqli_query($conn, $sql)) {
                echo "<p style='color:green; text-align:center;'>Message sent! We will get back to you soon.</p>";
            }
        }
        ?>
        <p style="text-align:center; margin-top:20px;"><a href="index.php" style="color:#ff5a00; text-decoration:none;">← Back to Home</a></p>
    </div>
</body>
</html>