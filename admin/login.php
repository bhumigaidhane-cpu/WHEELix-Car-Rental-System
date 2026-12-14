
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

// If already logged in, open dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Create CSRF token
if (empty($_SESSION['admin_csrf_token'])) {
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['admin_csrf_token'], $csrf_token)) {

        $error = "Invalid request. Please refresh the page and try again.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address or password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, email, password FROM admins WHERE email = ?"
        );

        if (!$stmt) {
            error_log("Admin login database error: " . $conn->error);
            $error = "Something went wrong. Please try again.";
        } else {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();

            if ($admin && password_verify($password, $admin['password'])) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];

                // Refresh CSRF token
                $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));

                $stmt->close();

                header("Location: dashboard.php");
                exit();

            } else {

                $error = "Invalid email address or password.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>WHEELix | Admin Login</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: #f7f7f7;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.login-container {
    width: 100%;
    max-width: 420px;
    background: white;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
}

.logo {
    text-align: center;
    color: #ff6600;
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 12px;
}

.logo span {
    color: #333;
}

h2 {
    text-align: center;
    margin-bottom: 8px;
    color: #333;
}

.subtitle {
    text-align: center;
    color: #888;
    margin-bottom: 25px;
    font-size: 14px;
}

label {
    display: block;
    margin: 17px 0 8px;
    font-weight: bold;
    color: #444;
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
    width: 100%;
    padding: 14px;
    margin-top: 25px;
    background: #ff6600;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #e65c00;
}

.error {
    background: #ffe8e8;
    color: #c62828;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 14px;
}

.back {
    display: block;
    text-align: center;
    margin-top: 20px;
    text-decoration: none;
    color: #ff6600;
    font-size: 14px;
}
</style>
</head>

<body>

<div class="login-container">

    <div class="logo">WHEEL<span>ix</span></div>

    <h2>Administrator Login</h2>

    <p class="subtitle">
        Sign in to manage your car rental system.
    </p>

    <?php if ($error != "") { ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['admin_csrf_token']); ?>">

        <label>Email Address</label>
        <input
            type="email"
            name="email"
            placeholder="Enter administrator email"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Enter password"
            required
        >

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <a href="../index.php" class="back">
        ← Back to Website
    </a>

</div>

</body>
</html>
