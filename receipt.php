<?php 
include('config.php'); 
session_start(); 

if(!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$booking_id = mysqli_real_escape_string($conn, $_GET['id']);
$user_id = $_SESSION['user_id'];

// Fetch booking, car, and user details all at once
$query = "SELECT b.*, c.brand, c.model, c.price_per_day, u.full_name, u.email 
          FROM bookings b 
          JOIN cars c ON b.car_id = c.id 
          JOIN users u ON b.user_id = u.id 
          WHERE b.id = '$booking_id' AND b.user_id = '$user_id'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) { echo "Booking not found."; exit(); }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice - CR.COM</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; padding: 50px; background: #fff; }
        .invoice-box { max-width: 600px; margin: auto; border: 1px solid #eee; padding: 30px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.05); }
        .header { border-bottom: 2px solid #ff5a00; padding-bottom: 20px; margin-bottom: 20px; display: flex; justify-content: space-between; }
        .logo { font-size: 28px; font-weight: bold; color: #ff5a00; }
        .details-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .details-table td { padding: 10px; border-bottom: 1px solid #eee; }
        .total { font-size: 20px; font-weight: bold; text-align: right; margin-top: 20px; }
        .print-btn { background: #333; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px; margin-top: 20px; }
        
        @media print {
            .print-btn, .back-link { display: none; }
            body { padding: 0; }
            .invoice-box { border: none; box-shadow: none; }
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <div class="header">
        <div class="logo">CR.COM</div>
        <div>
            <strong>Invoice #<?php echo $data['id']; ?></strong><br>
            Date: <?php echo date('d M Y', strtotime($data['booking_date'])); ?>
        </div>
    </div>

    <h3>Customer Details</h3>
    <p>
        <strong>Name:</strong> <?php echo $data['full_name']; ?><br>
        <strong>Email:</strong> <?php echo $data['email']; ?><br>
        <strong>Phone:</strong> <?php echo $data['customer_phone']; ?>
    </p>

    <table class="details-table">
        <tr>
            <td><strong>Vehicle</strong></td>
            <td><?php echo $data['brand'] . " " . $data['model']; ?></td>
        </tr>
        <tr>
            <td><strong>Rental Period</strong></td>
            <td>1 Day (Initial)</td>
        </tr>
        <tr>
            <td><strong>Daily Rate</strong></td>
            <td>₹<?php echo $data['price_per_day']; ?></td>
        </tr>
    </table>

    <div class="total">
        Total Paid: ₹<?php echo $data['price_per_day']; ?>
    </div>

    <p style="font-size: 12px; color: #888; margin-top: 40px; text-align: center;">
        Thank you for choosing CR.COM! Please keep this receipt for your records.
    </p>

    <button class="print-btn" onclick="window.print()">Print Invoice</button>
    <a href="my_bookings.php" class="back-link" style="margin-left: 15px; color: #666; text-decoration: none;">Back</a>
</div>

</body>
</html>