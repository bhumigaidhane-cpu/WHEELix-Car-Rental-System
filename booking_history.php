
<?php
// Secure session settings
ini_set('session.use_strict_mode', 1);
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);
session_start();
include "db.php";
// Customer authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = (int)$_SESSION['user_id'];
// Fetch bookings with payment status
$sql = "SELECT bookings.*, cars.car_name, cars.brand
        FROM bookings
        JOIN cars ON bookings.car_id = cars.id
        WHERE bookings.user_id = ?
        ORDER BY bookings.id DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    error_log("Booking history error: " . mysqli_error($conn));
    die("Unable to load your bookings. Please try again.");
}
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (!$result) {
    error_log("Booking history result error: " . mysqli_error($conn));
    die("Unable to load your bookings. Please try again.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Bookings | WHEELix</title>
<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}
body {
    background: #f2e4d3;
    margin: 0;
    padding: 30px;
}
h2 {
    text-align: center;
    color: #8b5738;
    margin-bottom: 30px;
}
.container {
    background: white;
    padding: 25px;
    border-radius: 12px;
    max-width: 1200px;
    margin: auto;
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border-bottom: 1px solid #eee;
    padding: 14px;
    text-align: center;
    white-space: nowrap;
}
th {
    background: #8b5738;
    color: white;
}
tr:hover {
    background: #fff8f0;
}
.status {
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
    display: inline-block;
}
.paid {
    background: #d4edda;
    color: #155724;
}
.pending {
    background: #fff3cd;
    color: #856404;
}
.empty {
    text-align: center;
    padding: 25px;
    color: #777;
}
.navbar {
    background: #8b5738;
    padding: 18px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin: -30px -30px 30px;
}
.logo {
    color: white;
    font-size: 24px;
    font-weight: bold;
}
.navbar a {
    color: white;
    text-decoration: none;
    margin-left: 18px;
    font-weight: bold;
}
.navbar a:hover {
    color: #f2e4d3;
}
.confirmed {
    display: inline-block;
    padding: 7px 16px;
    background: #e3f5e9;
    color: #106532;
    border: 1px solid #a8dfba;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
}
.completed {
    background: #dceeff;
    color: #155b91;
}
.cancelled {
    background: #ffe8e8;
    color: #d32f2f;
}
</style>
</head>
<body>
<div class="navbar">
    <div class="logo">WHEELix.</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="cars.php">Available Cars</a>
        <a href="booking_history.php">My Bookings</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<h2>My Bookings</h2>
<div class="container">
<table>
<tr>
    <th>Booking ID</th>
    <th>Car Name</th>
    <th>Brand</th>
    <th>Pickup Date</th>
    <th>Return Date</th>
    <th>Total Amount</th>
    <th>Booking Status</th>
    <th>Payment Status</th>
</tr>
<?php if (mysqli_num_rows($result) > 0) { ?>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td>
    <?php echo htmlspecialchars((string)$row['id'], ENT_QUOTES, 'UTF-8'); ?>
</td>
<td>
    <?php echo htmlspecialchars($row['car_name'], ENT_QUOTES, 'UTF-8'); ?>
</td>
<td>
    <?php echo htmlspecialchars($row['brand'], ENT_QUOTES, 'UTF-8'); ?>
</td>
<td>
    <?php echo htmlspecialchars($row['pickup_date'], ENT_QUOTES, 'UTF-8'); ?>
</td>
<td>
    <?php echo htmlspecialchars($row['return_date'], ENT_QUOTES, 'UTF-8'); ?>
</td>
<td>
    ₹<?php echo number_format((float)$row['total_amount'], 2); ?>
</td>
<td>
<?php
$status = $row['status'];
if ($status == 'Confirmed' || $status == 'Approved') {
    echo '<span class="status confirmed">✓ ' .
         htmlspecialchars($status, ENT_QUOTES, 'UTF-8') .
         '</span>';
}
elseif ($status == 'Pending') {
    echo '<span class="status pending">⏳ Pending</span>';
}
elseif ($status == 'Completed') {
    echo '<span class="status completed">✓ Completed</span>';
}
elseif ($status == 'Cancelled' || $status == 'Rejected') {
    echo '<span class="status cancelled">✕ ' .
         htmlspecialchars($status, ENT_QUOTES, 'UTF-8') .
         '</span>';
}
else {
    echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
}
?>
</td>
<td>
<?php if ($row['payment_status'] === 'Success') { ?>
    <span class="status paid">
        ✓ Success
    </span>
<?php } else { ?>
    <span class="status pending">
        ⏳ Pending
    </span>
<?php } ?>
</td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
    <td colspan="8" class="empty">
        You have no bookings yet!
    </td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
?>
