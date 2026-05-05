<?php
// =============================================
// FILE: index.php
// PURPOSE: Landing page - first page visitors see
// Shows hero section with background image, call-to-action buttons,
// and "How Chopstop Works" feature cards
// =============================================

include 'includes/header.php'; // Load navbar and session
?>

<style>
/* ========== HERO SECTION - FLUSH WITH NAVBAR ========== */
.hero-section {
    position: relative;
    min-height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
    margin-top: -80px;
    padding-top: 80px;
    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.5) 50%, rgba(0,0,0,0.3) 100%);
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
    padding: 40px 24px;
    animation: fadeInUp 1s ease-out;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.hero-title {
    font-size: clamp(36px, 6vw, 60px);
    font-weight: 800;
    background: linear-gradient(135deg, #fff8f4 0%, #ffb59c 50%, #fff8f4 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 20px;
    letter-spacing: -0.02em;
    line-height: 1.2;
}

.hero-accent {
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, #ff6b35, #ffb59c);
    border-radius: 4px;
    margin: 0 auto 24px auto;
}

.hero-subtitle {
    font-size: 18px;
    color: rgba(255,255,255,0.95);
    max-width: 600px;
    margin: 0 auto 32px auto;
    line-height: 1.6;
}

.hero-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-hero {
    padding: 14px 36px;
    border-radius: 50px;
    font-weight: 700;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    background: #872900;
    color: white;
    border: none;
    box-shadow: 0 4px 15px rgba(135,41,0,0.2);
}

.btn-hero:hover {
    background: #ff6b35;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255,107,53,0.4);
}

/* ========== FEATURES SECTION ========== */
.features-section {
    max-width: 1200px;
    margin: 0 auto;
    padding: 60px 24px 60px;
}

.section-title {
    text-align: center;
    margin-bottom: 40px;
}

.section-title h2 {
    font-size: clamp(24px, 5vw, 32px);
    font-weight: 800;
    background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 10px;
}

.section-title .section-accent {
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #872900, #ff6b35);
    border-radius: 4px;
    margin: 0 auto;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
}

.feature-card {
    background: white;
    border-radius: 24px;
    padding: 28px 20px;
    text-align: center;
    transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    box-shadow: 0 8px 20px rgba(0,0,0,0.04);
    border: 1px solid #f0ece8;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 35px -12px rgba(135,41,0,0.15);
}

.feature-icon {
    font-size: 48px;
    color: #872900;
    background: #fff8f4;
    border-radius: 50%;
    width: 80px;
    height: 80px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.feature-icon .material-symbols-outlined {
    font-size: 40px;
    color: #872900;
}

.feature-card:hover .feature-icon {
    color: #ff6b35;
    background: #fff0e8;
}

.feature-card h3 {
    font-size: 1.3rem;
    font-weight: 800;
    margin: 18px 0 10px;
    color: #1f1b16;
    text-align: center;
}

.feature-card p {
    color: #59413a;
    font-size: 14px;
    line-height: 1.5;
    margin: 0;
    text-align: center;
}

@media (max-width: 900px) {
    .features-grid {
        gap: 20px;
    }
    .feature-card {
        padding: 20px 12px;
    }
    .feature-card h3 {
        font-size: 1.1rem;
    }
    .feature-icon {
        width: 70px;
        height: 70px;
    }
    .feature-icon .material-symbols-outlined {
        font-size: 30px;
    }
}

@media (max-width: 700px) {
    .features-grid {
        grid-template-columns: 1fr;
        max-width: 350px;
        margin: 0 auto;
        gap: 24px;
    }
    .feature-card {
        padding: 24px 20px;
    }
    .feature-card h3 {
        font-size: 1.2rem;
    }
    .feature-icon {
        width: 80px;
        height: 80px;
    }
    .feature-icon .material-symbols-outlined {
        font-size: 40px;
    }
}

@media (max-width: 768px) {
    .hero-section {
        min-height: 70vh;
        margin-top: -70px;
        padding-top: 70px;
    }
}
</style>

<!-- Hero Section -->
<section class="hero-section" style="background-image: url('uploads/hero6.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title">Authentic Nigerian<br>Meals at Your Doorstep.</h1>
        <div class="hero-accent"></div>
        <p class="hero-subtitle">Order the best Jollof, Suya, Egusi, and more — freshly made and delivered fast. Taste home, wherever you are.</p>
        <div class="hero-buttons">
            <a href="signup.php" class="btn-hero">Get Started →</a>
            <a href="menu.php" class="btn-hero">Browse Menu</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="section-title">
        <h2>How Chopstop Works</h2>
        <div class="section-accent"></div>
    </div>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">
                <span class="material-symbols-outlined">restaurant_menu</span>
            </div>
            <h3>Browse Menu</h3>
            <p>Explore Nigerian dishes</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <span class="material-symbols-outlined">shopping_cart</span>
            </div>
            <h3>Place Order</h3>
            <p>Customize & pay securely</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <span class="material-symbols-outlined">delivery</span>
            </div>
            <h3>Fast Delivery</h3>
            <p>Hot food to your door</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; // Load footer ?>