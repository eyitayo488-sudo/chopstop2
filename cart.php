<?php
// =============================================
// FILE: cart.php
// PURPOSE: Shopping cart page - displays items from database cart
// Users can update quantities, remove items, apply promo code, and proceed to checkout
// Cart data is stored in database (not localStorage) - each user has their own cart
// =============================================

include 'includes/header.php';
if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
include 'includes/db.php';
?>

<style>
/* ========== CART PAGE STYLES ========== */

.cart-header-title {
    font-size: clamp(36px, 6vw, 52px);
    font-weight: 800;
    background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 12px;
    letter-spacing: -0.02em;
}

.header-accent {
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #872900, #ff6b35);
    border-radius: 4px;
    margin: 16px 0 20px 0;
}

.cart-subtitle-wrapper {
    max-width: 600px;
    margin: 0 0 32px 0;
    position: relative;
}

.cart-subtitle-text {
    font-size: 16px;
    line-height: 1.6;
    color: #59413a;
    font-weight: 450;
    letter-spacing: -0.2px;
}

.subtitle-quote {
    color: #e1bfb5;
    margin-right: 6px;
    font-size: 16px;
    vertical-align: middle;
}

/* Desktop layout: side-by-side */
@media (min-width: 769px) {
    .cart-layout {
        display: grid !important;
        grid-template-columns: 1fr 0.8fr !important;
        gap: 40px !important;
        flex-direction: unset !important;
    }
    .summary-card { position: sticky; top: 100px; }
}

/* Mobile layout: stacked */
@media (max-width: 768px) {
    .cart-item-card { flex-direction: column !important; align-items: flex-start !important; }
    .cart-item-image { width: 100% !important; height: 160px !important; }
    .cart-item-actions { width: 100% !important; justify-content: space-between !important; }
    .summary-card { margin-top: 20px; }
}

.cart-item-card {
    transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
}
.cart-item-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.1);
}

/* Quantity buttons */
.qty-btn {
    transition: all 0.2s ease;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.qty-btn:hover {
    background-color: #e1bfb5;
    transform: scale(1.1);
}

/* Remove button */
.remove-btn {
    transition: all 0.2s ease;
    cursor: pointer;
    padding: 8px 12px;
    border-radius: 40px;
}
.remove-btn:hover {
    background-color: #ffe0e0;
    color: #e71d36 !important;
}

/* Apply promo button */
.apply-btn {
    transition: all 0.2s ease;
    cursor: pointer;
}
.apply-btn:hover {
    background: #872900 !important;
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(135,41,0,0.25);
}

/* Checkout button */
.checkout-btn {
    transition: all 0.2s ease;
    cursor: pointer;
}
.checkout-btn:hover {
    background: #ff6b35 !important;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(255,107,53,0.35);
}

.promo-input {
    transition: all 0.2s ease;
}
.promo-input:focus {
    outline: none;
    border-color: #872900;
    box-shadow: 0 0 0 3px rgba(135,41,0,0.1);
    transform: translateY(-1px);
}
</style>

<main style="margin-top: 90px; min-height: 80vh;">
<div style="max-width: 1580px; margin: 0 auto; padding: 0 16px 60px 16px;">

    <!-- Header -->
    <div>
        <h1 class="cart-header-title">Your Cart</h1>
        <div class="header-accent"></div>
        <div class="cart-subtitle-wrapper">
            <p class="cart-subtitle-text">
                <span class="subtitle-quote">❝</span> 
                Review your curated selection of authentic Nigerian flavors.
                <span class="subtitle-quote" style="transform: rotate(180deg); display: inline-block;">❝</span>
            </p>
        </div>
    </div>

    <!-- Cart Layout -->
    <div class="cart-layout" style="display: flex; flex-direction: column; gap: 32px;">
        
        <!-- LEFT: Cart Items Container -->
        <div id="cartItemsContainer" style="width: 100%;"></div>

        <!-- RIGHT: Order Summary -->
        <div id="summaryContainer" style="width: 100%;">
            <div class="summary-card" style="background: white; border-radius: 28px; padding: 28px; box-shadow: 0 8px 24px rgba(0,0,0,0.04); border: 1px solid #f0ece8;">
                <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 24px;">Order Summary</h3>
                
                <div style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 14px;">
                        <span style="color: #59413a;">Subtotal</span>
                        <span id="cartSubtotal" style="font-weight: 600;">₦0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 14px;">
                        <span style="color: #59413a;">Delivery Fee</span>
                        <span>₦1,500</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 14px;">
                        <span style="color: #59413a;">Service Charge</span>
                        <span>₦500</span>
                    </div>
                </div>
                
                <!-- Total -->
                <div style="border-top: 1px solid #e1bfb5; padding-top: 18px; margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="font-size: 1.4rem; font-weight: 800;">Total</span>
                        <span id="cartTotal" style="font-size: 1.4rem; font-weight: 800; color: #872900;">₦0</span>
                    </div>
                </div>
                
                <!-- Promo Code Input -->
                <div style="margin-bottom: 24px;">
                    <label style="font-size: 12px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; display: block; margin-bottom: 10px;">PROMO CODE</label>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <input type="text" id="promoCode" class="promo-input" placeholder="WEEKEND20" style="flex: 1; min-width: 150px; padding: 14px 18px; border: 1px solid #e1bfb5; border-radius: 40px; font-size: 14px;">
                        <button id="applyPromoBtn" class="apply-btn" style="background: transparent; border: 1.5px solid #872900; color: #872900; padding: 12px 24px; border-radius: 40px; font-weight: 700; cursor: pointer;">Apply</button>
                    </div>
                </div>
                
                <!-- Proceed to Checkout Button -->
                <button id="proceedCheckoutBtn" class="checkout-btn" style="width: 100%; background: #872900; color: white; border: none; padding: 16px; border-radius: 40px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    Proceed to Checkout
                    <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                </button>
            </div>
        </div>
    </div>
</div>
</main>

<script>
// =============================================
// CART PAGE JAVASCRIPT - Database Cart Operations
// =============================================

// Load cart from DATABASE
async function loadCart() {
    const container = document.getElementById('cartItemsContainer');
    let subtotal = 0;
    
    try {
        const response = await fetch('api/cart.php');
        const data = await response.json();
        
        if(!data.success || !data.cart || data.cart.length === 0) {
            container.innerHTML = `
                <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 28px; border: 1px solid #f0ece8;">
                    <span class="material-symbols-outlined" style="font-size: 74px; color: #c4b5a8;">shopping_cart</span>
                    <h3 style="margin-top: 16px; font-size: 1.5rem; font-weight: 700;">Your cart is empty</h3>
                    <p style="color: #59413a; margin-top: 8px;">Add some delicious Nigerian dishes to get started</p>
                    <button onclick="location.href='menu.php'" style="background: #872900; color: white; border: none; padding: 14px 32px; border-radius: 40px; font-weight: 600; margin-top: 28px; cursor: pointer;">Browse Menu →</button>
                </div>
            `;
            document.getElementById('cartSubtotal').innerText = '₦0';
            document.getElementById('cartTotal').innerText = '₦0';
            document.getElementById('proceedCheckoutBtn').disabled = true;
            return;
        }
        
        container.innerHTML = data.cart.map((item, index) => {
            const quantity = Number(item.quantity);
            const price = Number(item.price);
            const itemTotal = price * quantity;
            subtotal += itemTotal;
            const imagePath = item.image ? `uploads/${item.image}` : null;
            
            return `
                <div class="cart-item-card" style="display: flex; gap: 18px; background: white; border-radius: 24px; padding: 20px; margin-bottom: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); border: 1px solid #f0ece8;">
                    ${imagePath ? 
                        `<img src="${imagePath}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 20px; flex-shrink: 0;" alt="${escapeHtml(item.name)}">` : 
                        `<div style="width: 100px; height: 100px; background: linear-gradient(135deg, #f0e6dd, #e1bfb5); border-radius: 20px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                            <span style="color:#872900; font-size: 36px;">🍽️</span>
                        </div>`
                    }
                    <div style="flex: 1;">
                        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px;">
                            <h3 style="font-size: 1.2rem; font-weight: 800; margin: 0;">${escapeHtml(item.name)}</h3>
                            <span style="font-weight: 800; color: #872900; font-size: 1.1rem;">₦${itemTotal.toLocaleString()}</span>
                        </div>
                        <p style="color: #8d7168; font-size: 13px; margin: 8px 0;">Premium quality • Authentic recipe</p>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 14px; flex-wrap: wrap; gap: 12px;">
                            <div style="display: flex; align-items: center; gap: 16px; background: #f8f3ef; padding: 6px 16px; border-radius: 40px;">
                                <button class="qty-minus qty-btn" data-id="${item.food_id}" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #872900;">−</button>
                                <span class="qty-display" style="min-width: 35px; text-align: center; font-weight: 600;">${quantity}</span>
                                <button class="qty-plus qty-btn" data-id="${item.food_id}" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #872900;">+</button>
                            </div>
                            <button class="remove-item" data-id="${item.food_id}" style="background: none; border: none; color: #ba1a1a; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500; padding: 8px 12px; border-radius: 40px;">
                                <span class="material-symbols-outlined" style="font-size: 18px;">delete</span>
                                Remove
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
        
        const delivery = 1500;
        const service = 500;
        const total = subtotal + delivery + service;
        
        document.getElementById('cartSubtotal').innerText = `₦${subtotal.toLocaleString()}`;
        document.getElementById('cartTotal').innerText = `₦${total.toLocaleString()}`;
        document.getElementById('proceedCheckoutBtn').disabled = false;
        
        // Attach quantity and remove event handlers
        document.querySelectorAll('.qty-plus').forEach(btn => {
            btn.onclick = () => updateQuantity(btn.dataset.id, 1);
        });
        document.querySelectorAll('.qty-minus').forEach(btn => {
            btn.onclick = () => updateQuantity(btn.dataset.id, -1);
        });
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.onclick = () => removeItem(btn.dataset.id);
        });
        
    } catch(e) {
        console.error('Error loading cart:', e);
        container.innerHTML = '<p style="text-align:center;">Error loading cart. Please refresh.</p>';
    }
}

// Update item quantity in database
async function updateQuantity(foodId, delta) {
    try {
        const response = await fetch('api/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ food_id: parseInt(foodId), quantity: delta })
        });
        const data = await response.json();
        if(data.success) {
            await loadCart();
            await updateNavbarBadge();
        }
    } catch(e) { console.error('Error updating quantity:', e); }
}

// Remove item from cart
async function removeItem(foodId) {
    try {
        const response = await fetch('api/cart.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ food_id: parseInt(foodId) })
        });
        const data = await response.json();
        if(data.success) {
            await loadCart();
            await updateNavbarBadge();
        }
    } catch(e) { console.error('Error removing item:', e); }
}

// Update navbar cart badge after cart changes
async function updateNavbarBadge() {
    const badge = document.getElementById('cartCount');
    if (!badge) return;
    
    try {
        const response = await fetch('api/cart.php');
        const data = await response.json();
        if (data.success && data.cart) {
            const total = data.cart.reduce((sum, item) => sum + Number(item.quantity), 0);
            if (total > 0) {
                badge.innerText = total.toString();
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        }
    } catch(e) { console.error('Error updating badge:', e); }
}

// Helper: Escape HTML
function escapeHtml(str) {
    if(!str) return '';
    return str.replace(/[&<>]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;'})[m]);
}

// Promo code button
document.getElementById('applyPromoBtn').onclick = () => {
    const code = document.getElementById('promoCode').value;
    alert(code === 'WEEKEND20' ? '✓ Promo applied! 20% off your order' : 'Invalid promo code. Try WEEKEND20');
};

// Proceed to checkout button
document.getElementById('proceedCheckoutBtn').onclick = () => {
    window.location.href = 'checkout.php';
};

// Initialize cart page
loadCart();
</script>

<?php include 'includes/footer.php'; ?>