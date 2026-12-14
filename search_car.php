
<?php
require_once __DIR__ . "/db.php";
$message = "";
$result = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $location = trim($_POST['location'] ?? '');
    $pickup = trim($_POST['pickup_date'] ?? '');
    $return = trim($_POST['return_date'] ?? '');
    // Validate location
    if ($location === '' || strlen($location) > 100) {
        $message = "Please enter a valid location.";
    } else {
        // Validate dates
        $pickupDate = DateTimeImmutable::createFromFormat('!Y-m-d', $pickup);
        $returnDate = DateTimeImmutable::createFromFormat('!Y-m-d', $return);
        if (
            !$pickupDate || !$returnDate ||
            $pickupDate->format('Y-m-d') !== $pickup ||
            $returnDate->format('Y-m-d') !== $return
        ) {
            $message = "Please select valid pickup and return dates.";
        } elseif ($pickupDate < new DateTimeImmutable('today')) {
            $message = "Pickup date cannot be in the past.";
        } elseif ($returnDate <= $pickupDate) {
            $message = "Return date must be after pickup date.";
        } else {
            // Secure search using prepared statement
            $searchLocation = "%" . $location . "%";
            $stmt = $conn->prepare(
                "SELECT id, car_name, brand, price_per_day, location, status
                 FROM cars
                 WHERE location LIKE ?
                 AND status = 'Available'
                 ORDER BY id DESC"
            );
            if (!$stmt) {
                error_log("Car search error: " . $conn->error);
                $message = "Unable to search cars. Please try again.";
            } else {
                $stmt->bind_param("s", $searchLocation);
                if ($stmt->execute()) {
                    $result = $stmt->get_result();
                } else {
                    error_log("Car search execution error: " . $stmt->error);
                    $message = "Unable to search cars. Please try again.";
                }
            }
        }
    }
} else {
    $message = "Please search for cars using the search form.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Cars | WHEELix</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f8f8f8;
    margin: 0;
    padding: 20px;
    color: #333;
}
h2 {
    text-align: center;
    color: #70452c;
}
.car-box {
    width: 300px;
    max-width: 100%;
    padding: 20px;
    margin: 20px auto;
    background: white;
    box-shadow: 0 0 10px #ccc;
    border-radius: 10px;
}
button {
    background: #f58220;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #df6e10;
}
.message {
    text-align: center;
    color: #b33;
    margin: 25px;
}
a {
    text-decoration: none;
}
</style>
</head>
<body>
<h2>Available Cars</h2>
<?php if ($message !== '') { ?>
    <p class="message">
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </p>
    <p style="text-align:center;">
        <a href="index.php">Back to Home</a>
    </p>
<?php } elseif ($result && $result->num_rows > 0) { ?>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="car-box">
            <h3>
                <?php echo htmlspecialchars($row['car_name'], ENT_QUOTES, 'UTF-8'); ?>
            </h3>
            <p>
                Brand:
                <?php echo htmlspecialchars($row['brand'], ENT_QUOTES, 'UTF-8'); ?>
            </p>
            <p>
                Price:
                ₹<?php echo number_format((float)$row['price_per_day'], 2); ?>/day
            </p>
            <p>
                Location:
                <?php echo htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8'); ?>
            </p>
            <a href="book_car.php?id=<?php echo (int)$row['id']; ?>">
    <button type="button">Rent Now</button>
</a>
        </div>
    <?php } ?>
<?php } elseif ($result) { ?>
    <p class="message">No cars available at this location.</p>
    <p style="text-align:center;">
        <a href="index.php">Search Again</a>
    </p>
<?php } ?>
</body>
</html>
<?php
if (isset($stmt) && $stmt instanceof mysqli_stmt) {
    $stmt->close();
}
?>
