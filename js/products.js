// ==========================================
// CLAP SHOPPING — PRODUCTS MANAGEMENT
// ==========================================

// Render all products on the main page
function renderProducts() {
  const grid = document.getElementById('productsGrid');
  if (!grid) return;

  grid.innerHTML = PRODUCT_DATABASE.map(product => `
    <div class="product-card">
      <img src="${product.image}" alt="${product.name}" class="product-image" 
           onerror="this.src='https://via.placeholder.com/300x300/e74c3c/ffffff?text=${encodeURIComponent(product.name)}'">
      <div class="product-info">
        <h3 class="product-name">${product.name}</h3>
        <p class="product-description">${product.description}</p>
        <p class="product-price">${product.price.toLocaleString('fr-FR')} FCFA</p>
        <p class="product-stock">En stock: ${product.stock} unités</p>
        
        <div class="product-quantity">
          <label>Quantité:</label>
          <div class="quantity-controls">
            <button class="qty-btn minus" data-id="${product.id}">−</button>
            <input type="number" class="qty-input" id="qty-${product.id}" 
                   value="1" min="1" max="${product.stock}">
            <button class="qty-btn plus" data-id="${product.id}">+</button>
          </div>
        </div>
        
        <button class="btn primary-btn full-width add-to-cart-btn" data-id="${product.id}">
          <i class="fas fa-shopping-cart"></i> Ajouter au panier
        </button>
      </div>
    </div>
  `).join('');

  attachProductEventListeners();
}

// Attach event listeners to quantity buttons and add-to-cart
function attachProductEventListeners() {
  // Quantity minus buttons
  document.querySelectorAll('.qty-btn.minus').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const id = parseInt(e.target.dataset.id);
      const input = document.getElementById(`qty-${id}`);
      let value = parseInt(input.value);
      if (value > 1) input.value = value - 1;
    });
  });

  // Quantity plus buttons
  document.querySelectorAll('.qty-btn.plus').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const id = parseInt(e.target.dataset.id);
      const product = getProductById(id);
      const input = document.getElementById(`qty-${id}`);
      let value = parseInt(input.value);
      if (value < product.stock) input.value = value + 1;
    });
  });

  // Add to cart buttons
  document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const id = parseInt(e.target.closest('.add-to-cart-btn').dataset.id);
      const quantity = parseInt(document.getElementById(`qty-${id}`).value);
      addToCart(id, quantity);
    });
  });
}
