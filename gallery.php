<?php
session_start();
require_once 'user_store.php';

// Require login to view full gallery
if (!isset($_SESSION['user'])) {
    header('Location: landing.php');
    exit;
}

$userEmail = $_SESSION['user'];
$user = getUserByEmail($userEmail);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Ephraim Munene</title>
    <link rel="stylesheet" href="styling.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <nav class="nav">
            <div class="logo">
                <h1>EM</h1>
            </div>
            <ul class="nav-links">
                <li><a href="gallery.php" class="nav-link">Gallery</a></li>
                <li><a href="#supplies" class="nav-link">Art Supplies</a></li>
                <li><a href="#contact" class="nav-link">Contact</a></li>
                <li><a href="dashboard.php" class="nav-link">Dashboard</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Le Beau</h1>
            <p class="hero-subtitle">Student & Artist</p>
            <p class="hero-description">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</p>
            <a href="#gallery" class="cta-button">View Latest Art Works</a>
        </div>
    </section>

    <!-- Gallery Section -->
    <main>
        <section id="gallery" class="gallery">
            <div class="container">
                <h2 class="section-title">Gallery</h2>
                <div class="gallery-grid">
                    <div class="gallery-item">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRLEcCaHpITnl5DUQkWhgRDooXxRRA8nsarzA&s" alt="Abstract landscape painting">
                        <div class="overlay">
                            <span class="view-btn">View</span>
                        </div>
                    </div>
                    <div class="gallery-item">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNB9t2Hum8MZG78CpcM5WoYvkMwxA4Qnfe9w&s" alt="Portrait study">
                        <div class="overlay">
                            <span class="view-btn">View</span>
                        </div>
                    </div>
                    <div class="gallery-item">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBho-Flq85G698OH1FUepJ5xRTSgDRABWR_Q&s" alt="Still life composition">
                        <div class="overlay">
                            <span class="view-btn">View</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Art Supplies Section -->
        <section id="supplies" class="supplies">
            <div class="container">
                <h2 class="section-title">Art Supplies</h2>
                <p class="section-subtitle">My recommended essentials for creating magic on canvas</p>
                <div class="supplies-grid">
                    <div class="supply-card">
                        <div class="supply-icon">🖌️</div>
                        <h3>Acrylic Paints</h3>
                        <p>Amsterdam or Daler Rowney - vibrant colors with excellent blending</p>
                    </div>
                    <div class="supply-card">
                        <div class="supply-icon">✏️</div>
                        <h3>Graphite Pencils</h3>
                        <p>Faber-Castell 2B-8B range for detailed sketching</p>
                    </div>
                    <div class="supply-card">
                        <div class="supply-icon">🖼️</div>
                        <h3>Canvas Boards</h3>
                        <p>Pre-stretched 16x20" from local suppliers</p>
                    </div>
                    <div class="supply-card">
                        <div class="supply-icon">🎨</div>
                        <h3>Brushes</h3>
                        <p>Synthetic rounds and flats (sizes 2-12)</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact">
            <div class="container">
                <h2 class="section-title">Let's Connect</h2>
                <div class="contact-content">
                    <div class="contact-card">
                        <div class="contact-item">
                            <h3>Email</h3>
                            <a href="mailto:ephraimmunene17@gmail.com">ephraimmunene17@gmail.com</a>
                        </div>
                        <div class="contact-item">
                            <h3>Social</h3>
                            <div class="social-links">
                                <a href="https://www.instagram.com" target="_blank" rel="noopener">📷</a>
                                <a href="https://www.linkedin.com" target="_blank" rel="noopener">💼</a>
                                <a href="https://www.behance.net" target="_blank" rel="noopener">🎨</a>
                                <a href="https://www.github.com" target="_blank" rel="noopener">💻</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Ephraim Munene. Made with ❤️ in Nairobi.</p>
        </div>
    </footer>

    <script>
        const hamburger = document.querySelector('.hamburger');
        const navLinks = document.querySelector('.nav-links');
        
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
        });
    </script>
</body>
</html>
