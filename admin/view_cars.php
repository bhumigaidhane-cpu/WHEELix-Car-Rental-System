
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
// Create CSRF token
if (empty($_SESSION['admin_csrf_token'])) {
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
}
// Fetch all cars
$result = mysqli_query(
    $conn,
    "SELECT * FROM cars ORDER BY id DESC"
);
if (!$result) {
    error_log("View cars error: " . mysqli_error($conn));
    die("Unable to load cars. Please try again.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Cars | WHEELix Admin</title>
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
    width: 92%;
    max-width: 1200px;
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
    min-width: 650px;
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
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    background: #e8f7ed;
    color: #238443;
}

.actions {
    white-space: nowrap;
}
.edit-btn, .delete-btn {
    display: inline-block;
    padding: 8px 13px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    margin: 3px;
}
.edit-btn {
    background: #fff0df;
    color: #b85b18;
}
.delete-btn {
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
        width: 95%;
    }
    .heading h2 {
        font-size: 23px;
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
        <h2>Manage Cars</h2>
        <p>View, edit and manage all cars available in your rental system.</p>
    </div>

    <div class="table-card">

        <table>
            <tr>
                <th>ID</th>
                <th>Car Name</th>
                <th>Brand</th>
                <th>Price / Day</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['car_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['brand']); ?>
                        </td>

                        <td>
                            ₹<?php echo number_format((float)$row['price_per_day'], 2); ?>
                        </td>

                        <td>
                            <span class="status">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>

                        <td class="actions">
                            <a class="edit-btn"
                               href="edit_car.php?id=<?php echo (int)$row['id']; ?>">
                               Edit
                            </a>
                            <form method="POST" action="delete_car.php"
      style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this car?');">
    <input type="hidden" name="id"
           value="<?php echo (int)$row['id']; ?>">
    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION['admin_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
    <button type="submit" class="delete-btn">
        Delete
    </button>
</form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="6" class="empty">
                        No cars found. Please add a new car.
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>
