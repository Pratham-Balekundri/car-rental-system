<?php
include('config.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Get the image filename so we can delete it from the folder
    $result = mysqli_query($conn, "SELECT image FROM cars WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
    $image_name = $row['image'];

    // 2. Delete the record from the database
    $sql = "DELETE FROM cars WHERE id = $id";

    if(mysqli_query($conn, $sql)) {
        // 3. Delete the actual file from the uploads folder
        if(!empty($image_name) && file_exists("uploads/" . $image_name)) {
            unlink("uploads/" . $image_name);
        }
        header("Location: admin_dashboard.php?msg=deleted");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>