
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

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view_cars.php");
    exit();
}

// Check CSRF token
if (
    !isset($_POST['csrf_token'], $_SESSION['admin_csrf_token']) ||
    !hash_equals($_SESSION['admin_csrf_token'], $_POST['csrf_token'])
) {
    die("Invalid request. Please go back and try again.");
}

// Check car ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<script>
            alert('Invalid Car ID!');
            window.location='view_cars.php';
          </script>";
    exit();
}

// Delete car using prepared statement
$stmt = $conn->prepare("DELETE FROM cars WHERE id = ?");

if (!$stmt) {
    error_log("Delete car prepare error: " . $conn->error);
    die("Unable to delete car. Please try again.");
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        echo "<script>
                alert('Car Deleted Successfully!');
                window.location='view_cars.php';
              </script>";
    } else {
        echo "<script>
                alert('Car not found!');
                window.location='view_cars.php';
              </script>";
    }

} else {
    error_log("Delete car error: " . $stmt->error);

    echo "<script>
            alert('Unable to delete this car. It may be linked to existing bookings.');
            window.location='view_cars.php';
          </script>";
}

$stmt->close();
$conn->close();
?>
