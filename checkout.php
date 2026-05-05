<?php
// =============================================
// FILE: checkout.php
// PURPOSE: Customer checkout - collects delivery address and payment method
// Cart is loaded from DATABASE (same as cart.php and menu.php)
// After successful order, cart is cleared and user is redirected to order_success.php
// =============================================

include 'includes/header.php';
if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
include 'includes/db.php';

// Fetch all foods for image mapping
$foodImages = [];
$result = $conn->query("SELECT id, name, image FROM foods");
while($row = $result->fetch_assoc()) {
    $foodImages[$row['name']] = $row['image'];
}
?>

<style>
/* ========== CHECKOUT PAGE STYLES ========== */

/* Continue Shopping button */
.btn-continue {
    background: #872900;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 40px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-block;
}
.btn-continue:hover {
    background: #ff6b35;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(255,107,53,0.3);
}

/* Place Order button */
.btn-place-order {
    width: 100%;
    background: #872900;
    color: white;
    border: none;
    padding: 18px;
    border-radius: 40px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 16px;
}
.btn-place-order:hover {
    background: #ff6b35;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255,107,53,0.35);
}
.btn-place-order:active { transform: translateY(0); }
.btn-place-order:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
    opacity: 0.6;
}

/* Empty cart message */
.empty-cart-message {
    text-align: center;
    padding: 40px 20px;
}
.empty-cart-message p { margin-bottom: 16px; color: #59413a; }

/* Form input styles */
.checkout-input {
    width: 100%;
    padding: 14px 18px;
    border: 1.5px solid #e1bfb5;
    border-radius: 20px;
    font-size: 16px;
    font-family: inherit;
    background: white;
    transition: all 0.2s ease;
    color: #1f1b16;
}
.checkout-input:focus {
    outline: none;
    border-color: #872900;
    box-shadow: 0 0 0 3px rgba(135,41,0,0.1);
    transform: translateY(-1px);
}
.checkout-input::placeholder { color: #c4b5a8; font-size: 14px; }

.checkout-textarea {
    width: 100%;
    padding: 14px 18px;
    border: 1.5px solid #e1bfb5;
    border-radius: 20px;
    font-size: 16px;
    font-family: inherit;
    background: white;
    transition: all 0.2s ease;
    resize: vertical;
    color: #1f1b16;
}
.checkout-textarea:focus {
    outline: none;
    border-color: #872900;
    box-shadow: 0 0 0 3px rgba(135,41,0,0.1);
    transform: translateY(-1px);
}
.checkout-textarea::placeholder { color: #c4b5a8; font-size: 14px; }

.input-label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: #59413a;
    margin-bottom: 8px;
}
</style>

<main style="margin-top: 90px; min-height: 80vh;">
<div style="max-width: 1280px; margin: 0 auto; padding: 0 24px 60px 24px;">

    <!-- Header with back button -->
    <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 40px;">
        <button onclick="history.back()" style="background: none; border: none; cursor: pointer;">
            <span class="material-symbols-outlined" style="font-size: 28px;">arrow_back</span>
        </button>
        <h1 class="headline-xl" style="color: var(--primary);">Secure Checkout</h1>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 40px;">
        
        <!-- ============================================= -->
        <!-- LEFT COLUMN: Delivery Address & Payment Method -->
        <!-- ============================================= -->
        <div>
            <!-- Delivery Address Card -->
            <div class="card" style="background: white; border-radius: 28px; padding: 28px; margin-bottom: 28px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                    <span class="material-symbols-outlined" style="color: var(--primary);">location_on</span>
                    <h3 class="headline-md" style="font-size: 1.3rem;">Delivery Address</h3>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <div>
                        <label class="input-label">STREET ADDRESS</label>
                        <input type="text" id="address" class="checkout-input" placeholder="e.g. 124 Victoria Island Way">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label class="input-label">CITY</label>
                            <input type="text" id="city" class="checkout-input" placeholder="e.g. Lagos">
                        </div>
                        <div>
                            <label class="input-label">STATE / REGION</label>
                            <input type="text" id="state" class="checkout-input" placeholder="e.g. LA">
                        </div>
                    </div>
                    <div>
                        <label class="input-label">NOTE FOR RIDER (OPTIONAL)</label>
                        <textarea id="note" class="checkout-textarea" rows="3" placeholder="Any specific instructions for finding your location..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Payment Method Card -->
            <div class="card" style="background: white; border-radius: 28px; padding: 28px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                    <span class="material-symbols-outlined" style="color: var(--primary);">payments</span>
                    <h3 class="headline-md" style="font-size: 1.3rem;">Payment Method</h3>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <label style="display: flex; align-items: center; gap: 14px; padding: 16px; background: var(--surface-container-low); border-radius: 20px; cursor: pointer; border: 2px solid var(--primary);">
                        <input type="radio" name="payment_method" value="credit_card" checked style="width: 20px; height: 20px;">
                        <div style="flex: 1;">
                            <span style="font-weight: 600;">Credit / Debit Card</span>
                            <span style="display: block; font-size: 12px; color: var(--outline);">Visa, Mastercard, Verve</span>
                        </div>
                        <span class="material-symbols-outlined" style="color: var(--outline);">credit_card</span>
                    </label>
                    
                    <label style="display: flex; align-items: center; gap: 14px; padding: 16px; background: white; border: 1px solid var(--outline-variant); border-radius: 20px; cursor: pointer;">
                        <input type="radio" name="payment_method" value="bank_transfer" style="width: 20px; height: 20px;">
                        <div style="flex: 1;">
                            <span style="font-weight: 600;">Bank Transfer</span>
                            <span style="display: block; font-size: 12px; color: var(--outline);">Direct transfer via app or USSD</span>
                        </div>
                        <span class="material-symbols-outlined" style="color: var(--outline);">account_balance</span>
                    </label>
                    
                    <label style="display: flex; align-items: center; gap: 14px; padding: 16px; background: white; border: 1px solid var(--outline-variant); border-radius: 20px; cursor: pointer;">
                        <input type="radio" name="payment_method" value="pay_on_delivery" style="width: 20px; height: 20px;">
                        <div style="flex: 1;">
                            <span style="font-weight: 600;">Pay on Delivery</span>
                            <span style="display: block; font-size: 12px; color: var(--outline);">Cash or POS at your doorstep</span>
                        </div>
                        <span class="material-symbols-outlined" style="color: var(--outline);">local_shipping</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- ============================================= -->
        <!-- RIGHT COLUMN: Order Summary -->
        <!-- ============================================= -->
        <div>
            <div class="card" style="background: white; border-radius: 28px; padding: 28px; position: sticky; top: 100px;">
                <h3 class="headline-md" style="margin-bottom: 24px;">Order Summary</h3>
                
                <!-- Cart items loaded from database -->
                <div id="checkoutItems" style="margin-bottom: 24px;"></div>
                
                <div style="border-top: 1px solid var(--outline-variant); padding-top: 16px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                        <span class="body-md" style="color: var(--on-surface-variant);">Subtotal</span>
                        <span id="checkoutSubtotal" class="body-md">₦0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                        <span class="body-md" style="color: var(--on-surface-variant);">Delivery Fee</span>
                        <span class="body-md">₦1,500</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 16px; padding-top: 12px; border-top: 1px solid var(--outline-variant);">
                        <span class="headline-md" style="font-size: 1.3rem;">Total</span>
                        <span id="checkoutTotal" class="headline-md" style="color: var(--primary);">₦0</span>
                    </div>
                </div>
                
                <button id="placeOrderBtn" class="btn-place-order">
                    Place Order →
                </button>
                <p class="caption" style="text-align: center; margin-top: 16px; color: var(--outline);">By placing this order, you agree to our Terms of Service</p>
            </div>
        </div>
    </div>
</div>
</main>

<script>
// =============================================
// CHECKOUT PAGE JAVASCRIPT - Database Cart
// =============================================

const foodImages = <?php echo json_encode($foodImages); ?>;

// Helper: Get image path for a food item
function getImageForFood(foodName) {
    for(let [name, image] of Object.entries(foodImages)) {
        if(foodName === name || foodName.includes(name) || name.includes(foodName)) {
            if(image) return `uploads/${image}`;
        }
    }
    return null;
}

function escapeHtml(str) {
    if(!str) return '';
    return str.replace(/[&<>]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;'})[m]);
}

// Load cart from DATABASE
async function loadCheckoutCart() {
    const container = document.getElementById('checkoutItems');
    let subtotal = 0;
    
    try {
        const response = await fetch('api/cart.php');
        const data = await response.json();
        
        if(!data.success || !data.cart || data.cart.length === 0) {
            container.innerHTML = `
                <div class="empty-cart-message">
                    <p>Your cart is empty.</p>
                    <a href="menu.php" class="btn-continue">Continue Shopping →</a>
                </div>
            `;
            document.getElementById('placeOrderBtn').disabled = true;
            document.getElementById('placeOrderBtn').style.opacity = '0.5';
            document.getElementById('placeOrderBtn').style.cursor = 'not-allowed';
            return;
        }
        
        container.innerHTML = data.cart.map(item => {
            const quantity = Number(item.quantity);
            const price = Number(item.price);
            const itemTotal = price * quantity;
            subtotal += itemTotal;
            const imagePath = getImageForFood(item.name);
            
            return `
                <div style="display: flex; gap: 16px; margin-bottom: 20px;">
                    ${imagePath ? 
                        `<img src="${imagePath}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 16px;">` : 
                        `<div style="width: 70px; height: 70px; background: linear-gradient(135deg, #f0e6dd, #e1bfb5); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                            <span>🍽️</span>
                        </div>`
                    }
                    <div style="flex: 1;">
                        <p style="font-weight: 600;">${escapeHtml(item.name)}</p>
                        <p class="caption" style="color: var(--outline);">Qty: ${quantity}</p>
                        <p style="color: var(--primary); font-weight: 600;">₦${itemTotal.toLocaleString()}</p>
                    </div>
                </div>
            `;
        }).join('');
        
        const delivery = 1500;
        const total = subtotal + delivery;
        
        document.getElementById('checkoutSubtotal').innerText = `₦${subtotal.toLocaleString()}`;
        document.getElementById('checkoutTotal').innerText = `₦${total.toLocaleString()}`;
        document.getElementById('placeOrderBtn').disabled = false;
        document.getElementById('placeOrderBtn').style.opacity = '1';
        document.getElementById('placeOrderBtn').style.cursor = 'pointer';
        
    } catch(e) {
        console.error('Error loading cart:', e);
        container.innerHTML = '<p style="text-align:center;">Error loading cart. Please refresh.</p>';
    }
}

// Place Order - submits to API and clears database cart
document.getElementById('placeOrderBtn').addEventListener('click', async function() {
    const btn = this;
    
    try {
        const cartResponse = await fetch('api/cart.php');
        const cartData = await cartResponse.json();
        
        if(!cartData.success || !cartData.cart || cartData.cart.length === 0) {
            alert('Your cart is empty');
            return;
        }
        
        const cartItems = cartData.cart.map(item => ({
            id: item.food_id,
            name: item.name,
            price: item.price,
            quantity: item.quantity
        }));
        
        const address = document.getElementById('address').value;
        const city = document.getElementById('city').value;
        const state = document.getElementById('state').value;
        const payment_method = document.querySelector('input[name="payment_method"]:checked').value;
        
        if(!address || !city || !state) {
            alert('Please fill in all delivery address fields');
            return;
        }
        
        const orderData = {
            items: cartItems,
            address: address,
            city: city,
            state: state,
            payment_method: payment_method
        };
        
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="material-symbols-outlined">hourglass_top</span> Placing Order...';
        btn.disabled = true;
        
        const response = await fetch('api/orders.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(orderData)
        });
        
        const result = await response.json();
        
        if(result.success) {
            // Clear cart from database
            for(let item of cartData.cart) {
                await fetch('api/cart.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ food_id: item.food_id })
                });
            }
            // Update navbar badge
            const badge = document.getElementById('cartCount');
            if(badge) { badge.innerText = '0'; badge.style.display = 'none'; }
            
            window.location.href = `order_success.php?order_id=${result.order_id}`;
        } else {
            alert('Error: ' + (result.error || 'Could not place order'));
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    } catch(error) {
        console.error('Order error:', error);
        alert('Network error: ' + error.message);
        btn.innerHTML = 'Place Order →';
        btn.disabled = false;
    }
});

loadCheckoutCart();
</script>

<?php include 'includes/footer.php'; ?>