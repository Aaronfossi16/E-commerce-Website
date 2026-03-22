        <!-- Closing container now handled per-page -->
    </main>
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> TFAC Store. All rights reserved. Designed with premium aesthetics.</p>
        </div>
    </footer>

    <!-- Floating Bottom Navigation -->
    <?php $currentPage = basename($_SERVER['SCRIPT_NAME']); ?>
    <div class="bottom-nav-container">
        <nav class="bottom-nav">
            <a href="/PHP/Introduction/MyStore/index.php" class="bottom-nav-item <?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">
                <span class="bottom-nav-icon">🏠</span>
                <span data-lang-key="home">Home</span>
            </a>
            <a href="/PHP/Introduction/MyStore/products.php" class="bottom-nav-item <?php echo $currentPage === 'products.php' ? 'active' : ''; ?>">
                <span class="bottom-nav-icon">🛍️</span>
                <span data-lang-key="shop">Shop</span>
            </a>
            <a href="/PHP/Introduction/MyStore/live.php" class="bottom-nav-item <?php echo $currentPage === 'live.php' ? 'active' : ''; ?>">
                <span class="bottom-nav-icon">📺</span>
                Live
            </a>
            <a href="/PHP/Introduction/MyStore/cart.php" class="bottom-nav-item <?php echo $currentPage === 'cart.php' ? 'active' : ''; ?>" style="position: relative;">
                <span class="bottom-nav-icon">🛒</span>
                <span data-lang-key="cart">Cart</span>
                <span style="position: absolute; top: -5px; right: -10px; background: var(--gradient-primary); color: white; font-size: 0.6rem; padding: 0.1rem 0.4rem; border-radius: 999px; font-weight: bold;"><?php echo getCartCount(); ?></span>
            </a>
            <a href="/PHP/Introduction/MyStore/profile.php" class="bottom-nav-item <?php echo $currentPage === 'profile.php' ? 'active' : ''; ?>">
                <span class="bottom-nav-icon">👤</span>
                <span data-lang-key="profile">Profile</span>
            </a>
            <?php if (isLoggedIn() && isAdmin()): ?>
            <a href="/PHP/Introduction/MyStore/admin/index.php" class="bottom-nav-item <?php echo strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false ? 'active' : ''; ?>" style="color: var(--success);">
                <span class="bottom-nav-icon">👑</span>
                <span data-lang-key="admin_mode">Admin</span>
            </a>
            <?php endif; ?>
        </nav>
    </div>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/237600000000?text=Hello%20TFAC%20Store!%20I%20have%20a%20question%20about%20my%20order."
       target="_blank"
       style="position: fixed; bottom: 4.5rem; left: 1.5rem; z-index: 1000; width: 50px; height: 50px; border-radius: 50%; background: #25D366; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(37,211,102,0.4); transition: transform 0.3s; text-decoration: none; font-size: 1.5rem;"
       title="Chat on WhatsApp">
        💬
    </a>

    <!-- AI Shopping Assistant (Groq LLM Powered) -->
    <div id="ai_chat_widget" style="position: fixed; bottom: 5.5rem; right: 1.5rem; z-index: 1000;">
        <button onclick="document.getElementById('ai_chat_window').style.display='flex'; this.style.display='none';" style="width: 50px; height: 50px; border-radius: 50%; background: var(--gradient-primary); border: none; color: white; font-size: 1.25rem; cursor: pointer; box-shadow: 0 10px 25px rgba(168,85,247,0.4); display: flex; align-items: center; justify-content: center; transition: transform 0.3s; padding: 0;">
            ✨
        </button>
        <div id="ai_chat_window" style="display: none; flex-direction: column; width: 350px; height: 480px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.5); overflow: hidden;">
            <div style="padding: 0.75rem 1rem; background: var(--bg-main); border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 0.5rem; font-weight: 600; font-size: 0.9rem;">
                    <span style="font-size: 1.1rem;">✨</span> TFAC AI Assistant
                    <span id="ai_status" style="font-size: 0.65rem; color: var(--success); font-weight: 400;">● Online</span>
                </div>
                <button onclick="document.getElementById('ai_chat_window').style.display='none'; document.querySelector('#ai_chat_widget > button').style.display='flex';" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.25rem;">&times;</button>
            </div>
            <div style="flex: 1; padding: 1rem; overflow-y: auto; display: flex; flex-direction: column; gap: 0.75rem;" id="chat_messages">
                <div style="background: rgba(168,85,247,0.1); border: 1px solid rgba(168,85,247,0.2); padding: 0.75rem; border-radius: 12px; border-bottom-left-radius: 0; align-self: flex-start; max-width: 85%; font-size: 0.9rem;">
                    Hello! I'm your TFAC AI assistant powered by Groq. Ask me anything about fashion, products, or your orders! ✨
                </div>
            </div>
            <div style="padding: 0.75rem; border-top: 1px solid var(--border-color); display: flex; gap: 0.5rem;">
                <input type="text" id="chat_input" placeholder="Ask me anything..." style="flex: 1; background: var(--bg-main); border: 1px solid var(--border-color); padding: 0.6rem 0.75rem; border-radius: 8px; color: var(--text-main); font-size: 0.85rem;" onkeypress="if(event.key === 'Enter') sendAIMessage()">
                <button type="button" class="btn btn-primary" style="padding: 0 0.75rem; font-size: 0.85rem;" onclick="sendAIMessage()">Send</button>
            </div>
        </div>
    </div>

    <script>
    const GROQ_API_KEY = 'gsk_PLACEHOLDER_KEY';

    async function sendAIMessage() {
        const input = document.getElementById('chat_input');
        const txt = input.value.trim();
        if(!txt) return;
        
        const container = document.getElementById('chat_messages');
        const userMsg = document.createElement('div');
        userMsg.style.cssText = 'background: rgba(255,255,255,0.1); padding: 0.75rem; border-radius: 12px; border-bottom-right-radius: 0; align-self: flex-end; max-width: 85%; font-size: 0.9rem;';
        userMsg.textContent = txt;
        container.appendChild(userMsg);
        input.value = '';
        container.scrollTop = container.scrollHeight;
        
        // Show typing indicator
        const typing = document.createElement('div');
        typing.style.cssText = 'background: rgba(168,85,247,0.1); border: 1px solid rgba(168,85,247,0.2); padding: 0.75rem; border-radius: 12px; border-bottom-left-radius: 0; align-self: flex-start; max-width: 85%; font-size: 0.9rem; color: var(--text-muted);';
        typing.textContent = 'Thinking...';
        typing.id = 'typing_indicator';
        container.appendChild(typing);
        container.scrollTop = container.scrollHeight;

        let reply = '';
        try {
            const response = await fetch('https://api.groq.com/openai/v1/chat/completions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + GROQ_API_KEY
                },
                body: JSON.stringify({
                    model: 'llama-3.3-70b-versatile',
                    messages: [
                        { role: 'system', content: 'You are the TFAC Store AI shopping assistant. Be helpful, friendly, and concise. You help customers with product recommendations, order questions, sizing, shipping, and loyalty points. Keep responses under 2 sentences. Use emojis sparingly.' },
                        { role: 'user', content: txt }
                    ],
                    max_tokens: 150,
                    temperature: 0.7
                })
            });
            
            if (response.ok) {
                const data = await response.json();
                reply = data.choices[0].message.content;
            } else {
                throw new Error('API failed');
            }
        } catch(e) {
            // Fallback to local smart responses
            const lower = txt.toLowerCase();
            if (lower.includes('order') || lower.includes('track')) {
                reply = 'Check your order status anytime from Profile > My Orders. Each order has a detailed breakdown! 📦';
            } else if (lower.includes('return') || lower.includes('refund')) {
                reply = 'We offer hassle-free 30-day returns. Go to your order details to start the process! 🔄';
            } else if (lower.includes('point') || lower.includes('loyalty') || lower.includes('reward')) {
                reply = 'Earn 1 TFAC Point per $1 spent! Reach 500 for Elite status with free priority shipping. ⭐';
            } else if (lower.includes('shipping') || lower.includes('deliver')) {
                reply = 'Standard delivery: 3-5 days. Spend $100+ for FREE Priority Shipping! 🚚';
            } else if (lower.includes('pay') || lower.includes('klarna') || lower.includes('apple')) {
                reply = 'We accept Cards, Apple Pay, Google Pay, and Klarna (Pay in 4). All encrypted & secure! 💳';
            } else if (lower.includes('hello') || lower.includes('hi') || lower.includes('hey')) {
                reply = 'Hey there! 👋 I can help with orders, shipping, returns, loyalty points, and product picks!';
            } else {
                reply = 'Great question! Browse our Shop or take the Style Quiz for personalized picks. I can help with orders, shipping, returns & more! ✨';
            }
        }
        
        // Remove typing indicator
        const ti = document.getElementById('typing_indicator');
        if (ti) ti.remove();
        
        const aiMsg = document.createElement('div');
        aiMsg.style.cssText = 'background: rgba(168,85,247,0.1); border: 1px solid rgba(168,85,247,0.2); padding: 0.75rem; border-radius: 12px; border-bottom-left-radius: 0; align-self: flex-start; max-width: 85%; font-size: 0.9rem;';
        aiMsg.textContent = reply;
        container.appendChild(aiMsg);
        container.scrollTop = container.scrollHeight;
    }

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/PHP/Introduction/MyStore/sw.js').catch(err => {
                console.log('SW Registration failed: ', err);
            });
        });
    }
    </script>
</body>
</html>
