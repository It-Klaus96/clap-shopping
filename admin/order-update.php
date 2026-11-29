<?php
require_once '../config.php';
requireLogin();

$id = $_GET['id'] ?? '';
$order = getOrderById($pdo, $id);

if (!$order) {
    header("Location: orders.php");
    exit;
}

$orderItems = getOrderItems($pdo, $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus = $_POST['order_status'];
    $stmt = $pdo->prepare("UPDATE orders SET order_status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$newStatus, $id]);
    header("Location: orders.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande <?= htmlspecialchars($order['id']) ?> — Administration</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <h3>🛒 CLAP SHOPPING</h3>
                <p>Bonjour, <?= htmlspecialchars($_SESSION['admin_name']) ?></p>
            </div>
            <nav class="admin-sidebar-nav">
                <a href="index.php"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
                <a href="products.php"><i class="fas fa-box"></i> Produits</a>
                <a href="orders.php" class="active"><i class="fas fa-shopping-basket"></i> Commandes</a>
                <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </nav>
        </aside>

        <main class="admin-main">
            <div class="admin-header">
                <h1>Commande : <?= htmlspecialchars($order['id']) ?></h1>
                <div class="admin-header-actions">
                    <a href="orders.php" class="btn btn-sm" style="background:#eee; color:#333;">← Retour aux commandes</a>
                </div>
            </div>

            <div class="admin-content">
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px; margin-bottom:30px;">
                    <!-- Customer Info -->
                    <div class="table-wrapper" style="padding:24px;">
                        <h3 style="margin-bottom:16px; font-size:1rem; color:#444;">Informations du client</h3>
                        <p><strong>Nom :</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                        <p><strong>Téléphone :</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
                        <?php if ($order['customer_email']): ?>
                            <p><strong>Email :</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
                        <?php endif; ?>
                        <p><strong>Adresse :</strong> <?= nl2br(htmlspecialchars($order['customer_address'])) ?></p>
                        <p><strong>Paiement :</strong> <?= ucfirst(htmlspecialchars($order['payment_method'])) ?></p>
                        <p><strong>Date :</strong> <?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></p>
                    </div>

                    <!-- Update Status -->
                    <div class="table-wrapper" style="padding:24px;">
                        <h3 style="margin-bottom:16px; font-size:1rem; color:#444;">Modifier le statut</h3>
                        <form method="POST" action="">
                            <div class="form-group">
                                <label>Statut actuel</label>
                                <select name="order_status" required>
                                    <option value="pending" <?= $order['order_status'] === 'pending' ? 'selected' : '' ?>>⏳ En attente</option>
                                    <option value="processing" <?= $order['order_status'] === 'processing' ? 'selected' : '' ?>>🔄 En traitement</option>
                                    <option value="delivered" <?= $order['order_status'] === 'delivered' ? 'selected' : '' ?>>✅ Livrée</option>
                                    <option value="cancelled" <?= $order['order_status'] === 'cancelled' ? 'selected' : '' ?>>❌ Annulée</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Mettre à jour
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="table-wrapper">
                    <h3 style="padding:20px 20px 0; font-size:1rem; color:#444;">Articles de la commande</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orderItems)): ?>
                                <tr>
                                    <td colspan="4">Aucun article enregistré pour cette commande.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($orderItems as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['name'] ?? 'Produit indisponible') ?></td>
                                        <td><?= number_format((float) $item['price_at_purchase'], 0, ',', ' ') ?> FCFA</td>
                                        <td><?= (int) $item['quantity'] ?></td>
                                        <td><?= number_format((float) $item['price_at_purchase'] * (int) $item['quantity'], 0, ',', ' ') ?> FCFA</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">Total commande</th>
                                <th><?= number_format((float) $order['total_amount'], 0, ',', ' ') ?> FCFA</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>