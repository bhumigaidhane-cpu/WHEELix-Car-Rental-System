
<?php
include "db.php";
function getCarImage($carName, $brand) {

    $carName = strtolower(trim($carName));
    $brand = strtolower(trim($brand));

    // Maruti Suzuki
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

   // Honda cars
   if (strpos($carName, 'honda city') !== false) {
    return 'images/hondaa.jpeg';
    }
    elseif (strpos($carName, 'honda amaze') !== false) {
    return 'images/honda amaze.jpeg';
    }

   // Tata cars
    elseif (strpos($carName, 'nexon') !== false) {
    return 'images/tata nexo.jpeg';
    }
    elseif (strpos($carName, 'tata punch') !== false) {
    return 'images/tata punch.jpeg';
    }
    // Toyota cars
    elseif (strpos($carName, 'innova crysta') !== false) {
    return 'images/toyota.jpeg';
    }
    elseif (strpos($carName, 'fortuner') !== false) {
    return 'images/fortuner.jpeg';
    }
    // Jeep
    elseif (strpos($brand, 'jeep') !== false) {
        return 'images/jeep.jpeg';
    }

    // Mahindra
    elseif (strpos($brand, 'mahindra') !== false) {
        return 'images/mahindra.jpeg';
    }
    // hyundai
    elseif (strpos($brand, 'hyundai') !== false) {
        return 'images/hyundai20.jpeg';
    }
    //kia seltos
    elseif (strpos($brand, 'kia') !== false) {
        return 'images/kia.jpeg';
    }
    return 'images/jeep.png';
}

$sql = "SELECT * FROM cars";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Available Cars | WHEELix</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f8f8f8;
    color: #333;
}

/* Navbar */
.navbar {
    background: white;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
}

.logo {
    font-size: 27px;
    font-weight: bold;
    color: #f47721;
}

.navbar a {
    text-decoration: none;
    color: #333;
    margin-left: 25px;
    font-size: 20px;
}

.navbar a:hover {
    color: #f47721;
}

/* Heading */
.heading {
    text-align: center;
    padding: 45px 20px 30px;
}

.heading h1 {
    font-size: 32px;
    margin-bottom: 10px;
    color: #222;
}

.heading p {
    color: #777;
    font-size: 15px;
}

/* Container */
.container {
    width: 86%;
    margin: auto;
    padding: 15px 0 60px;
}

/* Car Grid */
.car-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

/* Car Card */
.car {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #eee;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    transition: 0.3s;
}

.car:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

.car-image {
    height: 175px;
    background: #fff0e5;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #f47721;
    font-size: 17px;
    font-weight: bold;
}

.car-content {
    padding: 20px;
}

.car-content h3 {
    font-size: 21px;
    margin-bottom: 7px;
    color: #222;
}

.brand {
    color: #888;
    font-size: 14px;
    margin-bottom: 18px;
}

.info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-top: 1px solid #eee;
    font-size: 14px;
}

.price {
    color: #f47721;
    font-size: 19px;
    font-weight: bold;
}

.status {
    color: #269b50;
    font-weight: bold;
}

.unavailable {
    color: #d94343;
}

/* Button */
.rent-btn {
    display: block;
    text-align: center;
    background: #f47721;
    color: white;
    padding: 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 15px;
    font-weight: bold;
    margin-top: 15px;
    transition: 0.3s;
}

.rent-btn:hover {
    background: #d95e0c;
}

.disabled-btn {
    background: #aaa;
    cursor: not-allowed;
}

.disabled-btn:hover {
    background: #aaa;
}

/* Empty */
.no-cars {
    text-align: center;
    padding: 40px;
    background: white;
    border-radius: 10px;
}

/* Footer */
footer {
    background: #222;
    color: white;
    text-align: center;
    padding: 20px;
    font-size: 13px;
}

/* Responsive */
@media(max-width: 900px) {
    .car-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .car-grid {
        grid-template-columns: 1fr;
    }

    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .navbar a {
        margin: 0 7px;
    }

    .container {
        width: 90%;
    }
}
</style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">WHEELix.</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="cars.php">Available Cars</a>
        <a href="booking_history.php">My Bookings</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<!-- Heading -->
<div class="heading">
    <h1>Available Cars</h1>
    <p>Choose your perfect ride and enjoy your journey.</p>
</div>

<!-- Cars -->
<div class="container">

<div class="car-grid">

<?php
if ($result && mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        $available = strtolower(trim($row['status'])) == 'available';
?>

    <div class="car">

       <div class="car-image">
    <img src="<?php echo htmlspecialchars(getCarImage($row['car_name'], $row['brand'])); ?>"
         alt="<?php echo htmlspecialchars($row['car_name']); ?>"
         style="width:100%; height:175px; object-fit:cover;">
</div>

        <div class="car-content">

            <h3>
                <?php echo htmlspecialchars($row['car_name']); ?>
            </h3>

            <p class="brand">
                <?php echo htmlspecialchars($row['brand']); ?>
            </p>

            <div class="info">
                <span>Price / Day</span>
                <strong class="price">
                    ₹<?php echo htmlspecialchars($row['price_per_day']); ?>
                </strong>
            </div>

            <div class="info">
                <span>Status</span>
                <span class="<?php echo $available ? 'status' : 'unavailable'; ?>">
                    <?php echo htmlspecialchars($row['status']); ?>
                </span>
            </div>

            <?php if ($available) { ?>

                <a class="rent-btn"
                   href="book_car.php?id=<?php echo (int)$row['id']; ?>">
                   Rent Now →
                </a>

            <?php } else { ?>

                <span class="rent-btn disabled-btn">
                    Not Available
                </span>

            <?php } ?>

        </div>
    </div>

<?php
    }

} else {
?>

    <div class="no-cars">
        <h3>No Cars Available!</h3>
        <p>Please check again later.</p>
    </div>

<?php } ?>

</div>
</div>

<footer>
    © 2026 WHEELix. All Rights Reserved.
</footer>

</body>
</html>
