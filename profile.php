<?php 
include('config.php'); 
session_start(); 

if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit();
}

$u_id = $_SESSION['user_id'];
$msg = "";

// Handle Profile Update
if(isset($_POST['update'])){
    $new_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $new_email = mysqli_real_escape_string($conn, $_POST['email']);

    $update_query = "UPDATE users SET full_name = '$new_name', email = '$new_email' WHERE id = '$u_id'";
    
    if(mysqli_query($conn, $update_query)){
        $_SESSION['user_name'] = $new_name; // Update session name
        $msg = "Profile updated successfully!";
    } else {
        $msg = "Error updating profile.";
    }
}

// Fetch current data
$user_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = '$u_id'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile - CR.COM</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        .profile-card { max-width: 500px; margin: 50px auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        h2 { color: #333; margin-top: 0; }
        label { display: block; margin-top: 15px; color: #666; font-size: 14px; }
        input { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .save-btn { background: #ff5a00; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-weight: bold; margin-top: 25px; cursor: pointer; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="profile-card">
    <h2>Account Settings</h2>
    <?php if($msg) echo "<p style='color:green; font-weight:bold;'>$msg</p>"; ?>
    
    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo $user_data['full_name']; ?>" required>
        
        <label>Email Address</label>
        <input type="email" name="email" value="<?php echo $user_data['email']; ?>" required>
        
        <button type="submit" name="update" class="save-btn">Update Profile</button>
    </form>
    
    <a href="index.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>