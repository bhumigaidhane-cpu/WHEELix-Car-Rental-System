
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
// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$message = "";
if (isset($_POST['register'])) {
    // Check CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $message = "Invalid request. Please try again.";
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        if ($name === '' || $email === '' || $password === '') {
            $message = "Please fill all required fields.";
        } elseif (strlen($name) > 100) {
            $message = "Name is too long.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Please enter a valid email address.";
        } elseif (strlen($email) > 255) {
            $message = "Email address is too long.";
        } elseif ($password !== $confirm_password) {
            $message = "Passwords do not match!";
        } elseif (strlen($password) < 8) {
            $message = "Password must contain at least 8 characters!";
        } else {
            // Check duplicate email
            $stmt = $conn->prepare(
                "SELECT id FROM users WHERE email = ?"
            );
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $check = $stmt->get_result();
            if ($check->num_rows > 0) {
                $message = "Email already exists!";
            } else {
                // Hash password
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );
                // Insert new user
                $insert = $conn->prepare(
                    "INSERT INTO users (name, email, password)
                     VALUES (?, ?, ?)"
                );
                $insert->bind_param(
                    "sss",
                    $name,
                    $email,
                    $hashed_password
                );
                if ($insert->execute()) {
                    $new_user_id = $conn->insert_id;
                    // Regenerate session ID
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $new_user_id;
                    // Generate new CSRF token
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    echo "<script>
                        alert('Registration successful!');
                        window.location.href='dashboard.php';
                    </script>";
                    $insert->close();
                    $stmt->close();
                    exit();
                } else {

                    $message = "Registration failed. Please try again.";
                }
                $insert->close();
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body{
            margin:0;
            padding:0;
            font-family:Arial, sans-serif;
            background:#f5f5f5;
        }
        .register-box{
            width:350px;
            margin:70px auto;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 5px 20px #ccc;
        }
        h2{
            text-align:center;
            color:#ff6600;
            margin-bottom:25px;
        }
        input{
            width:100%;
            padding:12px;
            margin:10px 0;
            border:1px solid #ddd;
            border-radius:8px;
            font-size:15px;
            box-sizing:border-box;
        }
        input:focus{
            border-color:#ff6600;
            outline:none;
        }
        button{
            width:100%;
            padding:12px;
            background:#ff6600;
            color:white;
            border:none;
            border-radius:8px;
            font-size:17px;
            cursor:pointer;
        }
        button:hover{
            background:#e65c00;
        }
        p{
            text-align:center;
            margin-top:20px;
        }
        a{
            color:#ff6600;
            text-decoration:none;
            font-weight:bold;
        }
        .message{
            text-align:center;
            color:red;
            margin-bottom:15px;
        }
    </style>
</head>
<body>
<div class="register-box">
    <h2>Create Account</h2>
    <?php if ($message !== "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php } ?>
    <form action="register.php" method="POST">
        <input type="hidden"
               name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
        <input type="text"
               name="name"
               placeholder="Full Name"
               maxlength="100"
               required>
        <input type="email"
               name="email"
               placeholder="Email Address"
               maxlength="255"
               required>
        <input type="password"
               name="password"
               placeholder="Password"
               minlength="8"
               required>
        <input type="password"
               name="confirm_password"
               placeholder="Confirm Password"
               minlength="8"
               required>
        <button type="submit" name="register">
            Register
        </button>
    </form>
    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>
</div>
</body>
</html>
