<?php
session_start();
require_once 'user_store.php';

$error = '';
$success = '';

if (isset($_SESSION['user'])) {
    header('Location: gallery.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $result = createUser($name, $email, $password);
        if ($result['success']) {
            $success = 'Account created successfully! <a href="login.php" style="color: #e07a5f; font-weight: 600;">Login here</a>';
        } else {
            $error = $result['error'] ?? 'Error creating account.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Ephraim Munene</title>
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
                <h2>Create Account</h2>
                <p class="login-intro">Join our community of artists and collectors.</p>

                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="success-message">
                        <?php echo $success; ?>
                    </div>
                <?php else: ?>
                    <form action="registration.php" method="post" class="login-form">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="Your name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="you@example.com" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="At least 6 characters" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat password" required>
                        </div>
                        <button type="submit" class="submit-button">Create Account</button>
                    </form>
                    <p style="text-align: center; margin-top: 1.5rem; color: #666;">
                        Already have an account? <a href="login.php" style="color: #e07a5f; font-weight: 600;">Login here</a>
                    </p>
                <?php endif; ?>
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
