
<?php
// Secure session settings
ini_set('session.use_strict_mode', 1);

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);

session_start();

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get logged-in admin name
$admin_name = $_SESSION['admin_name'] ?? 'Administrator';
$safe_admin_name = htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8');

// Get first letter for avatar
$admin_initial = strtoupper(substr(trim($admin_name), 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>WHEELix | Admin Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f7f7f7;
    color: #333;
}

.sidebar {
    width: 250px;
    height: 100vh;
    background: white;
    position: fixed;
    left: 0;
    top: 0;
    padding: 30px 20px;
    box-shadow: 3px 0 15px rgba(0,0,0,0.05);
    overflow-y: auto;
}

.logo {
    font-size: 27px;
    font-weight: bold;
    color: #ff6600;
    margin-bottom: 45px;
    text-align: center;
}

.logo span {
    color: #333;
}

.sidebar h4 {
    color: #999;
    font-size: 12px;
    margin: 20px 12px;
    letter-spacing: 1px;
}

.sidebar a {
    display: block;
    text-decoration: none;
    color: #555;
    padding: 15px;
    margin: 8px 0;
    border-radius: 10px;
    transition: 0.3s;
    font-size: 15px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #fff0e6;
    color: #ff6600;
}

.main {
    margin-left: 250px;
    padding: 30px 40px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
    gap: 15px;
    flex-wrap: wrap;
}

.header h2 {
    font-size: 26px;
}

.admin-info {
    display: flex;
    align-items: center;
    gap: 12px;
    background: white;
    padding: 12px 18px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
}

.admin-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #fff0e6;
    color: #ff6600;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: bold;
}

.admin-details h4 {
    font-size: 14px;
    margin-bottom: 4px;
}

.admin-details p {
    color: #888;
    font-size: 12px;
}

.welcome {
    background: linear-gradient(120deg, #ff6600, #ff914d);
    color: white;
    padding: 35px;
    border-radius: 18px;
    margin-bottom: 35px;
}

.welcome h1 {
    font-size: 30px;
    margin-bottom: 12px;
}

.welcome p {
    font-size: 16px;
    opacity: 0.95;
}

.section-title {
    font-size: 22px;
    margin-bottom: 20px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.card {
    background: white;
    padding: 28px 22px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: 0.3s;
    text-decoration: none;
    color: #333;
    border: 1px solid #f0f0f0;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.09);
}

.card-icon {
    width: 55px;
    height: 55px;
    background: #fff0e6;
    color: #ff6600;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
    margin-bottom: 20px;
}

.card h3 {
    font-size: 19px;
    margin-bottom: 10px;
}

.card p {
    color: #888;
    font-size: 14px;
    line-height: 1.6;
}

.card .action {
    display: inline-block;
    margin-top: 20px;
    color: #ff6600;
    font-weight: bold;
    font-size: 14px;
}

.footer {
    text-align: center;
    color: #999;
    margin-top: 55px;
    font-size: 13px;
}

@media(max-width: 1000px) {
    .cards {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        padding: 15px;
    }

    .logo {
        margin-bottom: 15px;
    }

    .sidebar h4 {
        display: none;
    }

    .sidebar a {
        display: inline-block;
        padding: 10px;
        margin: 3px;
        font-size: 13px;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .header {
        gap: 12px;
        flex-wrap: wrap;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .welcome h1 {
        font-size: 24px;
    }
}
</style>
</head>
<body>
<div class="sidebar">
    <div class="logo">WHEEL<span>ix</span></div>
    <h4>MAIN MENU</h4>
    <a href="dashboard.php" class="active">
        🏠 Dashboard
    </a>
    <h4>CAR MANAGEMENT</h4>
    <a href="add_car.php">➕ Add New Car</a>
    <a href="view_cars.php">🚗 View Cars</a>
    <h4>BOOKING MANAGEMENT</h4>
    <a href="view_bookings.php">📋 View Bookings</a>
    <h4>ACCOUNT</h4>
    <a href="profile.php">👤 Administrator Profile</a>
    <a href="logout.php">🚪 Logout</a>
</div>
<div class="main">
    <div class="header">
        <h2>Admin Dashboard</h2>
        <div class="admin-info">
            <div class="admin-avatar">
                <?php echo htmlspecialchars($admin_initial, ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <div class="admin-details">
                <h4><?php echo $safe_admin_name; ?></h4>
                <p>Admin Account</p>
            </div>
        </div>
    </div>
    <div class="welcome">
        <h1>Welcome to WHEELix Admin!</h1>
        <p>
            Manage your car rental business, vehicles and customer bookings
            from one place.
        </p>
    </div>
    <h2 class="section-title">Management Overview</h2>
    <div class="cards">
        <a href="add_car.php" class="card">
            <div class="card-icon">➕</div>
            <h3>Add New Car</h3>
            <p>
                Add new vehicles to your rental collection
                with price, brand and car details.
            </p>
            <span class="action">Add Car →</span>
        </a>
        <a href="view_cars.php" class="card">
            <div class="card-icon">🚗</div>
            <h3>Manage Cars</h3>
            <p>
                View your available vehicles and manage
                existing car information.
            </p>
            <span class="action">View Cars →</span>
        </a>
        <a href="view_bookings.php" class="card">
            <div class="card-icon">📋</div>
            <h3>Manage Bookings</h3>
            <p>
                View customer bookings and manage
                their booking requests.
            </p>
            <span class="action">View Bookings →</span>
        </a>
    </div>
    <div class="footer">
        © 2026 WHEELix Car Rental System. All Rights Reserved.
    </div>
</div>
</body>
</html>
