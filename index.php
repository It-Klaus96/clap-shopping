<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLAP SHOPPING — Votre boutique en ligne</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">🛒 CLAP SHOPPING</a>
                <ul class="nav-links">
                    <li><a href="index.php" class="active">Accueil</a></li>
                    <li><a href="cart.php" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i> Panier
                        <span id="cart-count">0</span>
                    </a></li>
                    <li><a href="order-status.php">Suivre commande</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1>Bienvenue chez <span>CLAP SHOPPING</span></h1>
            <p>Découvrez notre collection exclusive. Qualité, style et livraison rapide partout au Gabon.</p>
            <a href="#products" class="btn btn-primary">Voir nos produits →</a>
        </div>
    </section>

    <section class="products-section" id="products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Nos Produits</h2>
                <p class="section-subtitle">Une sélection de qualité pour vous</p>
                <div class="section-divider"></div>
            </div>

            <div class="products-grid">
                <?php foreach (getAllProducts($pdo) as $product): ?>
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="<?= htmlspecialchars($product['image']) ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>" 
                             class="product-image"
                             onerror="this.src='https://via.placeholder.com/400x300/e5e7eb/6b7280?text=<?= urlencode($product['name']) ?>'">
                    </div>
                    <div class="product-info">
                        <p class="product-category"><?= htmlspecialchars($product['category']) ?></p>
                        <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="product-description"><?= htmlspecialchars($product['description'] ?? '') ?></p>
                        <p class="product-price"><?= number_format($product['price'], 0, ',', ' ') ?> FCFA</p>
                        <p class="product-stock"><i class="fas fa-check-circle"></i> En stock: <?= $product['stock'] ?> unités</p>
                        
                        <div class="product-quantity">
                            <label>Quantité</label>
                            <div class="quantity-controls">
                                <button type="button" class="qty-btn minus" data-id="<?= $product['id'] ?>">−</button>
                                <input type="number" class="qty-input" id="qty-<?= $product['id'] ?>" value="1" min="1" max="<?= $product['stock'] ?>">
                                <button type="button" class="qty-btn plus" data-id="<?= $product['id'] ?>">+</button>
                            </div>
                        </div>
                        
                        <button type="button" class="btn btn-primary btn-full add-to-cart-btn" 
                                data-id="<?= $product['id'] ?>" 
                                data-name="<?= htmlspecialchars($product['name']) ?>" 
                                data-price="<?= $product['price'] ?>" 
                                data-image="<?= htmlspecialchars($product['image'] ?? '') ?>">
                            <i class="fas fa-cart-plus"></i> Ajouter au panier
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer style="background:#1c1c1c; color:white; padding:40px 0; text-align:center; margin-top:60px;">
        <div class="container">
            <h3 style="margin-bottom:10px;">CLAP SHOPPING</h3>
            <p style="color:#999;">© 2026 Tous droits réservés. Livraison partout au Gabon.</p>
        </div>
    </footer>

    <script src="js/cart.js"></script>
</body>
</html>
