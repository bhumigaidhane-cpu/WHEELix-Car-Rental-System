
<?php
// Secure session settings
ini_set('session.use_strict_mode', 1);
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);
session_start();
require_once __DIR__ . "/../db.php";
// Admin authentication
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
// Create CSRF token if it does not exist
if (empty($_SESSION['admin_csrf_token'])) {
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
}
// Fetch all bookings
$sql = "SELECT bookings.*, users.name, cars.car_name
        FROM bookings
        JOIN users ON bookings.user_id = users.id
        JOIN cars ON bookings.car_id = cars.id
        ORDER BY bookings.id DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    error_log("View bookings error: " . mysqli_error($conn));
    die("Unable to load bookings. Please try again.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Bookings | WHEELix Admin</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body {
    font-family: Arial, sans-serif;
    background: #f8f5f1;
    color: #333;
}
.header {
    background: white;
    padding: 20px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
}
.logo {
    font-size: 26px;
    font-weight: bold;
    color: #e87524;
}
.back-btn {
    background: #e87524;
    color: white;
    text-decoration: none;
    padding: 11px 18px;
    border-radius: 6px;
}
.container {
    width: 94%;
    max-width: 1300px;
    margin: 35px auto;
}
.heading {
    margin-bottom: 25px;
}
.heading h2 {
    font-size: 28px;
    margin-bottom: 8px;
}
.heading p {
    color: #777;
}
.table-card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.06);
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}
th {
    background: #fff0e3;
    color: #a84c12;
    padding: 15px;
    text-align: center;
    font-size: 14px;
}

td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

tr:hover td {
    background: #fffaf5;
}

.status {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    background: #fff3d9;
    color: #a66a00;
}

.payment-status {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    background: #e6f5e9;
    color: #238443;
}

.approve-btn, .reject-btn {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    margin: 3px;
}

.approve-btn {
    background: #e6f5e9;
    color: #238443;
    border: none;
    cursor: pointer;
    font-family: Arial, sans-serif;
}

.reject-btn {
    background: #ffe8e8;
    color: #d32f2f;
    border: none;
    cursor: pointer;
    font-family: Arial, sans-serif;
}
.empty {
    padding: 30px;
    color: #777;
}

@media(max-width: 600px) {
    .header {
        padding: 15px;
    }

    .container {
        width: 96%;
    }

    .table-card {
        padding: 10px;
    }
}
</style>
</head>

<body>

<div class="header">
    <div class="logo">WHEELix</div>
    <a href="dashboard.php" class="back-btn">← Dashboard</a>
</div>

<div class="container">

    <div class="heading">
        <h2>Manage Bookings</h2>
        <p>View customer bookings and manage their booking status.</p>
    </div>

    <div class="table-card">

        <table>

            <tr>
                <th>Booking ID</th>
                <th>Customer</th>
                <th>Car</th>
                <th>Pickup Date</th>
                <th>Return Date</th>
                <th>Total Amount</th>
                <th>Payment Status</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['car_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['pickup_date']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['return_date']); ?>
                        </td>

                        <td>
                            ₹<?php echo number_format((float)$row['total_amount'], 2); ?>
                        </td>

                        <td>
                            <span class="payment-status">
                                <?php echo htmlspecialchars($row['payment_status'] ?? 'Not Paid', ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>

                        <td>
                            <span class="status">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>

                        <td>
                            <?php if (strtolower(trim($row['status'])) == 'pending') { ?>

                                <form method="POST" action="approve_booking.php" style="display:inline;"
      onsubmit="return confirm('Are you sure you want to approve this booking?');">

    <input type="hidden" name="id"
           value="<?php echo (int)$row['id']; ?>">

    <input type="hidden" name="csrf_token"
       value="<?php echo htmlspecialchars($_SESSION['admin_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
    <button type="submit" class="approve-btn">
        Approve
    </button>

</form>

                     <form method="POST" action="reject_booking.php" style="display:inline;"
      onsubmit="return confirm('Are you sure you want to reject this booking?');">

    <input type="hidden" name="id"
           value="<?php echo (int)$row['id']; ?>">

    <input type="hidden" name="csrf_token"
       value="<?php echo htmlspecialchars($_SESSION['admin_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
    <button type="submit" class="reject-btn">
        Reject
    </button>

</form>

                            <?php } else { ?>

                                <span><?php echo htmlspecialchars($row['status']); ?></span>

                            <?php } ?>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="9" class="empty">
                        No bookings found.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
