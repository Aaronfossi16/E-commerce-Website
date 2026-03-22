<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require 'includes/header.php';
?>
<div class="container">

<div style="max-width: 1200px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <span style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(239,68,68,0.1); color: #ef4444; border: 1px solid rgba(239,68,68,0.3); padding: 0.25rem 0.75rem; border-radius: 999px; font-weight: 700; font-size: 0.8rem; text-transform: uppercase; animation: pulse 2s infinite;">
                <span style="width: 8px; height: 8px; background: #ef4444; border-radius: 50%;"></span>
                Live Now
            </span>
            <h1 style="margin-top: 0.5rem; font-size: 2rem;">Summer Collection Drop</h1>
            <p style="color: var(--text-muted);">Hosted by @fashionicon</p>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-main);">1,204</div>
            <div style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Viewers</div>
        </div>
    </div>
    
    <div style="display: flex; gap: 1.5rem; height: 600px;">
        <!-- Video Player Simulator -->
        <div style="flex: 1; background: #000; border-radius: 16px; overflow: hidden; position: relative; border: 1px solid var(--border-color);">
            <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: rgba(255,255,255,0.2); margin-bottom: 1rem;"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
                <p style="color: var(--text-muted);">Simulated Amazon IVS / Mux Live Stream Environment</p>
            </div>
            <!-- Interactive Product Overlay -->
            <div style="position: absolute; bottom: 2rem; left: 2rem; right: 2rem; background: rgba(11,14,20,0.85); backdrop-filter: blur(10px); border: 1px solid var(--border-color); border-radius: 12px; padding: 1rem; display: flex; gap: 1rem; align-items: center;">
                <div style="width: 60px; height: 60px; background: var(--gradient-primary); border-radius: 8px;"></div>
                <div style="flex: 1;">
                    <span style="color: var(--accent-blue); font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Now Showing</span>
                    <h4 style="margin: 0; font-size: 1.1rem;">Classic White Sneakers</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">Regular fit, sustainable leather</p>
                </div>
                <div style="text-align: right;">
                    <span style="display: block; font-weight: 700; color: var(--accent); font-size: 1.25rem;">$129.99</span>
                    <button class="btn btn-primary" style="padding: 0.4rem 1rem; font-size: 0.85rem; margin-top: 0.5rem;" onclick="alert('Item conceptually added to cart during live stream!')">Buy Now</button>
                </div>
            </div>
        </div>
        
        <!-- Scrolling Chat -->
        <div class="form-card" style="width: 350px; padding: 0; display: flex; flex-direction: column;">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color);">
                <h3 style="margin: 0;">Live Chat</h3>
            </div>
            <div style="flex: 1; padding: 1.5rem; overflow-y: hidden; display: flex; flex-direction: column-reverse; gap: 1rem; background: rgba(0,0,0,0.2);">
                <div><strong style="color: var(--accent);">Alex_D:</strong> Love those sneakers!! 🔥</div>
                <div><strong style="color: #6EE7B7;">Shopper88:</strong> Are they true to size?</div>
                <div><strong style="color: #93C5FD;">Mia_V:</strong> 😍 When does the jacket drop?</div>
                <div><strong style="color: var(--text-muted);">System:</strong> User102 joined the stream.</div>
            </div>
            <div style="padding: 1rem; border-top: 1px solid var(--border-color); display: flex; gap: 0.5rem;">
                <input type="text" class="form-control" placeholder="Say something..." style="flex:1;">
                <button class="btn btn-primary">Send</button>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}
</style>

</div>
<?php require 'includes/footer.php'; ?>
