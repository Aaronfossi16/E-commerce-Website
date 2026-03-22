<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Fetch Data
$featured = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 4")->fetchAll();
$trending = $pdo->query("SELECT p.*, COUNT(oi.id) as sales FROM products p LEFT JOIN order_items oi ON p.id = oi.product_id GROUP BY p.id ORDER BY sales DESC LIMIT 8")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

require 'includes/header.php';
?>

<div class="premium-page-wrapper">
    <!-- Hero Section: Ultra-Minimalist -->
    <section class="hero-minimal">
        <div class="hero-glow"></div>
        <div class="container hero-content">
            <div class="glass-hero-card">
                <span class="badge-premium">EST. 2026 • PREMIUM SELECTION</span>
                <h1 class="hero-title">Experience <br><span class="text-gradient">Pure Excellence</span></h1>
                <p class="hero-subtitle">Curated tech, fashion, and lifestyle essentials for the modern pioneer. AI-driven, globally sourced, and delivered with speed.</p>
                <div class="hero-actions">
                    <a href="products.php" class="btn btn-primary btn-lg-premium">Explore Collection</a>
                    <a href="#trending" class="btn btn-outline-premium">View Trending</a>
                </div>
            </div>
        </div>
    </section>

    <div class="container main-content-shift">
        <!-- Categories: Floating Pills -->
        <div class="category-strip">
            <?php foreach ($categories as $cat): ?>
                <a href="products.php?category_id=<?php echo $cat['id']; ?>" class="pill-item">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Trending Section: The "Tile" Grid -->
        <section id="trending" class="section-padding">
            <div class="section-header">
                <div class="header-left">
                    <h2 class="section-title">Trending Now</h2>
                    <div class="live-indicator">
                        <span class="pulse-dot"></span>
                        LIVE STORE PULSE
                    </div>
                </div>
                <a href="products.php" class="link-reveal">All Products →</a>
            </div>

            <div class="product-tile-grid">
                <?php foreach ($trending as $prod): ?>
                    <div class="product-tile fade-in">
                        <div class="tile-image-wrapper">
                            <img src="<?php echo htmlspecialchars($prod['image_url']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>">
                            <div class="tile-overlay">
                                <a href="product_detail.php?id=<?php echo $prod['id']; ?>" class="btn-tile">Quick View</a>
                            </div>
                        </div>
                        <div class="tile-info">
                            <h3 class="tile-name"><?php echo htmlspecialchars($prod['name']); ?></h3>
                            <div class="tile-meta">
                                <span class="tile-price">$<?php echo number_format($prod['price'], 2); ?></span>
                                <span class="tile-label">Hot</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Newsletter: High-Contrast Glass -->
        <section class="newsletter-glass">
            <div class="newsletter-content">
                <h2>Join the Inner Circle</h2>
                <p>Get early access to drops, exclusive AI-curated deals, and the latest in premium lifestyle.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Subscribed to the Inner Circle!');">
                    <input type="email" placeholder="your@email.com" class="glass-input">
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </section>
    </div>

    <!-- Floating Activity Ticker -->
    <div id="homeTicker" class="ticker-floating auto-hide">
        <div class="ticker-inner">
            <span class="pulse-dot"></span>
            <span id="tickerText">Syncing store pulse...</span>
        </div>
    </div>
</div>

<style>
/* Reset & Base Overrides for Premium Build */
.premium-page-wrapper {
    overflow-x: hidden;
    position: relative;
    margin-top: -80px; /* Blend with transparent header */
}

/* Hero Section */
.hero-minimal {
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    background: #0b0e14;
}
.hero-glow {
    position: absolute;
    width: 60vw;
    height: 60vw;
    background: radial-gradient(circle, rgba(168,85,247,0.1) 0%, transparent 70%);
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    pointer-events: none;
}
.glass-hero-card {
    background: rgba(255, 255, 255, 0.02);
    backdrop-filter: blur(40px);
    border: 1px solid rgba(255, 255, 255, 0.05);
    padding: 4rem;
    border-radius: 40px;
    text-align: center;
    max-width: 850px;
    animation: heroReveal 1.5s cubic-bezier(0.16, 1, 0.3, 1);
}
.badge-premium {
    font-size: 0.75rem;
    font-weight: 800;
    letter-spacing: 4px;
    color: var(--accent);
    margin-bottom: 1.5rem;
    display: block;
}
.hero-title {
    font-size: clamp(3rem, 10vw, 5.5rem);
    line-height: 0.95;
    margin-bottom: 2rem;
    font-weight: 800;
    letter-spacing: -3px;
}
.hero-subtitle {
    color: var(--text-muted);
    font-size: 1.25rem;
    line-height: 1.7;
    margin-bottom: 3rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}
.hero-actions {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
}
.btn-lg-premium {
    padding: 1.2rem 3rem;
    border-radius: 999px;
    font-size: 1.1rem;
    font-weight: 700;
    box-shadow: 0 20px 40px rgba(168,85,247,0.3);
}
.btn-outline-premium {
    padding: 1.2rem 3rem;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,0.1);
    color: white;
    font-weight: 600;
    transition: all 0.3s;
}
.btn-outline-premium:hover {
    background: rgba(255,255,255,0.05);
    border-color: rgba(255,255,255,0.3);
}

/* Scroll Shift */
.main-content-shift {
    margin-top: -5rem;
    position: relative;
    z-index: 20;
}

/* Category Strip */
.category-strip {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    padding: 1rem 0;
    scrollbar-width: none;
    margin-bottom: 4rem;
}
.category-strip::-webkit-scrollbar { display: none; }
.pill-item {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.05);
    padding: 0.8rem 1.75rem;
    border-radius: 999px;
    color: var(--text-main);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.4s;
    white-space: nowrap;
}
.pill-item:hover {
    background: var(--gradient-primary);
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(168,85,247,0.2);
}

/* Section Header */
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 3rem;
}
.section-title {
    font-size: 2.5rem;
    font-weight: 800;
    margin: 0 0 0.5rem;
}
.live-indicator {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    color: #10b981;
    font-weight: 800;
    font-size: 0.75rem;
    letter-spacing: 1.5px;
}
.pulse-dot {
    width: 8px; height: 8px;
    background: #10b981;
    border-radius: 50%;
    box-shadow: 0 0 0 rgba(16,185,129,0.4);
    animation: livePulse 2s infinite;
}
.link-reveal {
    color: var(--accent);
    text-decoration: none;
    font-weight: 700;
    border-bottom: 2px solid transparent;
    transition: all 0.3s;
}
.link-reveal:hover { border-color: var(--accent); }

/* Product Tile Grid */
.product-tile-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2.5rem;
}
.product-tile {
    background: transparent;
    transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}
.tile-image-wrapper {
    position: relative;
    border-radius: 28px;
    overflow: hidden;
    aspect-ratio: 4/5;
    background: #1a1f2e;
}
.tile-image-wrapper img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}
.tile-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.4s;
}
.btn-tile {
    background: white;
    color: black;
    padding: 0.8rem 1.5rem;
    border-radius: 999px;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.9rem;
    transform: translateY(20px);
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.product-tile:hover .tile-image-wrapper img { transform: scale(1.1); }
.product-tile:hover .tile-overlay { opacity: 1; }
.product-tile:hover .btn-tile { transform: translateY(0); }

.tile-info { padding: 1.5rem 0.5rem; }
.tile-name { margin: 0 0 0.5rem; font-size: 1.1rem; font-weight: 700; }
.tile-meta { display: flex; justify-content: space-between; align-items: center; }
.tile-price { font-weight: 800; font-size: 1.25rem; color: var(--accent); }
.tile-label { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: var(--text-muted); }

/* Newsletter Section */
.newsletter-glass {
    margin: 8rem 0;
    background: linear-gradient(135deg, rgba(168,85,247,0.1), rgba(236,72,153,0.05));
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 40px;
    padding: 6rem 2rem;
    text-align: center;
    backdrop-filter: blur(20px);
}
.newsletter-content h2 { font-size: 3rem; font-weight: 800; margin-bottom: 1rem; }
.newsletter-content p { color: var(--text-muted); font-size: 1.1rem; max-width: 500px; margin: 0 auto 3rem; }
.newsletter-form {
    display: flex;
    gap: 1rem;
    max-width: 500px;
    margin: 0 auto;
}
.glass-input {
    flex: 1;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 999px;
    padding: 1rem 1.5rem;
    color: white;
    font-size: 1rem;
}

/* Activity Ticker */
.ticker-floating {
    position: fixed;
    bottom: 30px;
    left: 30px;
    z-index: 1000;
    transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    opacity: 0;
    transform: translateY(20px);
}
.ticker-inner {
    background: rgba(15, 23, 42, 0.9);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.1);
    padding: 0.8rem 1.5rem;
    border-radius: 16px;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    color: white;
    font-size: 0.85rem;
    font-weight: 600;
}

/* Animations */
@keyframes heroReveal {
    from { opacity: 0; transform: translateY(60px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
</style>

<script>
async function updateHomeTicker() {
    try {
        const res = await fetch('admin/activity_api.php');
        const data = await res.json();
        if (data.length > 0) {
            const latest = data[0];
            const ticker = document.getElementById('homeTicker');
            const msg = document.getElementById('tickerText');
            msg.innerHTML = `<span style="color: var(--accent)">${latest.username}</span> just ${latest.action.toLowerCase()}`;
            ticker.style.opacity = '1';
            ticker.style.transform = 'translateY(0)';
            setTimeout(() => { 
                ticker.style.opacity = '0'; 
                ticker.style.transform = 'translateY(20px)';
            }, 6000);
        }
    } catch(e) {}
}

setTimeout(() => {
    updateHomeTicker();
    setInterval(updateHomeTicker, 20000);
}, 5000);

// Simple Reveal on Scroll
const observerOptions = { threshold: 0.1 };
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.product-tile').forEach(tile => {
    tile.style.opacity = '0';
    tile.style.transform = 'translateY(30px)';
    observer.observe(tile);
});
</script>

<?php require 'includes/footer.php'; ?>
