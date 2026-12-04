<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier — CLAP SHOPPING</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">🛒 CLAP SHOPPING</a>
                <ul class="nav-links">
                    <li><a href="index.php">Boutique</a></li>
                    <li><a href="cart.php" class="active">
                        <i class="fas fa-shopping-cart"></i> Panier <span id="cart-count">0</span>
                    </a></li>
                    <li><a href="order-status.php">Suivre commande</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="cart-section">
        <div class="container">
            <h1>Votre Panier</h1>
            
            <!-- Cart Items / Empty State -->
            <div id="cart-content">
                <!-- Dynamically filled by cart.js -->
                <div class="cart-empty">
                    <i class="fas fa-shopping-basket"></i>
                    <h3>Votre panier est vide</h3>
                    <p>Vous n'avez pas encore ajouté d'articles dans votre panier.</p>
                    <a href="index.php" class="btn btn-primary">Continuer les achats</a>
                </div>
            </div>
            
            <!-- Cart Total & Checkout Button -->
            <div class="cart-total-wrapper" id="cart-total" style="display: none;">
                <div class="cart-total-row">
                    <span>Total</span>
                    <span class="cart-total-amount"><span id="total-price">0</span> FCFA</span>
                </div>
                <a href="checkout.php" class="btn btn-primary">Procéder au paiement →</a>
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
