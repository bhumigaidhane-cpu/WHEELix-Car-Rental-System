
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

// Get car ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid car ID.");
}

// Fetch car details
$stmt = $conn->prepare("SELECT * FROM cars WHERE id = ?");

if (!$stmt) {
    error_log("Edit car fetch error: " . $conn->error);
    die("Unable to load car details.");
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    die("Car not found.");
}

$message = "";

// Update car details
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {

    // Check CSRF token
    if (
        !isset($_POST['csrf_token'], $_SESSION['admin_csrf_token']) ||
        !hash_equals($_SESSION['admin_csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request. Please go back and try again.");
    }

    $car_name = trim($_POST['car_name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $price = trim($_POST['price_per_day'] ?? '');
    $status = $_POST['status'] ?? '';

    // Validate details
    if (
        $car_name === "" ||
        $brand === "" ||
        strlen($car_name) > 100 ||
        strlen($brand) > 100 ||
        !is_numeric($price) ||
        !is_finite((float)$price) ||
        (float)$price <= 0 ||
        !in_array($status, ['Available', 'Not Available'], true)
    ) {
        $message = "Please enter valid car details.";
    } else {

        $price = (float)$price;

        $stmt = $conn->prepare(
            "UPDATE cars
             SET car_name = ?, brand = ?, price_per_day = ?, status = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            error_log("Edit car update error: " . $conn->error);
            $message = "Unable to update car. Please try again.";
        } else {

            $stmt->bind_param(
                "ssdsi",
                $car_name,
                $brand,
                $price,
                $status,
                $id
            );

            if ($stmt->execute()) {
                $stmt->close();

                echo "<script>
                    alert('Car Updated Successfully!');
                    window.location='view_cars.php';
                </script>";
                exit();

            } else {
                error_log("Edit car update error: " . $stmt->error);
                $message = "Unable to update car. Please try again.";
                $stmt->close();
            }
        }
    }

    // Keep entered values if validation fails
    $row['car_name'] = $car_name;
    $row['brand'] = $brand;
    $row['price_per_day'] = $price;
    $row['status'] = $status;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Car | WHEELix Admin</title>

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
    width: 90%;
    max-width: 600px;
    margin: 40px auto;
}
.form-card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.06);
}
h2 {
    margin-bottom: 10px;
    font-size: 27px;
}
.subtitle {
    color: #777;
    margin-bottom: 25px;
}
label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}
input, select {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 15px;
}
input:focus, select:focus {
    outline: none;
    border-color: #e87524;
}
.update-btn {
    width: 100%;
    padding: 14px;
    background: #e87524;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}
.update-btn:hover {
    background: #cf6218;
}
.message {
    color: #d32f2f;
    background: #ffe8e8;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 18px;
}
@media(max-width: 600px) {
    .form-card {
        padding: 20px;
    }
}
</style>
</head>
<body>
<div class="header">
    <div class="logo">WHEELix</div>
    <a href="view_cars.php" class="back-btn">← Back to Cars</a>
</div>
<div class="container">
    <div class="form-card">
        <h2>Edit Car Details</h2>
        <p class="subtitle">Update the information of your selected car.</p>
        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } ?>
        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION['admin_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <label>Car Name</label>
            <input type="text" name="car_name"
                   value="<?php echo htmlspecialchars($row['car_name'], ENT_QUOTES, 'UTF-8'); ?>"
                   required>
            <label>Brand</label>
            <input type="text" name="brand"
                   value="<?php echo htmlspecialchars($row['brand'], ENT_QUOTES, 'UTF-8'); ?>"
                   required>
            <label>Price Per Day (₹)</label>
            <input type="number" name="price_per_day"
                   value="<?php echo htmlspecialchars((string)$row['price_per_day'], ENT_QUOTES, 'UTF-8'); ?>"
                   min="1" step="0.01" required>
            <label>Car Status</label>
            <select name="status" required>
                <option value="Available"
                    <?php if ($row['status'] == "Available") echo "selected"; ?>>
                    Available
                </option>
                <option value="Not Available"
                    <?php if ($row['status'] == "Not Available") echo "selected"; ?>>
                    Not Available
                </option>
            </select>
            <button type="submit" name="update" class="update-btn">
                Update Car
            </button>
        </form>
    </div>
</div>
</body>
</html>
