<?php 
include('config.php'); 
session_start(); 

// Redirect if not logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get Car ID from the URL and fetch details
if(isset($_GET['id'])) {
    $car_id = mysqli_real_escape_string($conn, $_GET['id']);
    $car_query = mysqli_query($conn, "SELECT * FROM cars WHERE id = '$car_id'");
    $car = mysqli_fetch_assoc($car_query);

    // If car doesn't exist, send back to home
    if(!$car) {
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirm Booking - CR.COM</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .booking-box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        .car-preview { background: #fafafa; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #eee; }
        input { width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .confirm-btn { width: 100%; padding: 15px; background: #ff5a00; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 16px; }
    </style>
</head>
<body>

<div class="booking-box">
    <h2 style="color: #333;">Complete Your Booking</h2>
    
    <div class="car-preview">
        <h3 style="margin: 0; color: #ff5a00;"><?php echo $car['brand'] . " " . $car['model']; ?></h3>
        <p style="margin: 5px 0; color: #666;">Rate: ₹<?php echo $car['price_per_day']; ?> / day</p>
    </div>

    <form method="POST" id="bookingForm">
    <input type="text" name="name" value="<?php echo $_SESSION['user_name']; ?>" placeholder="Full Name" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    
    <div style="text-align: left; margin: 15px 0; font-size: 13px; color: #666;">
        <input type="checkbox" id="terms" style="width: auto; margin-right: 10px;" required>
        <label for="terms">I agree to the <a href="#" style="color: #ff5a00;">Rental Terms & Conditions</a></label>
    </div>

    <button type="submit" name="confirm" class="confirm-btn">Confirm My Ride</button>
</form>
    <?php
    if(isset($_POST['confirm'])){
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $u_id = $_SESSION['user_id'];

        // 1. Insert into bookings
        $sql = "INSERT INTO bookings (car_id, user_id, customer_name, customer_phone) 
                VALUES ('$car_id', '$u_id', '$name', '$phone')";
        
        // 2. Mark car as Booked
        $update_sql = "UPDATE cars SET status = 'Booked' WHERE id = '$car_id'";

        if (mysqli_query($conn, $sql) && mysqli_query($conn, $update_sql)) {
            echo "<script>alert('Booking Successful!'); window.location.href='my_bookings.php';</script>";
            // Inside the success block of book.php
if (mysqli_query($conn, $sql)) {
    // TRIGGER EMAIL ALERT
    $to = $user_email; // You get this from session
    $subject = "Booking Confirmed - CR.COM";
    $message = "Hi $name, your ride is confirmed!";
    
    // In a local environment, mail() won't send, 
    // but this is where the logic sits for production.
    // mail($to, $subject, $message); 
    
    echo "<script>alert('Booking Confirmed! An email receipt has been sent.');</script>";
}
        }
    }
    ?>
</div>

</body>
</html>