<?php
session_start();
require_once 'user_store.php';

$error = '';
$email = '';
$loggedOut = isset($_GET['logged_out']);

if (isset($_SESSION['user'])) {
    header('Location: gallery.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $user = getUserByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $email;
            $_SESSION['user_name'] = $user['name'];
            header('Location: gallery.php');
            exit;
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Ephraim Munene</title>
    <link rel="stylesheet" href="styling.css">
</head>
<body>
    <header class="header">
        <nav class="nav">
            <div class="logo"><h1>EM</h1></div>
            <ul class="nav-links">
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="login.php" class="nav-link">Login</a></li>
                <li><a href="registration.php" class="nav-link">Register</a></li>
            </ul>
        </nav>
    </header>

    <section class="login-page">
        <div class="container">
            <div class="login-card">
                <h2>Member Login</h2>
                <p class="login-intro">Sign in to manage your artist profile and access exclusive content.</p>

                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($loggedOut): ?>
                    <div class="success-message">
                        You have been logged out successfully.
                    </div>
                <?php endif; ?>

                <form action="login.php" method="post" class="login-form">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="you@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="submit-button">Login</button>
                </form>
                <p style="text-align: center; margin-top: 1.5rem; color: #666;">
                    Don't have an account? <a href="registration.php" style="color: #e07a5f; font-weight: 600;">Register here</a>
                </p>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Ephraim Munene. Made with ❤️ in Nairobi.</p>
        </div>
    </footer>
</body>
</html>
