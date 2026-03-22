<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Fetch Featured & Trending
$featured = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 4")->fetchAll();
$trending = $pdo->query("SELECT p.*, COUNT(oi.id) as sales FROM products p LEFT JOIN order_items oi ON p.id = oi.product_id GROUP BY p.id ORDER BY sales DESC LIMIT 4")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

require 'includes/header.php';
?>

<!-- Immersive Premium Hero Section -->
<div class="full-width-section glass-hero">
    <div class="bg-mesh"></div>
    
    <div class="glass-card-hero" style="position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: var(--gradient-primary); opacity: 0.5;"></div>
        <h1 style="font-size: clamp(2.5rem, 8vw, 4.5rem); font-weight: 800; margin-bottom: 1.5rem; line-height: 1; letter-spacing: -2px;" class="text-gradient" data-lang-key="welcome_msg">
            Premium Shopping Redefined
        </h1>
        <p style="color: var(--text-muted); font-size: 1.2rem; max-width: 650px; margin: 0 auto 2.5rem; line-height: 1.7; font-weight: 500;">
            Discover curated collections with AI-powered search, immersive 3D showrooms, and lightning-fast global delivery.
        </p>

        <!-- Premium Hero Search -->
        <div style="max-width: 650px; margin: 0 auto 2rem; position: relative;">
            <form action="products.php" method="GET" id="searchForm" style="display: flex; gap: 0.75rem; align-items: center;">
                <div style="position: relative; flex: 1;">
                    <input type="text" name="search" id="searchInput" placeholder="Search products..." class="form-control" style="width: 100%; padding: 1.4rem 4rem 1.4rem 1.75rem; border-radius: 999px; font-size: 1.1rem; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 15px 35px rgba(0,0,0,0.2); background: rgba(0,0,0,0.3);" data-lang-key="search_placeholder">
                    <button type="button" id="voiceBtn" onclick="startVoiceSearch()" style="position: absolute; right: 1.5rem; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.6rem; color: var(--accent); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-50%) scale(1.2)'" onmouseout="this.style.transform='translateY(-50%) scale(1)'" title="Search by Voice">🎤</button>
                </div>
                <button type="submit" class="btn btn-primary" style="padding: 1.3rem 2.5rem; border-radius: 999px; font-weight: 700; font-size: 1.05rem;" data-lang-key="filter">Filter</button>
            </form>
        </div>

        <div style="display: flex; gap: 1.5rem; justify-content: center; flex-wrap: wrap;">
            <button class="btn" style="padding: 1rem 2.5rem; font-size: 1rem; border-radius: 999px; border-color: var(--accent); color: var(--accent); font-weight: 700; background: rgba(168,85,247,0.05);" onclick="alert('Simulated 3D Virtual Showroom:\n\nLaunching the WebGL-powered premium shopping environment...')">🏬 3D Showroom</button>
            <a href="products.php" class="btn" style="padding: 1rem 2.5rem; font-size: 1rem; border-radius: 999px; color: var(--text-muted); border-color: rgba(255,255,255,0.1);" data-lang-key="shop">View all Products</a>
        </div>
    </div>
</div>

<div class="container" style="margin-top: -4rem; position: relative; z-index: 10;">
    <!-- Horizontal Category Scroll -->
    <div class="horizontal-scroll">
        <?php foreach ($categories as $cat): ?>
            <a href="products.php?category_id=<?php echo $cat['id']; ?>" class="category-pill">
                <span>📂</span> <?php echo htmlspecialchars($cat['name']); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- AI Visual Search Dropzone -->
    <div id="dropzone" style="border: 2px dashed var(--border-color); border-radius: 24px; padding: 2.5rem; text-align: center; margin: 2rem 0 5rem; cursor: pointer; transition: all 0.4s; background: rgba(255,255,255,0.02);" ondragover="event.preventDefault(); this.style.borderColor='var(--accent)'; this.style.background='rgba(168,85,247,0.05)'; this.style.transform='scale(1.01)';" ondragleave="this.style.borderColor='var(--border-color)'; this.style.background='rgba(255,255,255,0.02)'; this.style.transform='scale(1)';" ondrop="event.preventDefault(); alert('AI Visual Search analyzing dropped image...');">
        <p style="color: var(--text-muted); font-size: 1.1rem; margin: 0;">📷 <strong>AI Visual Search</strong>: Drag and drop an image here to find matches in real-time</p>
    </div>

    <!-- Trending Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <h2 style="font-size: 2.2rem; font-weight: 800; margin: 0;" data-lang-key="trending">🔥 Trending Now</h2>
            <div style="display: flex; align-items: center; gap: 0.5rem; background: rgba(16,185,129,0.1); padding: 0.4rem 0.8rem; border-radius: 999px; border: 1px solid rgba(16,185,129,0.2);">
                <span class="live-pulse"></span>
                <span style="color: #10b981; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">Live Activity</span>
            </div>
        </div>
        <a href="products.php" style="color: var(--accent); text-decoration: none; font-weight: 700; font-size: 1rem; padding: 0.5rem 1.25rem; border: 1px solid rgba(168,85,247,0.2); border-radius: 999px; transition: all 0.3s;" onmouseover="this.style.background='rgba(168,85,247,0.1)';" onmouseout="this.style.background='transparent';" data-lang-key="shop">View All Collections</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2.5rem; margin-bottom: 6rem;">
        <?php foreach ($trending as $prod): ?>
            <div class="form-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column; transition: all 0.4s; border-radius: 20px;">
                <div style="position: relative; overflow: hidden;">
                    <img src="<?php echo htmlspecialchars($prod['image_url']); ?>" alt="" style="width: 100%; height: 260px; object-fit: cover; transition: transform 0.6s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    <?php if ($prod['stock'] <= 0): ?>
                        <div style="position: absolute; top: 1.25rem; right: 1.25rem; background: rgba(239,68,68,0.9); color: white; padding: 0.35rem 1rem; border-radius: 999px; font-size: 0.8rem; font-weight: 800; backdrop-filter: blur(5px);" data-lang-key="out_of_stock">Out of Stock</div>
                    <?php endif; ?>
                </div>
                <div style="padding: 2rem; flex: 1; display: flex; flex-direction: column;">
                    <h3 style="margin-bottom: 0.75rem; font-size: 1.35rem; font-weight: 700;"><?php echo htmlspecialchars($prod['name']); ?></h3>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: auto;">
                        <span class="price-tag" data-price-usd="<?php echo $prod['price']; ?>" style="font-weight: 800; color: var(--accent); font-size: 1.5rem;">$<?php echo number_format($prod['price'], 2); ?></span>
                        <a href="product_detail.php?id=<?php echo $prod['id']; ?>" class="btn btn-primary" style="padding: 0.6rem 1.25rem; font-size: 0.95rem;" data-lang-key="details">Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- New Arrivals -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
        <h2 style="font-size: 2rem; font-weight: 700;" data-lang-key="new_arrivals">✨ New Arrivals</h2>
        <a href="products.php" style="color: var(--accent); text-decoration: none; font-weight: 600; font-size: 1.1rem;" data-lang-key="shop">View all →</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2.5rem; margin-bottom: 8rem;">
        <?php foreach ($featured as $prod): ?>
            <div class="form-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column; transition: all 0.4s; border-radius: 20px;">
                <div style="position: relative; overflow: hidden;">
                    <img src="<?php echo htmlspecialchars($prod['image_url']); ?>" alt="" style="width: 100%; height: 260px; object-fit: cover; transition: transform 0.6s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                </div>
                <div style="padding: 2rem;">
                    <h3 style="margin-bottom: 0.75rem; font-size: 1.25rem; font-weight: 700;"><?php echo htmlspecialchars($prod['name']); ?></h3>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="price-tag" data-price-usd="<?php echo $prod['price']; ?>" style="font-weight: 800; color: var(--accent); font-size: 1.4rem;">$<?php echo number_format($prod['price'], 2); ?></span>
                        <form action="cart_action.php" method="POST">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.25rem; font-size: 0.95rem; font-weight: 700;" data-lang-key="add_to_cart" <?php echo $prod['stock'] <= 0 ? 'disabled' : ''; ?>>Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <!-- Real-time Activity Ticker (Premium Floating Notification) -->
    <div id="liveTicker" style="position: fixed; bottom: 30px; left: 30px; z-index: 1000; pointer-events: none; opacity: 0; transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1); transform: translateY(20px);">
        <div style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); padding: 0.85rem 1.5rem; border-radius: 16px; display: flex; align-items: center; gap: 1rem; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
            <div class="live-pulse" style="width: 10px; height: 10px;"></div>
            <span id="tickerMsg" style="color: white; font-size: 0.9rem; font-weight: 600; letter-spacing: 0.3px;"></span>
        </div>
    </div>

    <script>
    async function updateTicker() {
        try {
            const res = await fetch('admin/activity_api.php');
            const data = await res.json();
            if (data.length > 0) {
                const latest = data[0];
                const ticker = document.getElementById('liveTicker');
                const msg = document.getElementById('tickerMsg');
                msg.innerHTML = `<span style="color: var(--accent)">${latest.username}</span> just ${latest.action.toLowerCase()}`;
                ticker.style.opacity = '1';
                ticker.style.transform = 'translateY(0)';
                setTimeout(() => { 
                    ticker.style.opacity = '0'; 
                    ticker.style.transform = 'translateY(20px)';
                }, 5000);
            }
        } catch(e) {}
    }
    setTimeout(() => {
        updateTicker();
        setInterval(updateTicker, 15000); 
    }, 4000);
    </script>
</div>

<style>
.form-card {
    transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1) !important;
}
.form-card:hover { 
    transform: translateY(-15px) scale(1.02); 
    border-color: rgba(168,85,247,0.4); 
    box-shadow: 0 30px 70px rgba(0,0,0,0.4), 0 0 20px rgba(168,85,247,0.1); 
}
.category-pill:hover {
    background: var(--gradient-primary);
    color: white;
    border-color: transparent;
    transform: translateY(-5px);
}
</style>

<?php require 'includes/footer.php'; ?>
