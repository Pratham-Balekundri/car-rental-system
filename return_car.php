<?php
include('config.php');
$car_id = $_GET['id'];

// Update status back to Available
$sql = "UPDATE cars SET status = 'Available' WHERE id = $car_id";

if (mysqli_query($conn, $sql)) {
    header("Location: admin_dashboard.php"); // Send us back to the dashboard
}
?>