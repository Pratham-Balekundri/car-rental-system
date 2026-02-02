<?php 
include('config.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Car - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; padding: 40px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; max-width: 500px; margin: auto; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #ff5a00; color: white; border: none; padding: 15px; width: 100%; cursor: pointer; border-radius: 5px; font-weight: bold; font-size: 16px; }
        button:hover { background: #e04e00; }
        .msg { text-align: center; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add Car to Fleet</h2>
    
    <?php
    if(isset($_POST['submit'])){
        $brand = mysqli_real_escape_string($conn, $_POST['brand']);
        $model = mysqli_real_escape_string($conn, $_POST['model']);
        $category = $_POST['category'];
        $price = $_POST['price'];

        // Image Upload Logic
        if(isset($_FILES['car_image']) && $_FILES['car_image']['error'] == 0){
            $img_name = $_FILES['car_image']['name'];
            $tmp_name = $_FILES['car_image']['tmp_name'];
            $upload_path = "uploads/" . $img_name;

            if(move_uploaded_file($tmp_name, $upload_path)){
                $sql = "INSERT INTO cars (brand, model, category, price_per_day, image, status) 
                        VALUES ('$brand', '$model', '$category', '$price', '$img_name', 'Available')";

                if (mysqli_query($conn, $sql)) {
                    echo "<div class='msg' style='color: green;'>✔ Car added successfully!</div>";
                } else {
                    echo "<div class='msg' style='color: red;'>Error: " . mysqli_error($conn) . "</div>";
                }
            } else {
                echo "<div class='msg' style='color: red;'>Failed to upload image. Check 'uploads' folder permissions.</div>";
            }
        } else {
            echo "<div class='msg' style='color: red;'>Please select a valid image.</div>";
        }
    }
    ?>

    <form action="add_car.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="brand" placeholder="Brand (e.g. Tata, Mercedes)" required>
        <input type="text" name="model" placeholder="Model (e.g. Sierra, AMG One)" required>
        <select name="category">
            <option value="Hatchback">Hatchback</option>
            <option value="Sedan">Sedan</option>
            <option value="SUV">SUV</option>
            <option value="Luxury">Luxury</option>
        </select>
        <input type="number" name="price" placeholder="Price Per Day (₹)" required>
        <label style="font-size: 14px; color: #666;">Car Photo:</label>
        <input type="file" name="car_image" accept="image/*" required>
        <button type="submit" name="submit">Add Car to Inventory</button>
    </form>
    <p style="text-align: center;"><a href="admin_dashboard.php">Go to Dashboard</a></p>
</div>

</body>
</html>