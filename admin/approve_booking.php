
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

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view_bookings.php");
    exit();
}

// Check CSRF token
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['admin_csrf_token']) ||
    !hash_equals($_SESSION['admin_csrf_token'], $token)
) {
    die("Invalid request. Please go back and try again.");
}

// Get booking ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: view_bookings.php");
    exit();
}

// Approve booking
$stmt = $conn->prepare(
    "UPDATE bookings
     SET status = 'Approved'
     WHERE id = ? AND LOWER(TRIM(status)) = 'pending'"
);

if (!$stmt) {
    error_log("Approve booking error: " . $conn->error);
    die("Something went wrong. Please try again.");
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $message = "Booking Approved Successfully!";
    } else {
        $message = "Booking not found or already processed!";
    }
} else {
    error_log("Approve booking error: " . $stmt->error);
    $message = "Unable to approve booking.";
}

$stmt->close();
$conn->close();

echo "<script>
alert(" . json_encode($message) . ");
window.location='view_bookings.php';
</script>";
exit();
?>
