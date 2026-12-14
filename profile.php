
<?php
session_start();
include "db.php";

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$message = "";

// Update profile
if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if ($name === "" || $email === "") {
        $message = "Name and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email.";
    } else {
        $update = mysqli_prepare(
            $conn,
            "UPDATE users SET name=?, email=?, phone=? WHERE id=?"
        );

        mysqli_stmt_bind_param(
            $update,
            "sssi",
            $name,
            $email,
            $phone,
            $user_id
        );

        if (mysqli_stmt_execute($update)) {
            $message = "Profile updated successfully!";
        } else {
            $message = "Unable to update profile.";
        }
    }
}

// Fetch user details
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM users WHERE id=?"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile | WHEELix</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f5f6fa;
    color: #333;
}

.sidebar {
    width: 250px;
    height: 100vh;
    background: white;
    position: fixed;
    padding: 30px 20px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.05);
}

.logo {
    color: #8b5738;
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 45px;
}

.sidebar a {
    display: block;
    text-decoration: none;
    color: #555;
    padding: 15px;
    margin-bottom: 10px;
    border-radius: 8px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #f2e4d3;
    color: #8b5738;
}

.main {
    margin-left: 250px;
    padding: 40px;
}

.heading {
    margin-bottom: 30px;
}

.heading h1 {
    font-size: 28px;
    margin-bottom: 8px;
}

.profile-card {
    background: white;
    padding: 35px;
    border-radius: 15px;
    max-width: 750px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}

.avatar {
    width: 85px;
    height: 85px;
    border-radius: 50%;
    background: #fff0e3;
    color: #f58220;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 35px;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 9px;
    font-weight: bold;
}

.form-group input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 7px;
    outline: none;
    font-size: 15px;
}

.form-group input:focus {
    border-color: #f58220;
}

button {
    background: #f58220;
    color: white;
    border: none;
    padding: 14px 25px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 15px;
}

button:hover {
    background: #df6e10;
}

.message {
    margin-bottom: 20px;
    color: #198754;
    font-weight: bold;
}

@media(max-width:768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }
}

</style>
</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <div class="logo">WHEELix.</div>

    <a href="dashboard.php">🏠 Dashboard</a>

    <a href="profile.php" class="active">👤 My Profile</a>

    <a href="cars.php">🚗 Available Cars</a>

    <a href="booking_history.php">📋 My Bookings</a>

    <a href="logout.php" style="color:red;">🚪 Logout</a>

</div>

<!-- Main Content -->

<div class="main">

    <div class="heading">
        <h1>My Profile</h1>
        <p>Manage your personal information.</p>
    </div>

    <div class="profile-card">

        <div class="avatar">👤</div>

        <h2>
            <?php echo htmlspecialchars($user['name']); ?>
        </h2>

        <p style="color:#888; margin:8px 0 25px;">
            Customer Account
        </p>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Full Name</label>

                <input type="text"
                       name="name"
                       value="<?php echo htmlspecialchars($user['name']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Email Address</label>

                <input type="email"
                       name="email"
                       value="<?php echo htmlspecialchars($user['email']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>

                <input type="text"
                       name="phone"
                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
            </div>

            <button type="submit" name="update">
                Update Profile
            </button>

        </form>

    </div>

</div>

</body>
</html>
