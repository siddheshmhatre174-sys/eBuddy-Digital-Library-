<?php require_once __DIR__ . "/includes/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College E-Library | eBuddy</title>
    <link rel="stylesheet" href="css/homepage.css">
    <link rel="stylesheet" href="css/site-theme.css">
</head>
<body>
<?php include __DIR__ . "/includes/site-header.php"; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h2>Welcome to College E-Library</h2>
            <p>Your central portal to access previous year question papers, notes, and digital academic resources.</p>
            <div class="cta-buttons">
                <a href="#features" class="cta-btn primary-btn">Explore Features</a>
                <a href="logins.php" class="cta-btn secondary-btn">Get Started</a>
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="about-us" id="about">
        <div class="container">
            <h2>About Us</h2>
            <p>Our College E-Library is designed to provide students with easy access to a wide range of study materials, including previous year question papers, notes, and interactive resources. We aim to enhance the learning experience by making essential academic content available anytime, anywhere.</p>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <h2>Features</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📚</div>
                    <h3>Question Papers</h3>
                    <p>Instant access to past exam question papers categorized by semester and subject.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📥</div>
                    <h3>Downloadable PDF Notes</h3>
                    <p>High-quality study materials and lecture notes ready to download offline.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🖥️</div>
                    <h3>Smart Dashboards</h3>
                    <p>User-friendly portals customized for students and faculty administration.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure Access</h3>
                    <p>Protected user authentication ensuring safe registration and credential privacy.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Learning journey section -->
    <section class="learning-journey" id="how-it-works">
        <div class="container">
            <span class="eyebrow">A SIMPLER WAY TO STUDY</span>
            <h2>Your learning resources, all in one place</h2>
            <p class="journey-intro">Find the material you need, explore curated video courses and stay connected with your college learning community.</p>
            <div class="journey-grid">
                <article class="journey-step"><span class="step-number">01</span><h3>Sign in to eBuddy</h3><p>Access your student account using your registered credentials.</p></article>
                <article class="journey-step"><span class="step-number">02</span><h3>Find your resources</h3><p>Browse study materials by department, class and material category.</p></article>
                <article class="journey-step"><span class="step-number">03</span><h3>Learn at your pace</h3><p>Open available PDF resources and explore online learning courses.</p></article>
            </div>
            <div class="journey-cta"><div><h3>Ready to make your study time more organized?</h3><p>Sign in to explore the eBuddy College E-Library.</p></div><a href="logins.php" class="cta-btn primary-btn">Access the Library</a></div>
        </div>
    </section>

    <!-- Contact Us Section -->
    <section class="contact-us" id="contact">
        <div class="container">
            <h2>Contact Us</h2>
            <form class="contact-form">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                <button type="submit" class="submit-btn">Send Message</button>
            </form>
        </div>
    </section>
<?php include __DIR__ . "/includes/site-footer.php"; ?>

    <script src="js/site.js" defer></script>
</body>
</html>
