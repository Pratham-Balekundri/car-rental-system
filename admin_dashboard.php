<?php
include('config.php');
session_start();

// Simple Admin Security (Optional: Add an 'is_admin' column to users table later)
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 1. DATA FOR TOP CARDS
$rev_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(c.price_per_day) as total FROM bookings b JOIN cars c ON b.car_id = c.id"));
$total_revenue = $rev_res['total'] ?? 0;

$car_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM cars"));
$total_cars = $car_res['total'];

$book_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings"));
$total_bookings = $book_res['total'];

// 2. DATA FOR CHARTS
$chart_query = mysqli_query($conn, "SELECT c.price_per_day, b.booking_date FROM bookings b JOIN cars c ON b.car_id = c.id ORDER BY b.booking_date ASC LIMIT 7");
$chart_prices = []; $chart_dates = [];
while($r = mysqli_fetch_assoc($chart_query)) {
    $chart_prices[] = $r['price_per_day'];
    $chart_dates[] = date('d M', strtotime($r['booking_date']));
}

$cat_query = mysqli_query($conn, "SELECT category, COUNT(*) as count FROM cars GROUP BY category");
$cat_labels = []; $cat_counts = [];
while($r = mysqli_fetch_assoc($cat_query)) {
    $cat_labels[] = $r['category'];
    $cat_counts[] = $r['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Panel | CR.COM</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #ff5a00; --sidebar: #1e293b; --bg: #f1f5f9; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; display: flex; }
        
        /* Sidebar */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar); color: white; position: fixed; padding: 20px; }
        .sidebar h2 { color: var(--primary); margin-bottom: 40px; }
        .sidebar a { display: block; color: #cbd5e1; padding: 12px; text-decoration: none; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,90,0,0.1); color: var(--primary); }

        /* Main Content */
        .main { margin-left: 280px; padding: 40px; width: calc(100% - 320px); }
        .top-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .card h4 { margin: 0; color: #64748b; font-size: 13px; text-transform: uppercase; }
        .card h2 { margin: 10px 0 0; font-size: 24px; }

        .charts-row { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 30px; }
        .chart-box { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }

        table { width: 100%; border-collapse: collapse; background: white; border-radius: 15px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #f1f5f9; }
        th { background: #f8fafc; color: #64748b; }
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; background: #dcfce7; color: #166534; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>CR.COM</h2>
    <a href="#" class="active"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
    <a href="index.php"><i class="fa-solid fa-eye"></i> View Site</a>
    <a href="add_car.php"><i class="fa-solid fa-plus"></i> Add New Car</a>
    <a href="logout.php" style="margin-top: 50px; color: #ef4444;"><i class="fa-solid fa-sign-out"></i> Logout</a>
</div>

<div class="main">
    <h1>Commander Dashboard</h1>

    <div class="top-cards">
        <div class="card">
            <h4>Total Revenue</h4>
            <h2>₹<?php echo number_format($total_revenue); ?></h2>
        </div>
        <div class="card">
            <h4>Fleet Size</h4>
            <h2><?php echo $total_cars; ?> Vehicles</h2>
        </div>
        <div class="card">
            <h4>Total Bookings</h4>
            <h2><?php echo $total_bookings; ?></h2>
        </div>
    </div>

    <div class="charts-row">
        <div class="chart-box">
            <h4>Revenue Performance</h4>
            <canvas id="revChart" height="120"></canvas>
        </div>
        <div class="chart-box">
            <h4>Fleet Mix</h4>
            <canvas id="catChart"></canvas>
        </div>
    </div>

    <div class="chart-box">
        <h4 style="margin-bottom: 20px;">Recent Bookings</h4>
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Car</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recent = mysqli_query($conn, "SELECT b.*, c.brand, c.model FROM bookings b JOIN cars c ON b.car_id = c.id ORDER BY b.id DESC LIMIT 5");
                while($row = mysqli_fetch_assoc($recent)):
                ?>
                <tr>
                    <td><?php echo $row['customer_name']; ?></td>
                    <td><?php echo $row['brand']." ".$row['model']; ?></td>
                    <td><?php echo date('d M Y', strtotime($row['booking_date'])); ?></td>
                    <td><span class="status-badge">Confirmed</span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>



<script>
// Line Chart for Revenue
new Chart(document.getElementById('revChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($chart_dates); ?>,
        datasets: [{
            label: 'Booking Value (₹)',
            data: <?php echo json_encode($chart_prices); ?>,
            borderColor: '#ff5a00',
            backgroundColor: 'rgba(255, 90, 0, 0.1)',
            fill: true,
            tension: 0.4
        }]
    }
});

// Pie Chart for Categories
new Chart(document.getElementById('catChart'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($cat_labels); ?>,
        datasets: [{
            data: <?php echo json_encode($cat_counts); ?>,
            backgroundColor: ['#ff5a00', '#1e293b', '#64748b', '#94a3b8']
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});
</script>

</body>
</html>