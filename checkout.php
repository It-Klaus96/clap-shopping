<?php
require_once 'config.php';

// Handle API POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $orderId = 'ORD-' . strtoupper(uniqid(''));
    $customerName = trim($data['customerName']);
    $customerPhone = trim($data['customerPhone']);
    $customerAddress = trim($data['customerAddress']);
    $customerEmail = trim($data['customerEmail'] ?? '');
    $paymentMethod = $data['paymentMethod'];
    $transactionRef = trim($data['transactionRef'] ?? '');
    $cart = $data['cart'];
    
    // Validation
    if (empty($cart)) {
        echo json_encode(['success' => false, 'error' => 'Votre panier est vide']);
        exit;
    }
    if (empty($customerName) || empty($customerPhone) || empty($customerAddress) || empty($paymentMethod)) {
        echo json_encode(['success' => false, 'error' => 'Veuillez remplir tous les champs obligatoires']);
        exit;
    }
    
    // Calculate total
    $totalAmount = 0;
    foreach ($cart as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }
    
    try {
        $pdo->beginTransaction();
        
        // Create order — status: pending payment first
        $stmt = $pdo->prepare("INSERT INTO orders (id, customer_name, customer_phone, customer_address, customer_email, total_amount, payment_method, order_status, transaction_ref) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?)");
        $stmt->execute([$orderId, $customerName, $customerPhone, $customerAddress, $customerEmail, $totalAmount, $paymentMethod, $transactionRef]);
        
        // Insert order items
        foreach ($cart as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);
        }
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'orderId' => $orderId,
            'totalAmount' => $totalAmount,
            'paymentMethod' => $paymentMethod,
            'customerPhone' => $customerPhone
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement — CLAP SHOPPING</title>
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
                    <li><a href="order-status.php">Suivre commande</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="checkout-section">
        <div class="container">
            <h1>Finaliser votre commande</h1>
            
            <!-- Progress Steps -->
            <div class="checkout-steps">
                <div class="step active" id="step1">
                    <span class="step-number">1</span>
                    <span class="step-text">Informations</span>
                </div>
                <div class="step" id="step2">
                    <span class="step-number">2</span>
                    <span class="step-text">Paiement</span>
                </div>
                <div class="step" id="step3">
                    <span class="step-number">3</span>
                    <span class="step-text">Confirmation</span>
                </div>
            </div>

            <div class="checkout-grid">
                <!-- ORDER SUMMARY -->
                <div class="order-summary-card">
                    <h2>Résumé de la commande</h2>
                    <div id="order-items"></div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span id="checkout-total">0 FCFA</span>
                    </div>
                </div>

                <!-- STEP 1: CUSTOMER INFO -->
                <div class="form-card" id="form-step-1">
                    <h2>Vos informations</h2>
                    <form id="infoForm">
                        <div class="form-group">
                            <label>Nom complet *</label>
                            <input type="text" id="customer_name" name="customer_name" placeholder="Ex: Jean Dupont" required>
                        </div>
                        <div class="form-group">
                            <label>Numéro de téléphone *</label>
                            <input type="tel" id="customer_phone" name="customer_phone" placeholder="Ex: +241 06 XX XXX XXX" required>
                        </div>
                        <div class="form-group">
                            <label>Adresse de livraison *</label>
                            <textarea id="customer_address" name="customer_address" rows="3" placeholder="Votre adresse complète..." required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Email (optionnel)</label>
                            <input type="email" id="customer_email" name="customer_email" placeholder="votre@email.com">
                        </div>
                        <button type="button" class="btn btn-primary btn-full" onclick="goToPayment()">
                            Continuer vers le paiement →
                        </button>
                    </form>
                </div>

                <!-- STEP 2: PAYMENT -->
                <div class="form-card" id="form-step-2" style="display:none;">
                    <h2>Mode de paiement</h2>
                    <p class="payment-note"><i class="fas fa-info-circle"></i> Le paiement doit être effectué avant validation de votre commande.</p>
                    
                    <form id="paymentForm">
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="airtel_money" required>
                                <span class="payment-icon">📱</span>
                                <span class="payment-name">Airtel Money Gabon</span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="moov_money">
                                <span class="payment-icon">💳</span>
                                <span class="payment-name">Moov Money</span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="paypal">
                                <span class="payment-icon">🅿️</span>
                                <span class="payment-name">PayPal</span>
                            </label>
                        </div>

                        <!-- Payment Details - Shown based on selection -->
                        <div id="payment-details" style="margin-top:20px; padding:15px; background:#f9f9f9; border-radius:8px; display:none;">
                            <p id="payment-instructions"></p>
                            <div id="transaction-ref" style="margin-top:10px; display:none;">
                                <label for="txn_ref">Référence de la transaction *</label>
                                <input type="text" id="transaction_ref" placeholder="Ex: TXN123456789" style="width:100%; padding:8px; margin-top:6px; border:1px solid var(--border-color); border-radius:4px;">
                            </div>
                        </div>

                        <div style="display:flex; gap:12px; margin-top:24px;">
                            <button type="button" class="btn" style="background:#eee; color:#333;" onclick="goBackToInfo()">← Retour</button>
                            <button type="button" class="btn btn-primary" onclick="confirmPayment(this)">
                                <i class="fas fa-lock"></i> Payer et confirmer la commande
                            </button>
                        </div>
                    </form>
                </div>

                <!-- STEP 3: CONFIRMATION -->
                <div class="form-card" id="form-step-3" style="display:none; text-align:center;">
                    <div style="font-size:60px; color:#27ae60; margin-bottom:20px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Commande confirmée !</h2>
                    <p style="color:#666; margin:10px 0 20px;">Merci pour votre achat.</p>
                    
                    <div style="background:#f8f9fa; padding:20px; border-radius:8px; margin-bottom:20px;">
                        <p><strong>N° de commande :</strong> <span id="final-order-id"></span></p>
                        <p><strong>Total payé :</strong> <span id="final-amount"></span></p>
                        <p style="margin-top:10px; font-size:14px; color:#666;">Un message WhatsApp vous a été envoyé avec les détails de votre commande.</p>
                    </div>
                    
                    <a href="order-status.php" class="btn btn-primary">Suivre ma commande →</a>
                </div>
            </div>
        </div>
    </section>

    <footer style="background:#1c1c1c; color:white; padding:40px 0; text-align:center; margin-top:60px;">
        <div class="container">
            <h3 style="margin-bottom:10px;">CLAP SHOPPING</h3>
            <p style="color:#999;">© 2026 Tous droits réservés. Livraison partout au Gabon.</p>
        </div>
    </footer>

    <script src="js/checkout.js"></script>
    
    <style>
        .checkout-steps { display:flex; justify-content:center; gap:30px; margin-bottom:40px; }
        .step { display:flex; align-items:center; gap:8px; opacity:0.4; transition:0.3s; }
        .step.active { opacity:1; }
        .step-number { width:32px; height:32px; border-radius:50%; background:#ddd; color:#666; display:flex; align-items:center; justify-content:center; font-weight:bold; }
        .step.active .step-number { background:var(--primary); color:white; }
        .payment-options { display:flex; flex-direction:column; gap:12px; }
        .payment-option { display:flex; align-items:center; gap:12px; padding:16px; border:1px solid var(--border-color); border-radius:8px; cursor:pointer; transition:0.2s; }
        .payment-option:hover { border-color:var(--primary); background:var(--primary-light); }
        .payment-option input:checked + span + span { color:var(--primary); font-weight:600; }
        .payment-icon { font-size:24px; }
        .payment-note { color:var(--warning); font-size:14px; margin-bottom:20px; display:flex; align-items:center; gap:8px; }
        .form-group { margin-bottom:20px; }
        .form-group label { display:block; margin-bottom:8px; font-weight:500; color:var(--text-dark); }
        .form-group input, .form-group textarea { width:100%; padding:12px; border:1px solid var(--border-color); border-radius:var(--radius-sm); font-size:15px; }
        .form-group input:focus, .form-group textarea:focus { outline:none; border-color:var(--primary); }
        
        @media (max-width: 768px) {
            .checkout-steps { gap:10px; }
            .step-text { font-size:12px; }
            .checkout-grid { grid-template-columns: 1fr; gap:20px; }
        }
    </style>
</body>
</html>
