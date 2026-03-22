<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['preferences'] = [
        'style' => $_POST['style'],
        'fit' => $_POST['fit'],
    ];
    redirect('index.php');
}

require 'includes/header.php';
?>
<div class="container">

<div class="form-card" style="max-width: 600px; margin: 4rem auto; text-align: center;">
    <h1 class="text-gradient" style="font-size: 2.5rem; margin-bottom: 1rem;">Personalize Your Space</h1>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">Take this quick Zero-Party Data Quiz so we can tailor the TFAC Store experience directly to your unique aesthetic.</p>
    
    <form method="POST">
        <div style="text-align: left; margin-bottom: 2rem;">
            <label class="form-label" style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-main);">1. What is your primary aesthetic?</label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <label style="background: rgba(0,0,0,0.2); border: 2px solid var(--border-color); padding: 1.5rem; border-radius: 12px; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: border 0.2s;">
                    <input type="radio" name="style" value="minimalist" required style="accent-color: var(--accent);"> 
                    <span style="font-weight: 500;">Minimalist</span>
                </label>
                <label style="background: rgba(0,0,0,0.2); border: 2px solid var(--border-color); padding: 1.5rem; border-radius: 12px; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: border 0.2s;">
                    <input type="radio" name="style" value="streetwear" style="accent-color: var(--accent);"> 
                    <span style="font-weight: 500;">Streetwear</span>
                </label>
                <label style="background: rgba(0,0,0,0.2); border: 2px solid var(--border-color); padding: 1.5rem; border-radius: 12px; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: border 0.2s;">
                    <input type="radio" name="style" value="vintage" style="accent-color: var(--accent);"> 
                    <span style="font-weight: 500;">Vintage</span>
                </label>
                <label style="background: rgba(0,0,0,0.2); border: 2px solid var(--border-color); padding: 1.5rem; border-radius: 12px; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: border 0.2s;">
                    <input type="radio" name="style" value="luxury" style="accent-color: var(--accent);"> 
                    <span style="font-weight: 500;">Modern Luxury</span>
                </label>
            </div>
        </div>
        
        <div style="text-align: left; margin-bottom: 2.5rem;">
            <label class="form-label" style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-main);">2. How do you prefer your fit?</label>
            <select name="fit" class="form-control" style="font-size: 1rem;" required>
                <option value="">Select a preference...</option>
                <option value="oversized">Oversized & Relaxed</option>
                <option value="fitted">Tailored & Fitted</option>
                <option value="regular">Regular</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.2rem; padding: 1.25rem;">Curate My Storefront</button>
    </form>
</div>

</div>
<?php require 'includes/footer.php'; ?>
