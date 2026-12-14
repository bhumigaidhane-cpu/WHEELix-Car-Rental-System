
<?php
// Session security settings
ini_set('session.use_strict_mode', 1);
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);
session_start();
include "db.php";
// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";
// Login process
if (isset($_POST['login'])) {
    // Verify CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $message = "Invalid request. Please refresh the page and try again.";
    } else {
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $stmt = $conn->prepare(
            "SELECT id, password FROM users WHERE email = ?"
        );
        if (!$stmt) {
            error_log("Login query failed: " . $conn->error);
            $message = "Something went wrong. Please try again.";
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            if ($user) {
                $storedPassword = $user['password'];
                // Verify password
                $passwordCorrect = password_verify(
                    $password,
                    $storedPassword
                );
                // Migrate old plain-text password if necessary
                if (
                    !$passwordCorrect &&
                    hash_equals($storedPassword, $password)
                ) {
                    $passwordCorrect = true;
                }
                if ($passwordCorrect) {
                    // Create a new password hash if required
                    if (
                        !password_get_info($storedPassword)['algo'] ||
                        password_needs_rehash(
                            $storedPassword,
                            PASSWORD_DEFAULT
                        )
                    ) {
                        $newHash = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );
                        $update = $conn->prepare(
                            "UPDATE users SET password = ? WHERE id = ?"
                        );
                        if ($update) {
                            $update->bind_param(
                                "si",
                                $newHash,
                                $user['id']
                            );
                            $update->execute();
                            $update->close();
                        }
                    }
                    // Regenerate session ID
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int)$user['id'];
                    // Refresh CSRF token
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    // Redirect after login if required
                    if (isset($_SESSION['redirect_after_login'])) {
                        $redirect = $_SESSION['redirect_after_login'];
                        unset($_SESSION['redirect_after_login']);
                        if (
                            is_string($redirect) &&
                            $redirect !== '' &&
                            strpos($redirect, '://') === false &&
                            strpos($redirect, '//') !== 0 &&
                            strpos($redirect, '\\') === false &&
                            strpos($redirect, '..') === false &&
                            !preg_match('/[\r\n]/', $redirect)
                        ) {
                            header("Location: " . $redirect);
                            exit();
                        }
                    }
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $message = "Invalid email or password.";
                }
            } else {
                $message = "Invalid email or password.";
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
    <title>WHEELix | User Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fff7f0;
            padding: 20px;
        }

        .login-box {
            width: 380px;
            max-width: 100%;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.12);
        }

        .login-box h2 {
            text-align: center;
            color: #ff6600;
            margin-bottom: 10px;
            font-size: 30px;
        }

        .login-box p {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        .input-box {
            margin-bottom: 20px;
        }

        .input-box label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        .input-box input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
        }

        .input-box input:focus {
            border-color: #ff6600;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #ff6600;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #e65c00;
        }

        .forgot {
            text-align: right;
            margin: 10px 0;
        }

        .forgot a {
            color: #ff6600;
            text-decoration: none;
        }

        .register {
            text-align: center;
            margin-top: 20px;
            color: #555;
        }

        .register a {
            color: #ff6600;
            text-decoration: none;
            font-weight: bold;
        }

        .icon {
            text-align: center;
            font-size: 50px;
            margin-bottom: 15px;
        }

        .message {
            background: #ffe8e8;
            color: #b52b2b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="login-box">
    <div class="icon">🚗</div>
    <h2>Welcome Back</h2>
    <p>Login to continue your journey</p>
    <?php if ($message != "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>
    <form action="login.php" method="POST">
        <input type="hidden" name="csrf_token"
        value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        <div class="input-box">
            <label>Email</label>
            <input type="email"
                   name="email"
                   placeholder="Enter your email"
                   required>
        </div>
        <div class="input-box">
            <label>Password</label>
            <input type="password"
                   name="password"
                   placeholder="Enter your password"
                   required>
        </div>
        <div class="forgot">
            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" name="login">
            Login
        </button>
    </form>
    <div class="register">
       Don't have an account?

        <a href="register.php">Register Now</a>
    </div>
</div>
</body>
</html>
