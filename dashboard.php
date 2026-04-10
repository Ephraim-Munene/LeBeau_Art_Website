<?php
session_start();
require_once 'user_store.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$userEmail = $_SESSION['user'];
$user = getUserByEmail($userEmail);

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Ephraim Munene</title>
    <link rel="stylesheet" href="styling.css">
</head>
<body>
    <header class="header">
        <nav class="nav">
            <div class="logo"><h1>EM</h1></div>
            <ul class="nav-links">
                <li><a href="gallery.php" class="nav-link">Gallery</a></li>
                <li><a href="dashboard.php" class="nav-link">Dashboard</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </nav>
    </header>

    <section class="login-page">
        <div class="container">
            <div class="login-card">
                <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
                <p id="dashboard-clock" class="login-intro">Loading current time...</p>
                <p class="login-intro">You are successfully logged in.</p>

                <div class="dashboard-content">
                    <div class="dashboard-item">
                        <h3>👤 Profile Information</h3>
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                        <p><strong>Member Since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                    </div>

                    <div class="dashboard-item">
                        <h3>🎨 Your Gallery</h3>
                        <p>Manage your artwork, uploads, and portfolio settings here.</p>
                        <a href="index.html#gallery" class="dashboard-link">View Gallery</a>
                    </div>

                    <div class="dashboard-item">
                        <h3>⚙️ Settings</h3>
                        <p>Update your profile information and preferences.</p>
                        <a href="#" class="dashboard-link" style="opacity: 0.5; cursor: not-allowed;">Coming Soon</a>
                    </div>
                </div>

                <div id="dashboard-message" class="dashboard-message" style="margin-top: 1.5rem; font-weight: 600; color: #333; text-align: center;">Click a card to see a message.</div>

                <div style="margin-top: 3rem; text-align: center;">
                    <a href="logout.php" class="submit-button" style="display: inline-block; text-decoration: none;">Logout</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Ephraim Munene. Made with ❤️ in Nairobi.</p>
        </div>
    </footer>
    <script src="dashboard.js"></script>
</body>
</html>
