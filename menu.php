<?php
// =============================================
// FILE: menu.php
// PURPOSE: Display all food items with search, filter, and add to cart
// Users can search by name/description, filter by category (Rice, Soups, Grills, Drinks)
// Cart uses database API (not localStorage)
// =============================================

include 'includes/header.php';
include 'includes/db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<style>
    /* Header accent line */
    .header-accent {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #872900, #ff6b35);
        border-radius: 4px;
        margin: 16px auto 0;
    }

    /* Filter chips with orange hover */
    .filter-chip {
        transition: all 0.2s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        cursor: pointer;
        font-weight: 600;
    }

    .filter-chip:hover {
        transform: translateY(-2px);
        background: #ff6b35 !important;
        color: white !important;
        box-shadow: 0 6px 14px rgba(255, 107, 53, 0.3);
    }

    .filter-chip.active {
        background: #872900 !important;
        color: white !important;
        border: none !important;
        box-shadow: 0 4px 10px rgba(135, 41, 0, 0.2);
    }

    .search-input {
        transition: all 0.2s ease;
    }

    .search-input:focus {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(135, 41, 0, 0.12);
        border-color: #872900;
    }

    .food-card {
        background: white;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
        transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .food-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 35px -12px rgba(135, 41, 0, 0.2);
    }

    .food-card-image {
        height: 220px;
        position: relative;
        flex-shrink: 0;
        overflow: hidden;
    }

    .food-card-image img {
        transition: transform 0.5s ease;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .food-card:hover .food-card-image img {
        transform: scale(1.08);
    }

    .food-card-price {
        font-size: 1.35rem;
        font-weight: 800;
        color: #872900;
    }

    .add-to-cart-btn {
        width: 100%;
        background: #872900;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 40px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
    }

    .add-to-cart-btn:hover {
        background: #ff6b35;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(255, 107, 53, 0.3);
    }

    .add-to-cart-btn:active {
        transform: translateY(1px);
    }

    .star-rating {
        display: flex;
        align-items: center;
        gap: 4px;
        margin-bottom: 12px;
    }

    .star-icon {
        color: #f7b32b;
        font-size: 16px;
    }

    .category-badge {
        background: rgba(255, 255, 255, 0.95);
        color: #872900;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .delivery-badge {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(4px);
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
</style>

<main style="margin-top: 90px; min-height: 80vh;">
    <div style="max-width: 1580px; margin: 0 auto; padding: 0 24px;">

        <!-- Header Section - Our Menu with inline gradient -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: clamp(36px, 6vw, 52px); font-weight: 800; margin-bottom: 12px; letter-spacing: -0.02em;">
                <span style="background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%); -webkit-background-clip: text; background-clip: text; color: transparent;">Our Menu</span>
            </h1>
            <div class="header-accent"></div>

            <div style="max-width: 650px; margin: 24px auto 0; position: relative;">
                <span class="material-symbols-outlined" style="position: absolute; top: -20px; left: -30px; font-size: 36px; color: #872900; opacity: 0.3;">restaurant_menu</span>
                <p style="font-size: 17px; line-height: 1.6; color: #59413a; font-weight: 500; letter-spacing: -0.2px;">
                    Ready to satisfy your cravings? Browse our collection of authentic Nigerian dishes and place your order for a delicious meal delivered straight to your door.
                </p>
                <span class="material-symbols-outlined" style="position: absolute; bottom: -20px; right: -30px; font-size: 36px; color: #872900; opacity: 0.3; transform: rotate(180deg);">restaurant_menu</span>
            </div>
        </div>

        <!-- Search Bar -->
        <div style="max-width: 600px; margin: 0 auto 32px auto; position: relative;">
            <span class="material-symbols-outlined" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #8d7168;">search</span>
            <input type="text" id="searchInput" class="search-input" placeholder="Search for dishes, ingredients, or categories..." style="width: 100%; padding: 16px 20px 16px 52px; border: 1px solid #e1bfb5; border-radius: 60px; font-size: 16px; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
        </div>

        <!-- Category Filter Chips -->
        <!-- Dynamic Filter Chips from Database -->
        <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; margin-bottom: 48px;">
            <button class="filter-chip active" data-cat="all" style="background: #872900; color: white; border: none; padding: 10px 24px; border-radius: 40px; font-weight: 600; cursor: pointer;">All Dishes</button>
            <?php
            $cats = $conn->query("SELECT name FROM categories ORDER BY name ASC");
            while ($cat = $cats->fetch_assoc()):
            ?>
                <button class="filter-chip" data-cat="<?php echo $cat['name']; ?>" style="background: white; border: 1px solid #e1bfb5; color: #4a3b32; padding: 10px 24px; border-radius: 40px; font-weight: 600; cursor: pointer;"><?php echo $cat['name']; ?></button>
            <?php endwhile; ?>
        </div>

        <!-- Menu Grid - Loaded via JavaScript -->
        <div id="menuGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 32px; margin-bottom: 60px;"></div>

        <!-- Loading Spinner -->
        <div id="loadingState" style="text-align: center; padding: 60px;">
            <div style="width: 50px; height: 50px; border: 3px solid #e1bfb5; border-top-color: #872900; border-radius: 50%; margin: 0 auto 20px; animation: spin 1s linear infinite;"></div>
            <p style="color: #59413a;">Loading delicious meals...</p>
        </div>

        <!-- Empty State (no results) -->
        <div id="emptyState" style="text-align: center; padding: 60px; display: none;">
            <span class="material-symbols-outlined" style="font-size: 64px; color: #8d7168;">restaurant</span>
            <h3 style="margin-top: 16px; font-size: 24px; font-weight: 700; color: #1f1b16;">No dishes found</h3>
            <p style="color: #59413a; margin-top: 8px;">Try adjusting your search or filter</p>
        </div>

    </div>
</main>

<script>
    // =============================================
    // MENU PAGE JAVASCRIPT - Dynamic food loading
    // =============================================

    let allFoods = [];
    let currentFilter = 'all';
    let currentSearch = '';

    // Load cart count from database to update navbar badge
    async function loadCartCount() {
        try {
            const response = await fetch('api/cart.php');
            const data = await response.json();
            if (data.success && data.cart) {
                const total = data.cart.reduce((sum, item) => sum + Number(item.quantity), 0);
                const badge = document.getElementById('cartCount');
                if (badge) {
                    if (total > 0) {
                        badge.innerText = total.toString();
                        badge.style.display = 'flex';
                    } else {
                        badge.innerText = '0';
                        badge.style.display = 'none';
                    }
                }
            }
        } catch (e) {
            console.error('Error loading cart:', e);
        }
    }

    // Add to cart using database API
    async function addToCart(foodId) {
        try {
            const response = await fetch('api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    food_id: parseInt(foodId),
                    quantity: 1
                })
            });
            const data = await response.json();
            if (data.success === true) {
                await loadCartCount();
                return true;
            }
            return false;
        } catch (e) {
            console.error('Error adding to cart:', e);
            return false;
        }
    }

    // Load foods from API
    async function loadFoods() {
        document.getElementById('loadingState').style.display = 'block';
        document.getElementById('menuGrid').style.display = 'none';
        document.getElementById('emptyState').style.display = 'none';
        try {
            const response = await fetch('api/foods.php');
            allFoods = await response.json();
            renderMenu();
            await loadCartCount();
        } catch (error) {
            console.error('Error loading foods:', error);
            allFoods = [];
            renderMenu();
        }
    }

    // Render menu based on current search and filter
    function renderMenu() {
        let filtered = allFoods.filter(food => {
            const matchesSearch = food.name.toLowerCase().includes(currentSearch.toLowerCase()) ||
                (food.description && food.description.toLowerCase().includes(currentSearch.toLowerCase()));
            const matchesFilter = currentFilter === 'all' || food.category === currentFilter;
            return matchesSearch && matchesFilter;
        });

        const grid = document.getElementById('menuGrid');
        const loadingState = document.getElementById('loadingState');
        const emptyState = document.getElementById('emptyState');

        if (filtered.length === 0) {
            loadingState.style.display = 'none';
            grid.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        loadingState.style.display = 'none';
        emptyState.style.display = 'none';
        grid.style.display = 'grid';

        grid.innerHTML = filtered.map(food => {
            const imagePath = food.image ? `uploads/${food.image}` : null;
            return `
        <div class="food-card">
            <div class="food-card-image">
                ${imagePath ? `<img src="${imagePath}" alt="${escapeHtml(food.name)}">` : `<div style="width:100%; height:100%; background: linear-gradient(135deg, #f0e6dd, #e1bfb5); display: flex; align-items: center; justify-content: center;"><span class="material-symbols-outlined" style="font-size: 64px; color: #872900;">restaurant</span></div>`}
                <div style="position: absolute; top: 16px; left: 16px;"><span class="category-badge">${food.category || 'Special'}</span></div>
                <div class="delivery-badge"><span class="material-symbols-outlined" style="font-size: 14px;">delivery</span>25-35 min</div>
            </div>
            <div style="padding: 24px; display: flex; flex-direction: column; flex: 1;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <h3 style="font-size: 1.35rem; font-weight: 800; margin: 0;">${escapeHtml(food.name)}</h3>
                    <span class="food-card-price">₦${Number(food.price).toLocaleString()}</span>
                </div>
                <div class="star-rating">
                    <span class="material-symbols-outlined star-icon">star</span>
                    <span class="material-symbols-outlined star-icon">star</span>
                    <span class="material-symbols-outlined star-icon">star</span>
                    <span class="material-symbols-outlined star-icon">star</span>
                    <span class="material-symbols-outlined star-icon">star_half</span>
                    <span style="font-size: 12px; color: #8d7168; margin-left: 8px;">(4.8 · 120+ reviews)</span>
                </div>
                <p style="color: #59413a; margin-bottom: 20px; line-height: 1.5; font-size: 14px; flex: 1;">${escapeHtml(food.description ? food.description.substring(0, 100) : '')}${food.description && food.description.length > 100 ? '...' : ''}</p>
                <button class="add-to-cart-btn" data-id="${food.id}">
                    <span class="material-symbols-outlined">shopping_cart</span> Add to Cart
                </button>
            </div>
        </div>`;
        }).join('');
        attachCartEvents();
    }

    // Helper: Escape HTML to prevent XSS
    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, m => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;'
        })[m]);
    }

    // Attach click events to all Add to Cart buttons
    function attachCartEvents() {
        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            btn.removeEventListener('click', handleAddToCart);
            btn.addEventListener('click', handleAddToCart);
        });
    }

    // Handle Add to Cart button click
    async function handleAddToCart(e) {
        const btn = e.currentTarget;
        const id = btn.dataset.id;
        const originalHTML = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '<span class="material-symbols-outlined">hourglass_top</span> Adding...';
        btn.style.background = '#ff6b35';

        const success = await addToCart(id);

        if (success) {
            btn.innerHTML = '<span class="material-symbols-outlined">check</span> Added!';
            btn.style.background = '#2ec4b6';
            await loadCartCount();
        } else {
            btn.innerHTML = originalHTML;
            btn.style.background = '#872900';
            alert('Error adding to cart. Please try again.');
        }

        setTimeout(() => {
            if (btn.innerHTML !== originalHTML) {
                btn.innerHTML = originalHTML;
                btn.style.background = '#872900';
                btn.disabled = false;
            }
        }, 1500);
    }

    // Search input event listener
    document.getElementById('searchInput').addEventListener('input', function(e) {
        currentSearch = e.target.value;
        renderMenu();
    });

    // Filter chip click event listeners
    document.querySelectorAll('.filter-chip').forEach(chip => {
        chip.addEventListener('click', function() {
            document.querySelectorAll('.filter-chip').forEach(c => {
                c.classList.remove('active');
                c.style.background = '';
                c.style.color = '';
                c.style.border = '';
            });
            this.classList.add('active');
            this.style.background = '#872900';
            this.style.color = 'white';
            this.style.border = 'none';
            currentFilter = this.dataset.cat;
            renderMenu();
        });
    });

    // Initialize page
    loadFoods();
</script>

<?php include 'includes/footer.php'; ?>