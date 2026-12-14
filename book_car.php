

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

// Car image function
function getCarImage($carName, $brand) {

    $carName = strtolower(trim($carName));
    $brand = strtolower(trim($brand));

    if (strpos($carName, 'swift') !== false) {
        return 'images/swift.jpeg';
    }
    elseif (strpos($carName, 'wagon r') !== false) {
        return 'images/wagon r.jpeg';
    }
    elseif (strpos($carName, 'baleno') !== false) {
        return 'images/baleno.jpeg';
    }
    elseif (strpos($carName, 'dzire') !== false) {
        return 'images/dzire.jpeg';
    }
    elseif (strpos($carName, 'honda city') !== false) {
        return 'images/hondaa.jpeg';
    }
    elseif (strpos($carName, 'honda amaze') !== false) {
        return 'images/honda amaze.jpeg';
    }
    elseif (strpos($carName, 'nexon') !== false) {
        return 'images/tata nexo.jpeg';
    }
    elseif (strpos($carName, 'tata punch') !== false) {
        return 'images/tata punch.jpeg';
    }
    elseif (strpos($carName, 'innova crysta') !== false) {
        return 'images/toyota.jpeg';
    }
    elseif (strpos($carName, 'fortuner') !== false) {
        return 'images/fortuner.jpeg';
    }
    elseif (strpos($brand, 'jeep') !== false) {
        return 'images/jeep.jpeg';
    }
    elseif (strpos($brand, 'mahindra') !== false) {
        return 'images/mahindra.jpeg';
    }
    elseif (strpos($brand, 'hyundai') !== false) {
        return 'images/hyundai20.jpeg';
    }
    elseif (strpos($brand, 'kia') !== false) {
        return 'images/kia.jpeg';
    }

    return 'images/jeep.png';
}

// Check customer login
if (!isset($_SESSION['user_id'])) {
    if (isset($_GET['id']) && ctype_digit((string)$_GET['id']) && (int)$_GET['id'] > 0) {
        $_SESSION['redirect_after_login'] = "book_car.php?id=" . (int)$_GET['id'];
    }
    header("Location: login.php");
    exit();
}
// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
// Check car ID
if (!isset($_GET['id']) || !is_numeric($_GET['id']) || (int)$_GET['id'] <= 0) {
    die("Invalid Car ID. Please select a car first.");
}
$car_id = (int)$_GET['id'];
$user_id = (int)$_SESSION['user_id'];
// Fetch car details
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM cars WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $car_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$car = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$car) {
    die("Car not found!");
}

$message = "";

// Booking process
if (isset($_POST['book'])) {

    // Verify CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $message = "Invalid request. Please refresh the page and try again.";

    } else {

        $pickup_date = trim($_POST['pickup_date'] ?? '');
        $return_date = trim($_POST['return_date'] ?? '');

        // Strict date validation
        $pickup = DateTimeImmutable::createFromFormat('!Y-m-d', $pickup_date);
        $return = DateTimeImmutable::createFromFormat('!Y-m-d', $return_date);

        if (
            !$pickup || !$return ||
            $pickup->format('Y-m-d') !== $pickup_date ||
            $return->format('Y-m-d') !== $return_date
        ) {
            $message = "Please select valid dates.";

        }
        elseif ($pickup < new DateTimeImmutable('today')) {

            $message = "Pickup date cannot be in the past.";

        }
        elseif ($return <= $pickup) {

            $message = "Return date must be after pickup date.";

        }
        elseif (strtolower(trim($car['status'])) != 'available') {

            $message = "Sorry, this car is not available.";

        }
        else {

            // Check existing paid or approved bookings
            $check = mysqli_prepare(
                $conn,
                "SELECT id FROM bookings
                 WHERE car_id = ?
                 AND pickup_date < ?
                 AND return_date > ?
                 AND (
                     LOWER(TRIM(status)) = 'approved'
                     OR (
                         LOWER(TRIM(status)) = 'pending'
                         AND LOWER(TRIM(payment_status)) = 'success'
                     )
                 )
                 LIMIT 1"
            );

            mysqli_stmt_bind_param(
                $check,
                "iss",
                $car_id,
                $return_date,
                $pickup_date
            );

            mysqli_stmt_execute($check);
            $check_result = mysqli_stmt_get_result($check);

            if (mysqli_num_rows($check_result) > 0) {

                $message = "Sorry! This car is already booked for these dates. Please select different dates.";

            } else {

                // Calculate rental days
                $days = $pickup->diff($return)->days;
                // Calculate total amount using database price
                $price = (float)$car['price_per_day'];
                $total = $days * $price;
                // Insert booking
                $insert = mysqli_prepare(
                    $conn,
                    "INSERT INTO bookings
                    (user_id, car_id, pickup_date, return_date, total_amount)
                    VALUES (?, ?, ?, ?, ?)"
                );
                mysqli_stmt_bind_param(
                    $insert,
                    "iissd",
                    $user_id,
                    $car_id,
                    $pickup_date,
                    $return_date,
                    $total
                );
                if (mysqli_stmt_execute($insert)) {
                    $booking_id = mysqli_insert_id($conn);
                    mysqli_stmt_close($insert);
                    mysqli_stmt_close($check);
                    header("Location: payment.php?booking_id=" . $booking_id);
                    exit();
                } else {
                    error_log("Booking insert failed: " . mysqli_stmt_error($insert));
                    $message = "Booking failed. Please try again.";
                }
                mysqli_stmt_close($insert);
            }
            mysqli_stmt_close($check);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Your Car | WHEELix</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    color: #333;
}

/* Navbar */

.navbar {
    width: 100%;
    padding: 20px 7%;
    background: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
}

.logo {
    font-size: 27px;
    font-weight: bold;
    color: #f07824;
}

.navbar a {
    text-decoration: none;
    color: #333;
    font-weight: bold;
}

/* Main container */

.container {
    max-width: 1050px;
    margin: 50px auto;
    padding: 20px;
}

.page-title {
    text-align: center;
    margin-bottom: 30px;
}

.page-title h1 {
    font-size: 32px;
    margin-bottom: 10px;
}

.page-title span {
    color: #f07824;
}

/* Booking card */

.booking-card {
    display: flex;
    flex-wrap: wrap;
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

/* Car details */

.car-info {
    flex: 1;
    min-width: 300px;
    padding: 35px;
    background: #fff0e5;
}

.car-image {
    width: 100%;
    height: 240px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.car-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.car-info h2 {
    color: #e87524;
    font-size: 27px;
    margin: 20px 0;
}

.car-info p {
    margin: 15px 0;
    font-size: 16px;
}

.price {
    font-size: 23px;
    color: #e87524;
    font-weight: bold;
}

/* Form */

.booking-form {
    flex: 1;
    min-width: 300px;
    padding: 35px;
}

.booking-form h2 {
    font-size: 25px;
    margin-bottom: 10px;
}

.booking-form .subtitle {
    color: #777;
    margin-bottom: 25px;
}

.booking-form label {
    display: block;
    margin: 18px 0 8px;
    font-weight: bold;
}

.booking-form input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 7px;
    font-size: 15px;
    outline: none;
}

.booking-form input:focus {
    border-color: #f07824;
}

.total-box {
    background: #fff0e5;
    padding: 18px;
    margin-top: 25px;
    border-radius: 8px;
}

.total-box p {
    margin-bottom: 8px;
}

.total-box h3 {
    color: #e87524;
    font-size: 23px;
}

/* Button */

.book-btn {
    width: 100%;
    padding: 15px;
    margin-top: 25px;
    background: #f07824;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.book-btn:hover {
    background: #d96012;
}

.message {
    color: red;
    background: #ffe8e8;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 15px;
}

/* Responsive */

@media(max-width: 700px) {

    .container {
        margin: 20px auto;
    }

    .booking-card {
        flex-direction: column;
    }

    .navbar {
        padding: 18px 5%;
    }

}

</style>
</head>

<body>

<!-- Navbar -->

<div class="navbar">

    <div class="logo">WHEELix.</div>

    <a href="booking_history.php">My Bookings</a>

</div>

<!-- Main Section -->

<div class="container">

    <div class="page-title">
        <h1>Book Your <span>Dream Car</span></h1>
        <p>Complete your booking details below.</p>
    </div>

    <div class="booking-card">

        <!-- Car Details -->

<div class="car-info">

    <div class="car-image">

        <img src="<?php echo htmlspecialchars(getCarImage($car['car_name'], $car['brand'])); ?>"
             alt="<?php echo htmlspecialchars($car['car_name']); ?>"
             style="width:100%; max-width:450px; height:250px; object-fit:cover; border-radius:10px;">

    </div>

    <h2><?php echo htmlspecialchars($car['car_name']); ?></h2>

    <p>
        <strong>Brand:</strong>
        <?php echo htmlspecialchars($car['brand']); ?>
    </p>

    <p>
        <strong>Status:</strong>
        <?php echo htmlspecialchars($car['status']); ?>
    </p>

    <p class="price">
        ₹<?php echo number_format($car['price_per_day'], 2); ?>
        <small>/ day</small>
    </p>

</div>

        <!-- Booking Form -->

        <div class="booking-form">

            <h2>Booking Details</h2>

            <p class="subtitle">Select your pickup and return dates.</p>

            <?php if ($message != "") { ?>

                <div class="message">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>
            <form method="POST" id="bookingForm">
                <input type="hidden"
       name="csrf_token"
       value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                <label>Pickup Date</label>
                <input type="date"
                       name="pickup_date"
                       id="pickup"
                       min="<?php echo date('Y-m-d'); ?>"
                       required>
                <label>Return Date</label>
                <input type="date"
                       name="return_date"
                       id="return"
                       min="<?php echo date('Y-m-d'); ?>"
                       required>

                <div class="total-box">

                    <p>Rental Duration: <strong id="days">0 Days</strong></p>

                    <h3>Total Amount: ₹<span id="total">0.00</span></h3>

                </div>

                <button type="submit" name="book" class="book-btn">
                    Confirm Booking
                </button>

            </form>

        </div>

    </div>

</div>

<script>

const pickup = document.getElementById("pickup");
const returnDate = document.getElementById("return");

const daysText = document.getElementById("days");
const totalText = document.getElementById("total");

const price = <?php echo (float)$car['price_per_day']; ?>;

function calculateTotal() {

    if (pickup.value) {
        returnDate.min = pickup.value;
    }

    if (pickup.value && returnDate.value) {

        const start = new Date(pickup.value + "T00:00:00");
        const end = new Date(returnDate.value + "T00:00:00");

        const days = Math.round((end - start) / 86400000);

        if (days > 0) {
            daysText.innerText = days + " Days";
            totalText.innerText = (days * price).toFixed(2);
        } else {
            daysText.innerText = "0 Days";
            totalText.innerText = "0.00";
        }

    } else {
        daysText.innerText = "0 Days";
        totalText.innerText = "0.00";
    }
}

pickup.addEventListener("change", calculateTotal);
returnDate.addEventListener("change", calculateTotal);

</script>

</body>
</html>
