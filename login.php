<?php
session_start();
include '../config.php';

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];

    // Admin credentials (for demo; in production, use DB)
    $admin_username = 'admin';
    $admin_password_hash = password_hash('123456', PASSWORD_DEFAULT);

    if ($username === $admin_username && password_verify($password, $admin_password_hash)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - My Portfolio</title>
    <link rel="stylesheet" href="../css.style/style-login.css">
</head>
<body>
    <section class="login-section">
        <div class="login-box">
            <h1>Admin Login</h1>

            <?php if (!empty($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" class="btn">Login</button>
            </form>

            <div class="login-info">
                <p><small>Default: admin / 123456</small></p>
                <a href="../index.php" class="back-link"> Back to Home</a>
            </div>
        </div>
    </section>
</body>
</html>
