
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

// Check customer login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check booking ID
if (
    !isset($_GET['booking_id']) ||
    !ctype_digit((string)$_GET['booking_id']) ||
    (int)$_GET['booking_id'] <= 0
) {
    die("Invalid Booking ID.");
}

$booking_id = (int)$_GET['booking_id'];
$user_id = (int)$_SESSION['user_id'];

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Fetch only the logged-in customer's booking
$stmt = $conn->prepare(
    "SELECT * FROM bookings WHERE id = ? AND user_id = ?"
);

if (!$stmt) {
    error_log("Payment select error: " . $conn->error);
    die("Something went wrong. Please try again.");
}

$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$booking = $result->fetch_assoc();

$stmt->close();

if (!$booking) {
    die("Booking not found.");
}

// Handle payment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request. Please refresh the page and try again.");
    }

    // Prevent duplicate payment
    if (strtolower(trim($booking['payment_status'])) === 'success') {
        header("Location: payment_success.php?booking_id=" . $booking_id);
        exit();
    }

    // Demo payment ID
    $payment_id = "DEMO" . strtoupper(bin2hex(random_bytes(8)));

    // Update payment only if it is not already successful
    $update = $conn->prepare(
        "UPDATE bookings
         SET payment_status = 'Success',
             payment_id = ?,
             status = 'Pending'
         WHERE id = ?
         AND user_id = ?
         AND (payment_status IS NULL OR LOWER(TRIM(payment_status)) != 'success')"
    );

    if (!$update) {
        error_log("Payment update error: " . $conn->error);
        die("Payment could not be processed. Please try again.");
    }

    $update->bind_param("sii", $payment_id, $booking_id, $user_id);

    if (!$update->execute()) {
        error_log("Payment execution error: " . $update->error);
        $update->close();
        die("Payment could not be processed. Please try again.");
    }

    $update->close();

    // Redirect to payment success
    header("Location: payment_success.php?booking_id=" . $booking_id);
    exit();
}

$amount = $booking['total_amount'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>WHEELix - Payment</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2e4d3;
            margin: 0;
            padding: 40px;
        }

        .payment-box {
            max-width: 450px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px #0002;
        }

        h1 {
            color: #70452c;
        }

        .amount {
            font-size: 30px;
            font-weight: bold;
            margin: 25px;
            color: #70452c;
        }

        button {
            background: #70452c;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        button:hover {
            background: #50301f;
        }

        .note {
            color: #777;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="payment-box">

    <h1>WHEELix.</h1>

    <h2>Payment Details</h2>

    <p>Booking ID: <?php echo $booking_id; ?></p>

    <div class="amount">
        ₹<?php echo number_format((float)$amount, 2); ?>
    </div>

    <p>Demo Payment Mode</p>

    <p class="note">No real money will be deducted.</p>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

        <button type="submit">Pay Now</button>

    </form>

</div>

</body>
</html>
