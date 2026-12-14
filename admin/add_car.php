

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

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

// Create CSRF token
if (empty($_SESSION['admin_csrf_token'])) {
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
}

// Add Car
if (isset($_POST['add_car'])) {

    // Verify CSRF token
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['admin_csrf_token'], $token)
    ) {
        die("Invalid request. Please refresh the page and try again.");
    }

    $car_name = trim($_POST['car_name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $price = $_POST['price_per_day'] ?? '';
    $status = $_POST['status'] ?? '';
    $location = trim($_POST['location'] ?? '');

    if (
        $car_name === '' ||
        $brand === '' ||
        $location === '' ||
        strlen($car_name) > 100 ||
        strlen($brand) > 100 ||
        strlen($location) > 150 ||
        !is_numeric($price) ||
        !is_finite((float)$price) ||
        (float)$price <= 0 ||
        !in_array($status, ['Available', 'Not Available'], true)
    ) {

        $message = "Please enter valid car details.";
        $message_type = "error";

    } else {

        $price = (float)$price;

        $stmt = $conn->prepare(
            "INSERT INTO cars
            (car_name, brand, price_per_day, status, location)
            VALUES (?, ?, ?, ?, ?)"
        );

        if (!$stmt) {

            error_log("Add car error: " . $conn->error);
            $message = "Something went wrong. Please try again.";
            $message_type = "error";

        } else {

            $stmt->bind_param(
                "ssdss",
                $car_name,
                $brand,
                $price,
                $status,
                $location
            );

            if ($stmt->execute()) {

                $message = "Car added successfully!";
                $message_type = "success";

            } else {

                error_log("Add car error: " . $stmt->error);
                $message = "Unable to add car. Please try again.";
                $message_type = "error";
            }

            $stmt->close();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>WHEELix | Add New Car</title>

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

/* Header */

.header {
    background: white;
    padding: 18px 45px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}

.logo {
    font-size: 27px;
    font-weight: bold;
    color: #ff6600;
}

.logo span {
    color: #333;
}

.header a {
    text-decoration: none;
    color: #ff6600;
    font-weight: bold;
}

/* Main Container */

.main {
    max-width: 1000px;
    margin: 40px auto;
    padding: 0 20px;
}

/* Page Heading */

.page-heading {
    margin-bottom: 25px;
}

.page-heading h1 {
    font-size: 28px;
    margin-bottom: 8px;
}

.page-heading p {
    color: #888;
    font-size: 14px;
}

/* Form Card */

.form-card {
    background: white;
    border-radius: 15px;
    padding: 35px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.05);
}

.form-title {
    font-size: 20px;
    margin-bottom: 8px;
}

.form-subtitle {
    color: #999;
    font-size: 13px;
    margin-bottom: 30px;
}

/* Form Layout */

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full {
    grid-column: span 2;
}

label {
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 9px;
    color: #444;
}

input, select {
    width: 100%;
    padding: 14px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
    background: white;
    transition: 0.3s;
}

input:focus, select:focus {
    border-color: #ff6600;
    box-shadow: 0 0 0 3px rgba(255,102,0,0.10);
}

/* Message */

.message {
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 22px;
    font-size: 14px;
}

.success {
    background: #e8f8ed;
    color: #218838;
}

.error {
    background: #ffeaea;
    color: #c62828;
}

/* Buttons */

.buttons {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 32px;
    gap: 15px;
}

.back-btn {
    text-decoration: none;
    color: #666;
    font-size: 14px;
    font-weight: bold;
}

.add-btn {
    background: #ff6600;
    color: white;
    border: none;
    padding: 14px 30px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.add-btn:hover {
    background: #e65c00;
    transform: translateY(-2px);
}

/* Footer */

.footer {
    text-align: center;
    color: #aaa;
    font-size: 13px;
    margin: 40px 0 20px;
}

/* Responsive */

@media(max-width: 650px) {

    .header {
        padding: 18px 20px;
    }

    .main {
        margin-top: 25px;
    }

    .form-card {
        padding: 22px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: span 1;
    }

    .buttons {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .add-btn {
        width: 100%;
    }

    .back-btn {
        text-align: center;
    }
}

</style>
</head>

<body>

<!-- Header -->

<div class="header">

    <div class="logo">WHEEL<span>ix</span></div>

    <a href="dashboard.php">← Back to Dashboard</a>

</div>

<!-- Main -->

<div class="main">

    <div class="page-heading">
        <h1>Add New Car</h1>
        <p>Add a vehicle to your WHEELix rental collection.</p>
    </div>

    <div class="form-card">

        <h2 class="form-title">Vehicle Information</h2>

        <p class="form-subtitle">
            Enter the details of the vehicle below.
        </p>

        <?php if ($message != "") { ?>

            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
value="<?php echo htmlspecialchars($_SESSION['admin_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <div class="form-grid">

                <div class="form-group">

                    <label>Car Name</label>

                    <input
                        type="text"
                        name="car_name"
                        placeholder="e.g. Swift Dzire"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Brand</label>

                    <input
                        type="text"
                        name="brand"
                        placeholder="e.g. Maruti Suzuki"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Price Per Day (₹)</label>

                    <input
                        type="number"
                        name="price_per_day"
                        placeholder="Enter rental price"
                        min="1"
                        step="0.01"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Location</label>

                    <input
                        type="text"
                        name="location"
                        placeholder="e.g. Nagpur"
                        required
                    >

                </div>

                <div class="form-group full">

                    <label>Vehicle Status</label>

                    <select name="status" required>

                        <option value="Available">Available</option>

                        <option value="Not Available">Not Available</option>

                    </select>

                </div>

            </div>

            <div class="buttons">

                <a href="dashboard.php" class="back-btn">
                    ← Back to Dashboard
                </a>

                <button type="submit" name="add_car" class="add-btn">
                    + Add Car
                </button>

            </div>

        </form>

    </div>

    <div class="footer">
        © 2026 WHEELix Car Rental System. All Rights Reserved.
    </div>

</div>

</body>
</html>
