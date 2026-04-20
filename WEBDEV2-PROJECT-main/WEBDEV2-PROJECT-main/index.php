<?php
$pageTitle = "Authentic Filipino Comfort Food";
$currentPage = "home";
$extraCSS = "home.css";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
    </div>
    
    <div class="hero-container">
        <div class="hero-content fade-in visible">
            <div class="hero-badge">
                <span class="pulse"></span>
                Hot & Fresh from Mindanao
            </div>
            <h1 class="hero-title">Experience the Heart of <span class="highlight">Filipino Culture</span></h1>
            <p class="hero-subtitle">Authentic Pastil wrapped with tradition, served with love.</p>
            <p class="hero-desc">Indulge in our signature chicken and beef pastil, slow-cooked to perfection and wrapped in fragrant banana leaves for that nostalgic smoky aroma.</p>
            
            <div class="hero-btns">
                <a href="menu.php" class="btn btn-primary">
                    Order Now
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="#story" class="btn btn-secondary">Our Story</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="visual-card glass fade-in visible">
                <div class="image-wrapper">
                    <img src="assets/images/chicken-pastil.png" alt="Chicken Pastil" class="floating">
                    <div class="sparkle s1">✦</div>
                    <div class="sparkle s2">✦</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section story" id="story">
    <div class="container">
        <div class="section-header fade-in">
            <span class="sub-title">Traditional Recipe</span>
            <h2 class="section-title">The Art of Pastil</h2>
            <div class="underline"></div>
        </div>

        <div class="story-grid">
            <div class="story-image slide-up">
                <img src="assets/images/beef-pastil.png" alt="Pastil Preparation" class="card">
                <div class="experience-badge">
                    <strong>2+</strong>
                    <span>Years of Flavor</span>
                </div>
            </div>
            <div class="story-text slide-up">
                <h3>A Heritage in Every Bite</h3>
                <p>Originating from the Maguindanao people of Mindanao, Pastil is more than just food—it's a cultural icon. Our recipe honors this tradition by using only the finest local spices and the freshest banana leaves.</p>
                <p>Each serving of <strong>Pastil-an</strong> is a journey through the bustling streets of Davao, bringing the authentic taste of the South directly to your table.</p>
                <ul class="features">
                    <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg> Locally Sourced Ingredients</li>
                    <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg> Traditional Slow-Cook Method</li>
                    <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg> Eco-friendly Banana Wraps</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
