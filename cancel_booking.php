<?php
include('config.php');
session_start();

// Security: Only logged-in users can cancel
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_GET['id']) && isset($_GET['car_id'])) {
    $booking_id = mysqli_real_escape_string($conn, $_GET['id']);
    $car_id = mysqli_real_escape_string($conn, $_GET['car_id']);
    $user_id = $_SESSION['user_id'];

    // 1. Delete the booking (but only if it belongs to the logged-in user)
    $sql = "DELETE FROM bookings WHERE id = '$booking_id' AND user_id = '$user_id'";

    if(mysqli_query($conn, $sql)) {
        // 2. Set the car back to 'Available'
        $update_sql = "UPDATE cars SET status = 'Available' WHERE id = '$car_id'";
        mysqli_query($conn, $update_sql);

        header("Location: my_bookings.php?msg=cancelled");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>