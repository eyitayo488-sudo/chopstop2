// ========== GLOBAL CART FUNCTIONS ==========

function getCart() {
    const cart = localStorage.getItem('chopstop_cart');
    return cart ? JSON.parse(cart) : [];
}

function saveCart(cart) {
    localStorage.setItem('chopstop_cart', JSON.stringify(cart));
    updateCartCount();
}

function updateCartCount() {
    const cart = getCart();
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    const badges = document.querySelectorAll('.cart-count');
    badges.forEach(badge => {
        if (totalItems > 0) {
            badge.textContent = totalItems;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    });
}

function addToCart(id, name, price, image = '') {
    let cart = getCart();
    const existing = cart.find(item => item.id == id);
    
    if (existing) {
        existing.quantity++;
    } else {
        cart.push({
            id: id,
            name: name,
            price: parseFloat(price),
            quantity: 1,
            image: image
        });
    }
    
    saveCart(cart);
    showNotification(`${name} added to cart!`, 'success');
}

function removeFromCart(id) {
    let cart = getCart();
    cart = cart.filter(item => item.id != id);
    saveCart(cart);
    if (window.location.pathname.includes('cart.php')) {
        displayCartPage();
    }
    showNotification('Item removed', 'info');
}

function updateQuantity(id, delta) {
    let cart = getCart();
    const index = cart.findIndex(item => item.id == id);
    
    if (index !== -1) {
        cart[index].quantity += delta;
        if (cart[index].quantity <= 0) {
            cart.splice(index, 1);
        }
        saveCart(cart);
        if (window.location.pathname.includes('cart.php')) {
            displayCartPage();
        }
    }
}

function calculateTotals() {
    const cart = getCart();
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const deliveryFee = 1500;
    const tax = subtotal * 0.05;
    const total = subtotal + deliveryFee + tax;
    return { subtotal, deliveryFee, tax, total };
}

function showNotification(message, type = 'success') {
    const existing = document.querySelector('.notification-toast');
    if (existing) existing.remove();
    
    const toast = document.createElement('div');
    toast.className = `notification-toast notification-${type}`;
    toast.innerHTML = `<span class="material-symbols-outlined">${type === 'success' ? 'check_circle' : 'info'}</span><span>${message}</span>`;
    toast.style.cssText = `
        position: fixed; bottom: 24px; right: 24px; background: ${type === 'success' ? '#10b981' : '#3b82f6'};
        color: white; padding: 12px 24px; border-radius: 48px; display: flex; align-items: center;
        gap: 12px; z-index: 9999; font-weight: 500; box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideIn 0.3s ease;
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    .cart-count { position: absolute; top: -8px; right: -8px; background: #ff6b35; color: white; font-size: 10px; font-weight: bold; width: 18px; height: 18px; border-radius: 50%; display: none; align-items: center; justify-content: center; }
    .nav-icons button { position: relative; }
`;
document.head.appendChild(style);

// ========== CART PAGE ==========
function displayCartPage() {
    const cart = getCart();
    const container = document.getElementById('cartItemsContainer');
    const emptyContainer = document.getElementById('emptyCart');
    const summaryContainer = document.getElementById('cartSummary');
    
    if (!container) return;
    
    if (cart.length === 0) {
        if (emptyContainer) emptyContainer.style.display = 'block';
        if (container) container.style.display = 'none';
        if (summaryContainer) summaryContainer.style.display = 'none';
        return;
    }
    
    if (emptyContainer) emptyContainer.style.display = 'none';
    if (container) container.style.display = 'block';
    if (summaryContainer) summaryContainer.style.display = 'block';
    
    container.innerHTML = cart.map(item => `
        <div class="cart-item" data-id="${item.id}" style="display: flex; align-items: center; gap: 20px; background: white; padding: 20px; border-radius: 16px; margin-bottom: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
            <div style="width: 80px; height: 80px; background: #f0e6dd; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <span class="material-symbols-outlined" style="font-size: 40px;">restaurant</span>
            </div>
            <div style="flex: 1;">
                <h3 style="font-weight: 600; margin-bottom: 4px;">${escapeHtml(item.name)}</h3>
                <p style="color: var(--primary); font-weight: 600;">₦${item.price.toLocaleString()}</p>
            </div>
            <div style="display: flex; align-items: center; gap: 12px;">
                <button class="qty-btn" data-id="${item.id}" data-delta="-1" style="background: #f0e6dd; border: none; width: 32px; height: 32px; border-radius: 8px; cursor: pointer;">−</button>
                <span style="font-weight: 600; min-width: 30px; text-align: center;">${item.quantity}</span>
                <button class="qty-btn" data-id="${item.id}" data-delta="1" style="background: #f0e6dd; border: none; width: 32px; height: 32px; border-radius: 8px; cursor: pointer;">+</button>
                <button class="remove-btn" data-id="${item.id}" style="background: none; border: none; color: #dc2626; cursor: pointer;">
                    <span class="material-symbols-outlined">delete</span>
                </button>
            </div>
        </div>
    `).join('');
    
    const { subtotal, deliveryFee, tax, total } = calculateTotals();
    summaryContainer.innerHTML = `
        <div style="background: white; padding: 24px; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-top: 24px;">
            <h3 style="font-weight: 600; margin-bottom: 20px;">Order Summary</h3>
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;"><span>Subtotal</span><span>₦${subtotal.toLocaleString()}</span></div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;"><span>Delivery Fee</span><span>₦${deliveryFee.toLocaleString()}</span></div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;"><span>Tax (5%)</span><span>₦${tax.toLocaleString()}</span></div>
            <div style="display: flex; justify-content: space-between; margin-top: 16px; padding-top: 16px; border-top: 1px solid #e5e5e5; font-weight: 700; font-size: 18px;">
                <span>Total</span><span style="color: var(--primary);">₦${total.toLocaleString()}</span>
            </div>
            <button id="proceedCheckoutBtn" class="btn-primary" style="width: 100%; margin-top: 24px;">Proceed to Checkout</button>
        </div>
    `;
    
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            updateQuantity(btn.dataset.id, parseInt(btn.dataset.delta));
        });
    });
    document.querySelectorAll('.remove-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            removeFromCart(btn.dataset.id);
        });
    });
    const proceedBtn = document.getElementById('proceedCheckoutBtn');
    if (proceedBtn) proceedBtn.addEventListener('click', () => window.location.href = 'checkout.php');
}

// ========== CHECKOUT ==========
async function submitOrder() {
    const cart = getCart();
    if (cart.length === 0) {
        showNotification('Your cart is empty', 'error');
        return;
    }
    
    const address = document.getElementById('address')?.value;
    const city = document.getElementById('city')?.value;
    const state = document.getElementById('state')?.value;
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value;
    
    if (!address || !city || !state || !paymentMethod) {
        showNotification('Please fill all required fields', 'error');
        return;
    }
    
    const { subtotal, deliveryFee, tax, total } = calculateTotals();
    
    try {
        const response = await fetch('api/orders.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ items: cart, address, city, state, payment_method: paymentMethod, subtotal, delivery_fee: deliveryFee, tax, total })
        });
        const result = await response.json();
        if (result.success) {
            localStorage.removeItem('chopstop_cart');
            window.location.href = `order_success.php?order_id=${result.order_id}`;
        } else {
            showNotification(result.error || 'Failed to place order', 'error');
        }
    } catch (error) {
        showNotification('Network error. Please try again.', 'error');
    }
}

// ========== MENU PAGE ==========
async function loadMenu() {
    const grid = document.getElementById('menuGrid');
    if (!grid) return;
    try {
        const response = await fetch('api/foods.php');
        const foods = await response.json();
        window.allFoods = foods;
        renderMenuGrid(foods);
        
        const searchInput = document.getElementById('searchInput');
        if (searchInput) searchInput.addEventListener('input', () => filterMenu());
        
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                filterMenu();
            });
        });
    } catch (error) {
        grid.innerHTML = '<p>Error loading menu. Please refresh.</p>';
    }
}

function filterMenu() {
    const searchTerm = document.getElementById('searchInput')?.value.toLowerCase() || '';
    const activeFilter = document.querySelector('.filter-btn.active')?.dataset.cat || 'all';
    let filtered = window.allFoods.filter(food => {
        const matchesSearch = food.name.toLowerCase().includes(searchTerm) || (food.description && food.description.toLowerCase().includes(searchTerm));
        const matchesFilter = activeFilter === 'all' || food.category === activeFilter;
        return matchesSearch && matchesFilter;
    });
    renderMenuGrid(filtered);
}

function renderMenuGrid(foods) {
    const grid = document.getElementById('menuGrid');
    if (!grid) return;
    if (foods.length === 0) {
        grid.innerHTML = '<p style="text-align:center; grid-column:1/-1;">No items found.</p>';
        return;
    }
    grid.innerHTML = foods.map(food => `
        <div class="card" style="padding: 0;">
            <div style="height: 200px; background: #f0e6dd; display: flex; align-items: center; justify-content: center;">
                <span class="material-symbols-outlined" style="font-size: 60px; color: #8d7168;">restaurant</span>
            </div>
            <div style="padding: 16px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <h3 style="font-weight: 600;">${escapeHtml(food.name)}</h3>
                    <span style="color: var(--primary); font-weight: 700;">₦${Number(food.price).toLocaleString()}</span>
                </div>
                <p style="color: #666; font-size: 14px; margin-bottom: 16px;">${escapeHtml(food.description || '')}</p>
                <button class="add-to-cart-btn" data-id="${food.id}" data-name="${escapeHtml(food.name)}" data-price="${food.price}" class="btn-primary" style="width: 100%; background: var(--primary); color: white; border: none; padding: 10px; border-radius: 12px; cursor: pointer; font-weight: 600;">Add to Cart</button>
            </div>
        </div>
    `).join('');
    
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', () => addToCart(btn.dataset.id, btn.dataset.name, btn.dataset.price));
    });
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// ========== HOME PAGE ==========
async function loadRecommendations() {
    const container = document.getElementById('recommendationsContainer');
    if (!container) return;
    try {
        const response = await fetch('api/foods.php');
        const foods = await response.json();
        const recommendations = foods.slice(0, 4);
        container.innerHTML = recommendations.map(food => `
            <div class="card" style="padding: 16px; text-align: center;">
                <div style="height: 150px; background: #f0e6dd; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                    <span class="material-symbols-outlined" style="font-size: 48px;">restaurant</span>
                </div>
                <h3 style="font-weight: 600;">${escapeHtml(food.name)}</h3>
                <p style="color: var(--primary); font-weight: 700;">₦${Number(food.price).toLocaleString()}</p>
                <button class="add-to-cart-rec" data-id="${food.id}" data-name="${escapeHtml(food.name)}" data-price="${food.price}" style="margin-top: 12px; background: var(--primary); color: white; border: none; padding: 8px 16px; border-radius: 12px; cursor: pointer;">Add to Cart</button>
            </div>
        `).join('');
        document.querySelectorAll('.add-to-cart-rec').forEach(btn => {
            btn.addEventListener('click', () => addToCart(btn.dataset.id, btn.dataset.name, btn.dataset.price));
        });
    } catch (error) {}
}

// ========== INITIALIZE ==========
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    const path = window.location.pathname;
    if (path.includes('cart.php')) displayCartPage();
    if (path.includes('menu.php')) loadMenu();
    if (path.includes('home.php')) loadRecommendations();
    if (path.includes('checkout.php')) {
        const placeOrderBtn = document.getElementById('placeOrderBtn');
        if (placeOrderBtn) placeOrderBtn.addEventListener('click', submitOrder);
    }
});