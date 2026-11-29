<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivre ma commande — CLAP SHOPPING</title>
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
                    <li><a href="cart.php">Panier</a></li>
                    <li><a href="order-status.php" class="active">Suivre commande</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="cart-section">
        <div class="container">
            <h1>Suivre votre commande</h1>

            <!-- Search Form -->
            <div class="search-order">
                <input type="text" id="orderIdInput" placeholder="Entrez votre n° de commande...">
                <button type="button" class="btn btn-primary" onclick="searchOrder()">
                    <i class="fas fa-search"></i> Rechercher
                </button>
            </div>

            <!-- Result Area -->
            <div id="orderResult" style="display: none;">
                <div class="order-details-card">
                    <div class="order-header">
                        <div class="order-id">
                            <h2>Commande : <span id="resultOrderId"></span></h2>
                            <p>Passée le <span id="resultDate"></span></p>
                        </div>
                        <span id="resultStatusBadge" class="status-badge"></span>
                    </div>

                    <div class="status-timeline">
                        <div class="timeline-step" id="step-pending">
                            <div class="step-icon"><i class="fas fa-check-circle"></i></div>
                            <div class="step-info">
                                <h4>Commande reçue</h4>
                                <p>Nous avons bien reçu votre commande</p>
                            </div>
                        </div>
                        <div class="timeline-step" id="step-processing">
                            <div class="step-icon"><i class="fas fa-cogs"></i></div>
                            <div class="step-info">
                                <h4>En traitement</h4>
                                <p>Nous préparons votre commande</p>
                            </div>
                        </div>
                        <div class="timeline-step" id="step-delivered">
                            <div class="step-icon"><i class="fas fa-truck"></i></div>
                            <div class="step-info">
                                <h4>Livrée</h4>
                                <p>Votre commande a été livrée</p>
                            </div>
                        </div>
                    </div>

                    <div class="order-summary-card" style="margin-top: 30px;">
                        <h3>Détails de la commande</h3>
                        <div id="orderItemsList"></div>
                        <div class="summary-total">
                            <span>Total</span>
                            <span id="resultTotal">0 FCFA</span>
                        </div>
                    </div>
                </div>
            </div>

            <div id="orderEmpty" class="cart-empty">
                <i class="fas fa-search"></i>
                <h3>Recherchez votre commande</h3>
                <p>Entrez votre numéro de commande reçu par email ou WhatsApp pour suivre son statut.</p>
                <p style="margin-top: 10px; font-size: 14px; color: #888;">Exemple : ORD-A1B2C3D4</p>
            </div>
        </div>
    </section>

    <footer style="background:#1c1c1c; color:white; padding:40px 0; text-align:center; margin-top:60px;">
        <div class="container">
            <h3 style="margin-bottom:10px;">CLAP SHOPPING</h3>
            <p style="color:#999;">© 2026 Tous droits réservés. Livraison partout au Gabon.</p>
        </div>
    </footer>

    <script src="js/order.js"></script>
</body>
</html>
