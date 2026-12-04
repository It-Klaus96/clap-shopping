// ==========================================
// CART LOGIC — CLAP SHOPPING
// ==========================================

// Cart storage
let cart = JSON.parse(localStorage.getItem('clapCart')) || [];

// Update cart count on all pages
function updateCartCount() {
    const countEl = document.getElementById('cart-count');
    if (countEl) {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        countEl.textContent = totalItems;
    }
}

// Add to cart
function addToCart(product) {
    // Normalize IDs to strings for consistent comparison
    const productId = String(product.id);
    const existingIndex = cart.findIndex(item => String(item.id) === productId);

    if (existingIndex !== -1) {
        cart[existingIndex].quantity += product.quantity;
    } else {
        cart.push(product);
    }

    saveCart();
    updateCartCount();
    showNotification('Ajouté au panier !');
}

// Save to localStorage
function saveCart() {
    localStorage.setItem('clapCart', JSON.stringify(cart));
}

// Show notification
function showNotification(message) {
    const notif = document.createElement('div');
    notif.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #27ae60;
        color: white;
        padding: 14px 24px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        font-weight: 500;
        animation: slideIn 0.3s ease;
    `;
    notif.textContent = message;
    document.body.appendChild(notif);

    setTimeout(() => {
        notif.style.opacity = '0';
        notif.style.transform = 'translateX(100px)';
        notif.style.transition = 'all 0.3s ease';
        setTimeout(() => notif.remove(), 300);
    }, 2000);
}

// Remove from cart
function removeFromCart(productId) {
    productId = String(productId);
    cart = cart.filter(item => String(item.id) !== productId);
    saveCart();
    renderCart();
    updateCartCount();
}

// Update quantity
function updateQuantity(productId, newQuantity) {
    productId = String(productId);
    const item = cart.find(item => String(item.id) === productId);
    if (item) {
        item.quantity = Math.max(1, newQuantity);
        saveCart();
        renderCart();
    }
}

// Render cart on cart.php page
function renderCart() {
    const cartContent = document.getElementById('cart-content');
    const cartTotal = document.getElementById('cart-total');

    if (!cartContent) return;

    if (cart.length === 0) {
        cartContent.innerHTML = `
            <div class="cart-empty">
                <i class="fas fa-shopping-cart"></i>
                <h3>Votre panier est vide</h3>
                <p>Commencez à faire vos achats !</p>
                <a href="index.php" class="btn btn-primary">Voir les produits</a>
            </div>
        `;
        if (cartTotal) cartTotal.style.display = 'none';
        return;
    }

    cartContent.innerHTML = cart.map(item => `
        <div class="cart-item">
            <img src="${item.image}" alt="${item.name}" class="cart-item-image"
                 onerror="this.src='https://via.placeholder.com/100x100/e5e7eb/6b7280?text=Produit'">
            <div class="cart-item-info">
                <h4 class="cart-item-name">${item.name}</h4>
                <p class="cart-item-price">${formatPrice(item.price)}</p>
            </div>
            <div class="cart-item-qty">
                <button onclick="updateQuantity('${item.id}', ${item.quantity} - 1)">−</button>
                <span>${item.quantity}</span>
                <button onclick="updateQuantity('${item.id}', ${item.quantity} + 1)">+</button>
            </div>
            <div>
                <strong>${formatPrice(item.price * item.quantity)}</strong>
            </div>
            <button class="cart-item-remove" onclick="removeFromCart('${item.id}')">
                <i class="fas fa-trash-alt"></i>
            </button>
        </div>
    `).join('');

    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const totalPriceEl = document.getElementById('total-price');
    if (totalPriceEl) totalPriceEl.textContent = total.toLocaleString('fr-FR');
    if (cartTotal) cartTotal.style.display = 'block';
}

// Format price
function formatPrice(amount) {
    return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
}

// Clear entire cart (used by checkout page after order is placed)
function clearCart() {
    cart = [];
    saveCart();
    updateCartCount();
}

// === EVENT LISTENERS — Initialize on DOM ready ===
document.addEventListener('DOMContentLoaded', function() {
    // Quantity controls on index.php
    document.querySelectorAll('.minus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const input = document.getElementById(`qty-${id}`);
            if (input && parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        });
    });

    document.querySelectorAll('.plus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const input = document.getElementById(`qty-${id}`);
            if (input) input.value = parseInt(input.value) + 1;
        });
    });

    // Add to cart buttons
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const price = parseFloat(this.dataset.price);
            const image = this.dataset.image;
            const qtyInput = document.getElementById(`qty-${id}`);
            const quantity = qtyInput ? parseInt(qtyInput.value) : 1;

            addToCart({ id, name, price, image, quantity });
        });
    });

    // Initialize cart display
    updateCartCount();
    if (document.getElementById('cart-content')) renderCart();
});
