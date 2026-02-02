<?php 
include('config.php'); 
session_start(); 

// Redirect to login if the user isn't authenticated
if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings - CR.COM</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; padding: 0; }
        .header { background: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .logo { font-size: 24px; font-weight: bold; color: #ff5a00; text-decoration: none; }
        
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        h1 { color: #333; margin-bottom: 30px; }
        
        .booking-card { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #eee; }
        .car-img { width: 120px; height: 80px; object-fit: cover; border-radius: 8px; background: #fafafa; }
        
        .car-info { flex-grow: 1; margin-left: 25px; }
        .car-name { font-size: 18px; font-weight: bold; color: #222; margin: 0; }
        .booking-date { font-size: 14px; color: #777; margin: 5px 0; }
        
        .actions { text-align: right; display: flex; flex-direction: column; gap: 10px; }
        .btn-receipt { color: #ff5a00; text-decoration: none; font-size: 14px; font-weight: bold; }
        .btn-cancel { background: #fff1f0; color: #cf1322; padding: 6px 12px; text-decoration: none; border-radius: 6px; font-size: 13px; border: 1px solid #ffa39e; transition: 0.3s; }
        .btn-cancel:hover { background: #cf1322; color: white; }
        
        .empty-state { text-align: center; padding: 50px; background: white; border-radius: 12px; }
    </style>
</head>
<body>

<div class="header">
    <a href="index.php" class="logo">CR.COM</a>
    <div class="nav-right">
        <span style="font-weight: bold;">Hi, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?></span>
        <a href="index.php" style="margin-left: 20px; text-decoration: none; color: #666;">Browse Cars</a>
    </div>
</div>

<div class="container">
    <h1>Your Rental History</h1>

    <?php
    $u_id = $_SESSION['user_id'];
    // Fetch bookings joined with car details
    $query = "SELECT b.id as booking_id, b.booking_date, b.car_id, c.brand, c.model, c.image 
              FROM bookings b 
              JOIN cars c ON b.car_id = c.id 
              WHERE b.user_id = '$u_id' 
              ORDER BY b.booking_date DESC";
    
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $imgPath = !empty($row['image']) ? "uploads/" . $row['image'] : "https://via.placeholder.com/120x80";
            ?>
            <div class="booking-card">
                <img src="<?php echo $imgPath; ?>" class="car-img" alt="Car">
                
                <div class="car-info">
                    <p class="car-name"><?php echo $row['brand'] . " " . $row['model']; ?></p>
                    <p class="booking-date">Booked on: <?php echo date('D, d M Y', strtotime($row['booking_date'])); ?></p>
                    <a href="receipt.php?id=<?php echo $row['booking_id']; ?>" class="btn-receipt">📄 Download Receipt</a>
                </div>

                <div class="actions">
                    <span style="font-size: 12px; color: #28a745; font-weight: bold;">● Active</span>
                    <a href="cancel_booking.php?id=<?php echo $row['booking_id']; ?>&car_id=<?php echo $row['car_id']; ?>" 
                       class="btn-cancel" 
                       onclick="return confirm('Are you sure you want to cancel this booking?')">
                       Cancel Ride
                    </a>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<div class='empty-state'>
                <h3>No bookings found.</h3>
                <p>Looks like you haven't rented a ride yet.</p>
                <a href='index.php' style='color: #ff5a00; font-weight: bold; text-decoration: none;'>Explore Cars →</a>
              </div>";
    }
    ?>
</div>

</body>
</html>