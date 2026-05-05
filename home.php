<?php
// =============================================
// FILE: home.php
// PURPOSE: Customer dashboard after login
// Shows welcome message, promo banner, recommended foods, and quick reorder
// =============================================

include 'includes/header.php';
if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
include 'includes/db.php';

$user_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];

// Get first name for personalization
$firstName = explode(' ', $fullname)[0];
if(strtolower($firstName) == 'admin') { $firstName = 'Food Lover'; }

// Check if user is new (account created less than 24 hours ago) - for welcome message logic
$user_check = $conn->query("SELECT created_at FROM users WHERE id = $user_id");
$user_data = $user_check->fetch_assoc();
$account_created = strtotime($user_data['created_at']);
$hours_since_signup = (time() - $account_created) / 3600;
$is_new_user = $hours_since_signup < 24;

// Check if user has any past orders
$order_check = $conn->query("SELECT COUNT(*) as count FROM orders WHERE user_id = $user_id");
$has_orders = $order_check->fetch_assoc()['count'] > 0;

// Show welcome message for new users OR those with no orders
$show_welcome = $is_new_user || !$has_orders;

// Fetch recommended foods (limit 4) from database
$recommended = $conn->query("SELECT * FROM foods WHERE status='available' LIMIT 4");
?>

<style>
/* ========== HOME PAGE STYLES ========== */

.welcome-title {
    font-size: clamp(36px, 6vw, 56px);
    font-weight: 800;
    background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 12px;
    letter-spacing: -0.02em;
}

.welcome-subtitle {
    font-size: 18px;
    color: #59413a;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.welcome-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f0e6dd;
    padding: 6px 14px;
    border-radius: 40px;
    font-size: 13px;
    font-weight: 500;
    color: #59413a;
}

.welcome-badge .material-symbols-outlined {
    font-size: 16px;
    color: #872900;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 32px;
    flex-wrap: wrap;
    border-bottom: 2px solid #f0e6dd;
    padding-bottom: 16px;
}

.section-title-wrapper { position: relative; }

.section-title {
    font-size: clamp(28px, 5vw, 38px);
    font-weight: 800;
    letter-spacing: -0.02em;
    margin: 0;
    display: inline-block;
    background: linear-gradient(135deg, #1f1b16 0%, #872900 50%, #ff6b35 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.section-title-accent {
    display: block;
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #872900, #ff6b35);
    border-radius: 4px;
    margin-top: 10px;
}

.section-link {
    color: #872900;
    text-decoration: none;
    font-weight: 700;
    font-size: 16px;
    letter-spacing: 0.3px;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    padding: 8px 0;
    position: relative;
}
.section-link .material-symbols-outlined {
    font-size: 20px;
    transition: transform 0.3s;
    color: #872900;
}
.section-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #872900, #ff6b35);
    transition: width 0.3s ease;
}
.section-link:hover { color: #ff6b35; }
.section-link:hover::after { width: 100%; }
.section-link:hover .material-symbols-outlined {
    transform: translateX(6px);
    color: #ff6b35;
}

.promo-banner {
    position: relative;
    border-radius: 32px;
    margin-bottom: 56px;
    overflow: hidden;
    background-image: url('uploads/wk.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height: 300px;
    display: flex;
    align-items: center;
}

.promo-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.2) 100%);
    border-radius: 32px;
}

.promo-content {
    position: relative;
    z-index: 2;
    padding: 48px 40px;
    color: white;
    width: 100%;
}

.promo-badge {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(4px);
    padding: 6px 14px;
    border-radius: 40px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 16px;
    letter-spacing: 1px;
}

.promo-title {
    font-size: clamp(28px, 5vw, 38px);
    font-weight: 800;
    margin-bottom: 12px;
    letter-spacing: -0.01em;
}

.promo-description {
    font-size: 16px;
    opacity: 0.95;
    max-width: 500px;
    margin-bottom: 24px;
    line-height: 1.5;
}

.btn-white {
    background: white;
    color: #872900;
    border: none;
    padding: 12px 28px;
    border-radius: 40px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.btn-white:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.promo-code {
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(4px);
    padding: 8px 18px;
    border-radius: 40px;
    display: inline-block;
    color: white;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.food-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(0,0,0,0.05);
    transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    display: flex;
    flex-direction: column;
    height: 100%;
}
.food-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 35px -12px rgba(135,41,0,0.2);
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
.food-card:hover .food-card-image img { transform: scale(1.08); }

.food-price {
    font-size: 1.4rem;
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
    transition: all 0.2s;
    margin-top: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.add-to-cart-btn:hover {
    background: #ff6b35;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(255,107,53,0.3);
}

.quick-reorder {
    background: linear-gradient(135deg, #fcf2e9, #f7ede3);
    border-radius: 32px;
    padding: 32px;
    margin-top: 24px;
}

.quick-reorder-inner {
    background: white;
    border-radius: 24px;
    padding: 24px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    transition: all 0.3s;
}
.quick-reorder-inner:hover { box-shadow: 0 8px 20px rgba(0,0,0,0.08); }

.reorder-btn {
    background: transparent;
    border: 1.5px solid #872900;
    color: #872900;
    padding: 10px 24px;
    border-radius: 40px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.reorder-btn:hover {
    background: #872900;
    color: white;
}
.reorder-btn:hover .material-symbols-outlined { transform: translateX(4px); }
</style>

<main style="margin-top: 80px; width: 100%;">
    <div style="max-width: 1580px; margin: 0 auto; padding: 0 24px;">
        
        <!-- Welcome Section - personalized greeting -->
        <div style="margin-bottom: 48px;">
            <h1 class="welcome-title">
                <?php if($show_welcome): ?>
                    Welcome to Chopstop, <?php echo $firstName; ?>!
                <?php else: ?>
                    Welcome back, <?php echo $firstName; ?>!
                <?php endif; ?>
            </h1>
            <div class="welcome-subtitle">
                <span class="welcome-badge">
                    <span class="material-symbols-outlined">restaurant</span>
                    <?php if($show_welcome): ?>Start your culinary journey<?php else: ?>Ready for a taste of home?<?php endif; ?>
                </span>
                <span class="welcome-badge">
                    <span class="material-symbols-outlined">trending_up</span>
                    500+ orders today
                </span>
                <span class="welcome-badge">
                    <span class="material-symbols-outlined">verified</span>
                    Authentic Nigerian cuisine
                </span>
            </div>
        </div>

        <!-- Promo Banner -->
        <div class="promo-banner">
            <div class="promo-overlay"></div>
            <div class="promo-content">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px;">
                    <div>
                        <div class="promo-badge">WEEKEND SPECIAL</div>
                        <h2 class="promo-title">20% Off Weekend Specials</h2>
                        <p class="promo-description">Enjoy premium West African flavors delivered to your door this weekend.</p>
                        <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                            <span class="promo-code">Use code: WEEKEND20</span>
                            <button onclick="location.href='menu.php'" class="btn-white">
                                Order Now 
                                <span class="material-symbols-outlined">arrow_forward</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recommended for You Section -->
        <div class="section-header">
            <div class="section-title-wrapper">
                <h2 class="section-title">Recommended for You</h2>
                <div class="section-title-accent"></div>
            </div>
            <a href="menu.php" class="section-link">
                Explore full menu
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>

        <!-- Food Grid - Shows recommended items from database -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 32px; margin-bottom: 56px;">
            <?php while($food = $recommended->fetch_assoc()): 
                $imagePath = 'uploads/' . $food['image'];
                $hasImage = !empty($food['image']) && file_exists($imagePath);
            ?>
            <div class="food-card">
                <div class="food-card-image">
                    <?php if($hasImage): ?>
                        <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($food['name']); ?>">
                    <?php else: ?>
                        <div style="width:100%; height:100%; background: linear-gradient(135deg, #f0e6dd, #e1bfb5); display: flex; align-items: center; justify-content: center;">
                            <span class="material-symbols-outlined" style="font-size: 64px; color: #872900;">restaurant</span>
                        </div>
                    <?php endif; ?>
                    <div style="position: absolute; top: 16px; left: 16px; display: flex; gap: 8px;">
                        <?php if($food['category'] == 'Rice' || $food['name'] == 'Jollof Rice'): ?>
                        <span style="background: rgba(255,255,255,0.95); padding: 6px 14px; border-radius: 30px; font-size: 12px; font-weight: 700; color: #872900;">Signature</span>
                        <span style="background: rgba(255,255,255,0.95); padding: 6px 14px; border-radius: 30px; font-size: 12px; font-weight: 700; color: #872900;">Popular</span>
                        <?php else: ?>
                        <span style="background: rgba(255,255,255,0.95); padding: 6px 14px; border-radius: 30px; font-size: 12px; font-weight: 600; color: #872900;"><?php echo htmlspecialchars($food['category']); ?></span>
                        <?php endif; ?>
                    </div>
                    <div style="position: absolute; bottom: 12px; right: 12px; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); color: white; padding: 4px 10px; border-radius: 20px; font-size: 11px; display: flex; align-items: center; gap: 4px;">
                        <span class="material-symbols-outlined" style="font-size: 14px;">delivery</span>
                        25-35 min
                    </div>
                </div>
                <div style="padding: 24px; display: flex; flex-direction: column; flex: 1;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; flex-wrap: wrap;">
                        <h3 style="font-size: 1.35rem; font-weight: 800; margin: 0; letter-spacing: -0.3px;"><?php echo htmlspecialchars($food['name']); ?></h3>
                        <span class="food-price">₦<?php echo number_format($food['price']); ?></span>
                    </div>
                    
                    <!-- Star Rating (static for demo) -->
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                        <div style="display: flex; gap: 3px;">
                            <span class="material-symbols-outlined" style="color: #f7b32b; font-size: 16px;">star</span>
                            <span class="material-symbols-outlined" style="color: #f7b32b; font-size: 16px;">star</span>
                            <span class="material-symbols-outlined" style="color: #f7b32b; font-size: 16px;">star</span>
                            <span class="material-symbols-outlined" style="color: #f7b32b; font-size: 16px;">star</span>
                            <span class="material-symbols-outlined" style="color: #f7b32b; font-size: 16px;">star_half</span>
                        </div>
                        <span style="font-size: 12px; color: #8d7168;">(4.8 · 120+ reviews)</span>
                    </div>
                    
                    <p style="color: #59413a; margin-bottom: 20px; line-height: 1.5; font-size: 14px; flex: 1;"><?php echo substr(htmlspecialchars($food['description']), 0, 85); ?>...</p>
                    
                    <!-- Add to Cart button - uses database API -->
                    <button class="add-to-cart-btn" data-id="<?php echo $food['id']; ?>">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Quick Reorder Section -->
        <div class="quick-reorder">
            <div class="quick-reorder-inner">
                <div>
                    <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 4px; display: flex; align-items: center; gap: 8px;">
                        <span class="material-symbols-outlined" style="color: #872900;">history</span>
                        Quick Reorder
                    </h3>
                    <p style="color: #8d7168; font-size: 13px;">Classic Party Jollof (x2), Beef Suya • Delivered on Oct 24, 2024</p>
                </div>
                <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap;">
                    <span style="font-size: 1.5rem; font-weight: 800; color: #872900;">₦48,500</span>
                    <button onclick="location.href='menu.php'" class="reorder-btn">
                        Reorder
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
// =============================================
// HOME PAGE JAVASCRIPT - Database Cart Integration
// =============================================

// Load cart count from database to update navbar badge
async function loadCartCount() {
    try {
        const response = await fetch('api/cart.php');
        const data = await response.json();
        if(data.success && data.cart) {
            const total = data.cart.reduce((sum, item) => sum + Number(item.quantity), 0);
            const badge = document.getElementById('cartCount');
            if(badge) {
                if(total > 0) {
                    badge.innerText = total.toString();
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            }
        }
    } catch(e) { console.error('Error loading cart:', e); }
}

// Add to cart using database API
async function addToCart(foodId) {
    try {
        const response = await fetch('api/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ food_id: parseInt(foodId), quantity: 1 })
        });
        const data = await response.json();
        if(data.success === true) {
            await loadCartCount();
            return true;
        }
        return false;
    } catch(e) {
        console.error('Error adding to cart:', e);
        return false;
    }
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
    
    if(success) {
        btn.innerHTML = '<span class="material-symbols-outlined">check</span> Added!';
        btn.style.background = '#2ec4b6';
    } else {
        btn.innerHTML = originalHTML;
        btn.style.background = '#872900';
        alert('Error adding to cart. Please try again.');
    }
    
    setTimeout(() => {
        if(btn.innerHTML !== originalHTML) {
            btn.innerHTML = originalHTML;
            btn.style.background = '#872900';
            btn.disabled = false;
        }
    }, 1500);
}

// Attach event listeners to all add-to-cart buttons
document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
    btn.removeEventListener('click', handleAddToCart);
    btn.addEventListener('click', handleAddToCart);
});

// Load cart count on page load
loadCartCount();
</script>

<?php include 'includes/footer.php'; ?>