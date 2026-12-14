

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

$admin_id = (int)$_SESSION['admin_id'];
$message = "";
$message_type = "";

// Create CSRF token
if (empty($_SESSION['admin_csrf_token'])) {
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
}

// Check form security token
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['admin_csrf_token'], $token)
    ) {
        die("Invalid request. Please refresh the page and try again.");
    }
}

// Update Profile
if (isset($_POST['update_profile'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (
        $name === "" ||
        strlen($name) > 100 ||
        strlen($email) > 255 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $message = "Please enter a valid name and email.";
        $message_type = "error";

    } elseif ($phone !== "" && !preg_match('/^[0-9]{10}$/', $phone)) {

        $message = "Please enter a valid 10-digit phone number.";
        $message_type = "error";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM admins WHERE email = ? AND id != ?"
        );

        if (!$check) {
            error_log("Profile email check error: " . $conn->error);
            $message = "Something went wrong. Please try again.";
            $message_type = "error";

        } else {

            $check->bind_param("si", $email, $admin_id);
            $check->execute();

            $duplicate = $check->get_result()->num_rows;
            $check->close();

            if ($duplicate > 0) {

                $message = "This email is already registered.";
                $message_type = "error";

            } else {

                $stmt = $conn->prepare(
                    "UPDATE admins SET name = ?, email = ?, phone = ? WHERE id = ?"
                );

                if (!$stmt) {
                    error_log("Profile update error: " . $conn->error);
                    $message = "Something went wrong. Please try again.";
                    $message_type = "error";

                } else {

                    $stmt->bind_param("sssi", $name, $email, $phone, $admin_id);

                    if ($stmt->execute()) {

                        $_SESSION['admin_name'] = $name;

                        $message = "Profile updated successfully!";
                        $message_type = "success";

                    } else {

                        error_log("Profile update error: " . $stmt->error);
                        $message = "Profile update failed.";
                        $message_type = "error";
                    }

                    $stmt->close();
                }
            }
        }
    }
}

// Change Password
if (isset($_POST['change_password'])) {

    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (strlen($new_password) < 8 || strlen($new_password) > 72) {

        $message = "Password must contain 8 to 72 characters.";
        $message_type = "error";

    } elseif ($new_password !== $confirm_password) {

        $message = "Passwords do not match.";
        $message_type = "error";

    } else {

        $hashed_password = password_hash(
            $new_password,
            PASSWORD_DEFAULT
        );
        $stmt = $conn->prepare(
            "UPDATE admins SET password = ? WHERE id = ?"
        );
        if (!$stmt) {
            error_log("Password update error: " . $conn->error);
            $message = "Something went wrong. Please try again.";
            $message_type = "error";
        } else {
            $stmt->bind_param("si", $hashed_password, $admin_id);
            if ($stmt->execute() && $stmt->affected_rows > 0) {
                $message = "Password changed successfully!";
                $message_type = "success";
            } else {
                error_log("Password update error: " . $stmt->error);
                $message = "Password update failed. Please try again.";
                $message_type = "error";
            }
            $stmt->close();
        }
    }
}
// Get Admin Details
$stmt = $conn->prepare(
    "SELECT id, name, email, phone FROM admins WHERE id = ?"
);
if (!$stmt) {
    error_log("Admin details error: " . $conn->error);
    die("Something went wrong. Please try again.");
}
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$admin) {
    die("Administrator not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>WHEELix | Administrator Profile</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #fff7f0;
    color: #333;
    padding: 35px;
}

.container {
    max-width: 800px;
    margin: auto;
}

.back {
    display: inline-block;
    color: #ff6600;
    text-decoration: none;
    margin-bottom: 25px;
    font-weight: bold;
}

.back:hover {
    color: #cc5200;
}

h1 {
    margin-bottom: 8px;
}

.subtitle {
    color: #888;
    margin-bottom: 25px;
}

.profile-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    margin-bottom: 25px;
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: #fff0e6;
    color: #ff6600;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 35px;
    font-weight: bold;
}

.profile-header p {
    color: #888;
    margin-top: 6px;
}

label {
    display: block;
    margin: 18px 0 8px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 7px;
    font-size: 15px;
}

input:focus {
    outline: none;
    border-color: #ff6600;
}

button {
    background: #ff6600;
    color: white;
    border: none;
    padding: 13px 22px;
    border-radius: 7px;
    cursor: pointer;
    margin-top: 22px;
    font-weight: bold;
}

button:hover {
    background: #e65c00;
}

.message {
    padding: 14px;
    border-radius: 7px;
    margin-bottom: 20px;
}

.success {
    background: #e8f8ed;
    color: #20733a;
}

.error {
    background: #ffeaea;
    color: #b52b2b;
}

h2 {
    margin-bottom: 15px;
}

@media(max-width:600px) {
    body {
        padding: 18px;
    }

    .profile-card {
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="container">

<a href="dashboard.php" class="back">← Back to Dashboard</a>

<h1>Administrator Profile</h1>
<p class="subtitle">Manage your WHEELix administrator account.</p>

<?php if ($message != "") { ?>
<div class="message <?php echo $message_type; ?>">
    <?php echo htmlspecialchars($message); ?>
</div>
<?php } ?>

<div class="profile-card">

    <div class="profile-header">

        <div class="avatar">
            <?php echo strtoupper(substr($admin['name'], 0, 1)); ?>
        </div>

        <div>
            <h2><?php echo htmlspecialchars($admin['name']); ?></h2>
            <p>WHEELix Administrator</p>
        </div>

    </div>

    <form method="POST">
        
        <input type="hidden" name="csrf_token"
value="<?php echo htmlspecialchars($_SESSION['admin_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

        <label>Full Name</label>
        <input type="text" name="name"
        value="<?php echo htmlspecialchars($admin['name']); ?>"
        required>

        <label>Email Address</label>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($admin['email']); ?>"
        required>

        <label>Phone Number</label>
        <input type="text" name="phone"
        value="<?php echo htmlspecialchars($admin['phone'] ?? ''); ?>"
        maxlength="10" pattern="[0-9]{10}"
        placeholder="Enter 10-digit phone number">

        <button type="submit" name="update_profile">
            Update Profile
        </button>

    </form>

</div>

<div class="profile-card">

    <h2>Change Password</h2>

    <form method="POST">

        <label>New Password</label>
        <input type="password" name="new_password"
        minlength="8" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password"
        minlength="8" required>

        <button type="submit" name="change_password">
            Change Password
        </button>

    </form>

</div>

</div>

</body>
</html>
