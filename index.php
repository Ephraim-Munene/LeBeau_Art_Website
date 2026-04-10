<?php
session_start();
require_once 'user_store.php';

$isLoggedIn = isset($_SESSION['user']);

// Redirect logged-in users directly to gallery
if ($isLoggedIn) {
    header('Location: gallery.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ephraim Munene | Student & Artist</title>
    <link rel="stylesheet" href="styling.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Great+Vibes&family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <nav class="nav">
            <div class="logo"><h1>EM</h1></div>
            <ul class="nav-links">
                <li><a href="#about" class="nav-link">About</a></li>
                <li><a href="login.php" class="nav-link">Login</a></li>
                <li><a href="registration.php" class="nav-link">Register</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Le Beau</h1>
            <p class="hero-subtitle">Student & Artist</p>
            <p class="hero-description">Creating moments that speak through color, texture, and elegant form.</p>
            <a href="registration.php" class="cta-button">Join Our Community</a>
        </div>
    </section>

    <section id="about" class="about-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-copy">
                    <span class="eyebrow">About the Artist</span>
                    <h2 class="section-title">A luxurious art story from Nairobi</h2>
                    <p class="section-subtitle">Le Beau blends refined brushwork with poetic expression for work that feels timeless, personal, and beautifully crafted.</p>
                    <p>Each piece is made with graceful lines, rich color palettes, and a sense of calm luxury. Whether you are exploring original artwork, commissioning a custom creation, or joining the artist community, the experience is designed to feel elegant and inspiring.</p>
                </div>
                <div class="about-card">
                    <div class="about-card-inner">
                        <p>Fine art with thoughtful detail, curated for collectors and art lovers.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-preview">
        <div class="container">
            <h2 class="section-title">What You'll Get</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h3>Gallery</h3>
                    <p>Explore an exclusive collection of original artworks and creative pieces.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎁</div>
                    <h3>Art Supplies Guide</h3>
                    <p>Discover recommended materials and trusted local vendors.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💬</div>
                    <h3>Direct Contact</h3>
                    <p>Connect directly with the artist for commissions and inquiries.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Member Community</h3>
                    <p>Access members-only content and exclusive updates.</p>
                </div>
            </div>

            <div class="landing-cta">
                <h2>Ready to Explore?</h2>
                <p>Create an account to unlock exclusive content and connect with the artist.</p>
                <div class="button-group">
                    <a href="registration.php" class="cta-button">Create Account</a>
                    <a href="login.php" class="cta-button secondary">Already a Member?</a>
                </div>
            </div>
        </div>
    </section>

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
