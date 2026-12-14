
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

// Validate booking ID
$booking_id = filter_input(INPUT_GET, 'booking_id', FILTER_VALIDATE_INT);

if (!$booking_id || $booking_id <= 0) {
    die("Invalid booking ID.");
}

$user_id = (int)$_SESSION['user_id'];

// Fetch only this customer's booking
$stmt = $conn->prepare(
    "SELECT id, payment_status, payment_id
     FROM bookings
     WHERE id = ? AND user_id = ?"
);

if (!$stmt) {
    error_log("Payment success query error: " . $conn->error);
    die("Unable to load payment details. Please try again.");
}

$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$booking = $result->fetch_assoc();
$stmt->close();

if (!$booking) {
    die("Booking not found.");
}

if ($booking['payment_status'] !== 'Success') {
    die("Payment has not been completed.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful - WHEELix</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2e4d3;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .success-box {
            background: white;
            width: 90%;
            max-width: 480px;
            padding: 45px 30px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.10);
        }

        .tick {
            width: 95px;
            height: 95px;
            background: #e4f8e9;
            color: #20a34a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 58px;
            font-weight: bold;
            margin: 0 auto 20px;
        }

        h1 {
            color: #249b4b;
            margin-bottom: 12px;
        }

        .message {
            color: #777;
            margin-bottom: 28px;
        }

        .details {
            background: #f8f8f8;
            padding: 18px;
            border-radius: 10px;
            text-align: left;
            line-height: 2;
            margin-bottom: 25px;
        }

        .status {
            color: #249b4b;
            font-weight: bold;
        }

        .btn {
            display: block;
            padding: 14px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 12px;
            font-weight: bold;
        }

        .home {
            background: #492406;
            color: white;
        }

        .history {
            background: #492406;
            color: white;
        }

        .btn:hover {
            opacity: 0.85;
        }
    </style>
</head>

<body>

<div class="success-box">

    <div class="tick">&#10003;</div>

    <h1>Payment Successful!</h1>

    <p class="message">
        Your payment has been completed successfully.
        Thank you for choosing WHEELix!
    </p>

    <div class="details">

        <div>
            <b>Booking ID:</b>
            <?php echo htmlspecialchars((string)$booking['id'], ENT_QUOTES, 'UTF-8'); ?>
        </div>

        <div>
            <b>Payment ID:</b>
            <?php echo htmlspecialchars($booking['payment_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
        </div>

        <div>
            <b>Payment Status:</b>
            <span class="status">Success</span>
        </div>

    </div>

    <a href="dashboard.php" class="btn home">
        Go to Home
    </a>

    <a href="booking_history.php" class="btn history">
        View Booking History
    </a>

</div>

</body>
</html>
