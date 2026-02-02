<?php include('config.php'); session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CR.COM | Premium Car Rental</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">CR.COM</a>
    <div class="nav-links">
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="my_bookings.php" style="margin-right:20px; text-decoration:none; color:var(--dark);"><i class="fa-solid fa-car"></i> My Bookings</a>
            <a href="logout.php" class="btn-primary" style="padding: 8px 15px;">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn-primary">Login / Join</a>
        <?php endif; ?>
    </div>
</nav>

<section class="hero">
    <h1>Find Your Perfect Ride</h1>
    <p>Luxury and comfort at your fingertips. Rent a car in seconds.</p>
    
    <form action="index.php" method="GET" style="max-width: 800px; margin: 40px auto; background: white; padding: 10px; border-radius: 20px; display: flex; gap: 10px; box-shadow: var(--shadow);">
        <input type="text" name="search" placeholder="Search brands..." style="flex: 2; border: none; padding: 15px; border-radius: 15px; outline: none;">
        <select name="category" style="flex: 1; border: none; border-left: 1px solid #eee; padding: 15px; outline: none;">
            <option value="">All Types</option>
            <option value="SUV">SUV</option>
            <option value="Sedan">Sedan</option>
        </select>
        <button type="submit" style="background: var(--primary); color: white; border: none; padding: 15px 30px; border-radius: 15px; font-weight: bold; cursor: pointer;">Search</button>
    </form>
</section>

<div class="car-grid">
    <?php
    $query = "SELECT * FROM cars WHERE status = 'Available'";
    // ... (Keep your search PHP logic here) ...
    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result)):
        $img = !empty($row['image']) ? "uploads/".$row['image'] : "https://via.placeholder.com/400x250";
    ?>
    <div class="car-card">
        <div class="car-img-wrapper">
            <img src="<?php echo $img; ?>" class="car-img">
            <div class="price-tag">₹<?php echo $row['price_per_day']; ?>/d</div>
        </div>
        <div class="card-body">
            <span style="color:var(--text-muted); font-size: 0.8rem; font-weight: 600; text-transform: uppercase;"><?php echo $row['brand']; ?></span>
            <h3 style="margin: 5px 0 15px 0;"><?php echo $row['model']; ?></h3>
            
            <div style="display: flex; gap: 15px; margin-bottom: 20px; color: var(--text-muted); font-size: 0.9rem;">
                <span><i class="fa-solid fa-gas-pump"></i> Petrol</span>
                <span><i class="fa-solid fa-gear"></i> Auto</span>
                <span><i class="fa-solid fa-users"></i> 5 Seats</span>
            </div>
            
            <a href="book.php?id=<?php echo $row['id']; ?>" class="btn-primary">Book This Ride</a>
        </div>
    </div>
    <?php endwhile; ?>
</div>

</body>
</html>