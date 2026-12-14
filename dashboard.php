
<?php
session_start();
include "db.php";

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$query = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $user_id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}

// Fetch booking count
$booking_query = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS total FROM bookings WHERE user_id = ?"
);
mysqli_stmt_bind_param($booking_query, "i", $user_id);
mysqli_stmt_execute($booking_query);
$booking_result = mysqli_stmt_get_result($booking_query);
$booking_data = mysqli_fetch_assoc($booking_result);

$total_bookings = $booking_data['total'] ?? 0;

// Fetch recent bookings WITH actual car names
$recent_query = mysqli_prepare(
    $conn,
    "SELECT bookings.id,
            bookings.status,
            cars.car_name,
            cars.brand
     FROM bookings
     INNER JOIN cars ON bookings.car_id = cars.id
     WHERE bookings.user_id = ?
     ORDER BY bookings.id DESC
     LIMIT 5"
);

mysqli_stmt_bind_param($recent_query, "i", $user_id);
mysqli_stmt_execute($recent_query);
$recent_bookings = mysqli_stmt_get_result($recent_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>WHEELix | User Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f2e4d3;
    color: #333;
}

.sidebar {
    width: 250px;
    height: 100vh;
    background: white;
    position: fixed;
    padding: 30px 20px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.05);
}

.logo {
    color: #f58220;
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 45px;
}

.sidebar a {
    display: block;
    text-decoration: none;
    color: #555;
    padding: 15px;
    margin-bottom: 10px;
    border-radius: 8px;
    transition: 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #fff0e3;
    color: #f58220;
}

.sidebar .logout {
    color: #e74c3c;
    margin-top: 50px;
}

.main {
    margin-left: 250px;
    padding: 35px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
}

.topbar h2 {
    font-size: 26px;
}

.profile {
    background: white;
    padding: 12px 20px;
    border-radius: 10px;
}

.welcome {
    background: #f58220;
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
}

.welcome h2 {
    margin-bottom: 10px;
    font-size: 27px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 35px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
}

.card h3 {
    color: #0b0000;
    font-size: 16px;
    margin-bottom: 15px;
}

.card h1 {
    color: #2da315;
    font-size: 30px;
}

.section {
    background: white;
    padding: 25px;
    border-radius: 12px;
}

.section h2 {
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    background: #fff5ed;
    color: #f58220;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #888;
}

@media(max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .topbar {
        flex-wrap: wrap;
        gap: 15px;
    }

    .section {
        overflow-x: auto;
    }
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">

    <div class="logo">WHEELix.</div>

    <a href="dashboard.php" class="active">🏠 Dashboard</a>
    <a href="profile.php">👤 My Profile</a>
    <a href="cars.php">🚗 Available Cars</a>
    <a href="booking_history.php">📋 My Bookings</a>
    <a href="logout.php" class="logout">🚪 Logout</a>

</div>

<!-- Main Content -->
<div class="main">

    <div class="topbar">

        <h2>Dashboard</h2>

        <div class="profile">
            👤 <?php echo htmlspecialchars($user['name']); ?>
        </div>

    </div>

    <div class="welcome">

        <h2>
            Welcome back,
            <?php echo htmlspecialchars($user['name']); ?>!
        </h2>

        <p>Manage your bookings and enjoy your journey with WHEELix.</p>

    </div>

    <!-- Dashboard Cards -->
    <div class="cards">

        <div class="card">
            <h3>Total Bookings</h3>
            <h1><?php echo $total_bookings; ?></h1>
        </div>

        <div class="card">
            <h3>Account Status</h3>
            <h1 style="font-size:22px;">Active</h1>
        </div>

        <div class="card">
            <h3>Customer</h3>
            <h1 style="font-size:22px;">Verified</h1>
        </div>

    </div>

    <!-- Recent Bookings -->
    <div class="section">

        <h2>Recent Bookings</h2>

        <table>

            <tr>
                <th>Booking ID</th>
                <th>Car</th>
                <th>Brand</th>
                <th>Status</th>
            </tr>

            <?php if (mysqli_num_rows($recent_bookings) > 0) { ?>

                <?php while ($booking = mysqli_fetch_assoc($recent_bookings)) { ?>

                    <tr>
                        <td>
                            #<?php echo htmlspecialchars($booking['id']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($booking['car_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($booking['brand']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($booking['status']); ?>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="4" class="empty">
                        No bookings found. Start your first journey!
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
