<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TFAC Store - Premium E-commerce</title>
    <link rel="manifest" href="/PHP/Introduction/MyStore/manifest.json">
    <meta name="theme-color" content="#A855F7">
    <link rel="stylesheet" href="/PHP/Introduction/MyStore/assets/css/style.css?v=<?php echo time(); ?>">
    <script src="/PHP/Introduction/MyStore/assets/js/notifications.js"></script>
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    </script>
</head>
<body>
    <style>
        @keyframes slideDown { from { transform: translateY(-100%); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes floatText { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
        @keyframes neonPulse { 0%, 100% { text-shadow: 0 0 5px var(--accent), 0 0 10px var(--accent); } 50% { text-shadow: 0 0 10px var(--accent), 0 0 20px var(--accent); } }
        
        .top-glass-bar {
            position: sticky; top: 1rem; z-index: 1000; margin: 0.5rem 1rem 1rem; padding: 0.6rem 1.25rem;
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 999px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            animation: slideDown 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        [data-theme="light"] .top-glass-bar { background: rgba(255, 255, 255, 0.4); border-color: rgba(30, 58, 138, 0.1); }
        
        .nav-welcome-label {
            font-size: 0.8rem; font-weight: 700; color: var(--accent); text-transform: uppercase; letter-spacing: 1px;
            animation: floatText 3s ease-in-out infinite, neonPulse 2s infinite; cursor: default; white-space: nowrap;
        }

        .top-bar-select {
            appearance: none; background: transparent; border: none; color: var(--text-main);
            font-size: 0.75rem; font-weight: 600; cursor: pointer; outline: none; padding-right: 0.5rem;
        }
    </style>

    <div class="top-glass-bar">
        <div class="nav-welcome-label" data-lang-key="welcome_msg">✨ Welcome to TFAC Store</div>
        
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <!-- Language Switcher -->
            <div style="display: flex; align-items: center; gap: 0.3rem; padding-right: 0.5rem; border-right: 1px solid var(--border-color);">
                <span style="font-size: 0.8rem;">🌐</span>
                <select id="langSelect" class="top-bar-select" onchange="changeLanguage(this.value)">
                    <option value="en">EN</option>
                    <option value="fr">FR</option>
                    <option value="es">ES</option>
                    <option value="it">IT</option>
                    <option value="de">DE</option>
                    <option value="pt">PT</option>
                    <option value="ja">JA</option>
                    <option value="ar">AR</option>
                </select>
            </div>

            <!-- Currency Switcher -->
            <div style="display: flex; align-items: center; gap: 0.3rem; padding-right: 0.5rem; border-right: 1px solid var(--border-color);">
                <span id="currencyIcon" style="font-size: 0.8rem;">$</span>
                <select id="currencySelect" class="top-bar-select" onchange="convertCurrency(this.value)">
                    <option value="USD" data-symbol="$" data-rate="1">USD</option>
                    <option value="XAF" data-symbol="CFA " data-rate="610">XAF</option>
                    <option value="EUR" data-symbol="€" data-rate="0.92">EUR</option>
                    <option value="GBP" data-symbol="£" data-rate="0.79">GBP</option>
                    <option value="JPY" data-symbol="¥" data-rate="151">JPY</option>
                    <option value="CNY" data-symbol="¥" data-rate="7.2">CNY</option>
                    <option value="CAD" data-symbol="C$" data-rate="1.35">CAD</option>
                    <option value="AUD" data-symbol="A$" data-rate="1.52">AUD</option>
                </select>
            </div>

            <button id="themeToggle" onclick="toggleTheme()" style="background: none; border: none; font-size: 1.1rem; cursor: pointer; padding: 0; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.2) rotate(15deg)'" onmouseout="this.style.transform='scale(1)'">🌙</button>
        </div>
    </div>
    
    <script>
        // Localization
        // Phase 10: 6-Language Universal Localization Engine
        const translations = {
            en: { 
                welcome_msg: "✨ Welcome to TFAC Store", cart: "Cart", profile: "Profile", shop: "Shop",
                login: "Log In", register: "Sign Up", logout: "Log Out", admin_mode: "Admin Dashboard",
                add_to_cart: "Add to Cart", buy_now: "Buy Now", details: "View Details", 
                out_of_stock: "Out of Stock", trending: "Trending", new_arrivals: "New Arrivals",
                search_placeholder: "Search products...", filter: "Filter", all_cats: "All Categories",
                order_history: "Order History", settings: "Settings", save_changes: "Save Changes",
                recent_activity: "Recent Store Activity", users: "Users", products: "Products",
                categories: "Categories", orders: "Orders", dashboard: "Dashboard Overview",
                home: "Home", contact: "Contact", about: "About Us", footer_rights: "All Rights Reserved"
            },
            fr: { 
                welcome_msg: "✨ Bienvenue chez TFAC", cart: "Panier", profile: "Profil", shop: "Boutique",
                login: "Connexion", register: "S'inscrire", logout: "Déconnexion", admin_mode: "Tableau de Bord",
                add_to_cart: "Ajouter au panier", buy_now: "Acheter", details: "Détails", 
                out_of_stock: "Rupture de stock", trending: "Tendances", new_arrivals: "Nouveautés",
                search_placeholder: "Rechercher...", filter: "Filtrer", all_cats: "Toutes Catégories",
                order_history: "Commandes", settings: "Paramètres", save_changes: "Enregistrer",
                recent_activity: "Activité Récente", users: "Utilisateurs", products: "Produits",
                categories: "Catégories", orders: "Commandes", dashboard: "Aperçu Global",
                home: "Accueil", contact: "Contact", about: "À Propos", footer_rights: "Tous Droits Réservés"
            },
            es: { 
                welcome_msg: "✨ Bienvenidos a TFAC", cart: "Carrito", profile: "Perfil", shop: "Tienda",
                login: "Iniciar Sesión", register: "Registrarse", logout: "Cerrar Sesión", admin_mode: "Panel de Control",
                add_to_cart: "Añadir al carrito", buy_now: "Comprar", details: "Ver Detalles", 
                out_of_stock: "Sin Stock", trending: "Tendencias", new_arrivals: "Novedades",
                search_placeholder: "Buscar productos...", filter: "Filtrar", all_cats: "Categorías",
                order_history: "Mis Pedidos", settings: "Ajustes", save_changes: "Guardar",
                recent_activity: "Actividad Reciente", users: "Usuarios", products: "Productos",
                categories: "Categorías", orders: "Pedidos", dashboard: "Vista General",
                home: "Inicio", contact: "Contactar", about: "Nosotros", footer_rights: "Todos los derechos reservados"
            },
            it: {
                welcome_msg: "✨ Benvenuti in TFAC", cart: "Carrello", profile: "Profilo", shop: "Negozio",
                login: "Accedi", register: "Registrati", logout: "Esci", admin_mode: "Pannello Admin",
                add_to_cart: "Aggiungi al carrello", buy_now: "Acquista ora", details: "Dettagli",
                out_of_stock: "Esaurito", trending: "Tendenze", new_arrivals: "Nuovi Arrivi",
                search_placeholder: "Cerca prodotti...", filter: "Filtra", all_cats: "Tutte le Categorie",
                order_history: "Cronologia Ordini", settings: "Impostazioni", save_changes: "Salva Modifiche",
                recent_activity: "Attività Recenti", users: "Utenti", products: "Prodotti",
                categories: "Categorie", orders: "Ordini", dashboard: "Panoramica",
                home: "Home", contact: "Contatti", about: "Chi Siamo", footer_rights: "Tutti i diritti riservati"
            },
            de: {
                welcome_msg: "✨ Willkommen bei TFAC", cart: "Warenkorb", profile: "Profil", shop: "Shop",
                login: "Anmelden", register: "Registrieren", logout: "Abmelden", admin_mode: "Admin-Bereich",
                add_to_cart: "In den Warenkorb", buy_now: "Jetzt Kaufen", details: "Details ansehen",
                out_of_stock: "Ausverkauft", trending: "Trends", new_arrivals: "Neuheiten",
                search_placeholder: "Produkte suchen...", filter: "Filtern", all_cats: "Alle Kategorien",
                order_history: "Bestellverlauf", settings: "Einstellungen", save_changes: "Speichern",
                recent_activity: "Aktivitäten", users: "Benutzer", products: "Produkte",
                categories: "Kategorien", orders: "Bestellungen", dashboard: "Übersicht",
                home: "Home", contact: "Kontakt", about: "Über uns", footer_rights: "Alle Rechte vorbehalten"
            },
            pt: {
                welcome_msg: "✨ Bem-vindo ao TFAC Store", cart: "Carrinho", profile: "Perfil", shop: "Loja",
                login: "Entrar", register: "Cadastrar", logout: "Sair", admin_mode: "Painel Admin",
                add_to_cart: "Adicionar ao carrinho", buy_now: "Comprar agora", details: "Ver detalhes",
                out_of_stock: "Esgotado", trending: "Tendências", new_arrivals: "Novidades",
                search_placeholder: "Buscar produtos...", filter: "Filtrar", all_cats: "Categorias",
                order_history: "Meus Pedidos", settings: "Configurações", save_changes: "Salvar",
                recent_activity: "Atividade", users: "Usuários", products: "Produtos",
                categories: "Categorias", orders: "Pedidos", dashboard: "Visão Geral",
                home: "Início", contact: "Contato", about: "Sobre", footer_rights: "Todos os direitos reservados"
            },
            ja: {
                welcome_msg: "✨ TFACストアへようこそ", cart: "カート", profile: "プロフィール", shop: "ショップ",
                login: "ログイン", register: "新規登録", logout: "ログアウト", admin_mode: "管理パネル",
                add_to_cart: "カートに入れる", buy_now: "今すぐ購入", details: "詳細を見る",
                out_of_stock: "在庫切れ", trending: "トレンド", new_arrivals: "新着商品",
                search_placeholder: "商品を検索...", filter: "フィルター", all_cats: "すべてのカテゴリ",
                order_history: "注文履歴", settings: "設定", save_changes: "変更を保存",
                recent_activity: "最近のアクティビティ", users: "ユーザー", products: "製品",
                categories: "カテゴリ", orders: "注文", dashboard: "ダッシュボード",
                home: "ホーム", contact: "お問い合わせ", about: "私たちについて", footer_rights: "全著作権所有"
            },
            ar: {
                welcome_msg: "✨ مرحبًا بكم في متجر TFAC", cart: "السلة", profile: "الحساب", shop: "المتجر",
                login: "تسجيل الدخول", register: "إنشاء حساب", logout: "خروج", admin_mode: "لوحة التحكم",
                add_to_cart: "أضف للسلة", buy_now: "اشتري الآن", details: "التفاصيل",
                out_of_stock: "نفدت الكمية", trending: "دارج", new_arrivals: "وصل حديثاً",
                search_placeholder: "بحث عن منتجات...", filter: "تصفية", all_cats: "جميع الفئات",
                order_history: "طلباتي", settings: "الإعدادات", save_changes: "حفظ",
                recent_activity: "النشاط الأخير", users: "المستخدمين", products: "المنتجات",
                categories: "الفئات", orders: "الطلبات", dashboard: "نظرة عامة",
                home: "الرئيسية", contact: "اتصل بنا", about: "عنا", footer_rights: "جميع الحقوق محفوظة"
            }
        };

        function changeLanguage(lang) {
            localStorage.setItem('preferred_lang', lang);
            
            // RTL Support for Arabic
            if (lang === 'ar') {
                document.documentElement.setAttribute('dir', 'rtl');
            } else {
                document.documentElement.setAttribute('dir', 'ltr');
            }

            document.querySelectorAll('[data-lang-key]').forEach(el => {
                const key = el.getAttribute('data-lang-key');
                if (translations[lang] && translations[lang][key]) {
                    if (el.tagName === 'INPUT' && el.placeholder) {
                        el.placeholder = translations[lang][key];
                    } else {
                        el.innerText = translations[lang][key];
                    }
                }
            });
        }

        // Theme Toggle
        function toggleTheme() {
            const current = document.documentElement.getAttribute('data-theme');
            const next = current === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            document.getElementById('themeToggle').textContent = next === 'light' ? '☀️' : '🌙';
        }

        // Currency Converter
        function convertCurrency(code) {
            const select = document.getElementById('currencySelect');
            const opt = select.options[select.selectedIndex];
            const rate = parseFloat(opt.dataset.rate);
            const symbol = opt.dataset.symbol;
            
            localStorage.setItem('currency', code);
            localStorage.setItem('currencyRate', rate);
            localStorage.setItem('currencySymbol', symbol);
            document.getElementById('currencyIcon').innerText = symbol.trim();
            
            document.querySelectorAll('[data-price-usd]').forEach(el => {
                const usd = parseFloat(el.dataset.priceUsd);
                const converted = (usd * rate).toFixed(code === 'XAF' ? 0 : 2);
                el.textContent = symbol + converted;
            });
        }
        
        window.addEventListener('DOMContentLoaded', () => {
            // Restore Theme
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.getElementById('themeToggle').textContent = savedTheme === 'light' ? '☀️' : '🌙';

            // Restore Language
            const savedLang = localStorage.getItem('preferred_lang') || 'en';
            document.getElementById('langSelect').value = savedLang;
            changeLanguage(savedLang);

            // Restore Currency
            const savedCurrency = localStorage.getItem('currency') || 'USD';
            document.getElementById('currencySelect').value = savedCurrency;
            convertCurrency(savedCurrency);

            // Notify if just logged in
            if (document.referrer.includes('login.php') && !sessionStorage.getItem('logged_in_notified')) {
                showStoreNotification("Welcome Back!", "Good to see you again at TFAC Store.");
                sessionStorage.setItem('logged_in_notified', 'true');
            }
        });

        // Global Real-time Voice Search Helper
        function startVoiceSearch(targetInputId = 'searchInput', formId = 'searchForm') {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SpeechRecognition) {
                showStoreNotification("Microphone Error", "Voice search is not supported in this browser.");
                return;
            }
            const recognition = new SpeechRecognition();
            const currentLang = localStorage.getItem('preferred_lang') || 'en';
            
            // Map our lang codes to BCP 47
            const langMap = { en: 'en-US', fr: 'fr-FR', es: 'es-ES', it: 'it-IT', de: 'de-DE', pt: 'pt-PT', ja: 'ja-JP', ar: 'ar-SA' };
            recognition.lang = langMap[currentLang] || 'en-US';
            recognition.interimResults = false;
            
            const btn = document.getElementById('voiceBtn');
            if(btn) {
                btn.style.color = '#ef4444';
                btn.textContent = '🔴';
            }
            
            recognition.onresult = (event) => {
                const transcript = event.results[0][0].transcript;
                const input = document.getElementById(targetInputId);
                if (input) {
                    input.value = transcript;
                    if (formId) document.getElementById(formId).submit();
                }
            };
            
            recognition.onend = () => {
                if(btn) {
                    btn.textContent = '🎤';
                    btn.style.color = 'var(--text-muted)';
                }
            };

            recognition.onerror = (e) => {
                console.error("Mic error:", e);
                showStoreNotification("Microphone Error", "Could not hear you. Please check permissions.");
            };

            recognition.start();
        }
    </script>
    
    <main>
        <!-- Container now handled per-page to allow for full-width immersive designs -->
