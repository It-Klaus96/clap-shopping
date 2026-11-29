<?php
require_once '../config.php';
requireLogin();

$orders = getAllOrders($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les commandes — Administration</title>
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
                <h1>Commandes</h1>
                <div class="admin-header-actions">
                    <span>Total: <?= count($orders) ?> commande(s)</span>
                </div>
            </div>

            <div class="admin-content">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>N° Commande</th>
                                <th>Client</th>
                                <th>Téléphone</th>
                                <th>Total</th>
                                <th>Paiement</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                                <tr>
                                    <td colspan="8" style="text-align:center; color:#777; padding:30px;">
                                        <i class="fas fa-inbox" style="font-size:2rem; color:#ddd;"></i>
                                        <p>Aucune commande pour le moment.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($o['id']) ?></strong></td>
                                    <td><?= htmlspecialchars($o['customer_name']) ?></td>
                                    <td><?= htmlspecialchars($o['customer_phone']) ?></td>
                                    <td><strong><?= number_format($o['total_amount'], 0, ',', ' ') ?> FCFA</strong></td>
                                    <td><?= ucfirst(htmlspecialchars($o['payment_method'])) ?></td>
                                    <td>
                                        <span class="badge badge-<?= $o['order_status'] ?>">
                                            <?= ucfirst(htmlspecialchars($o['order_status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                                    <td>
                                        <a href="order-update.php?id=<?= urlencode($o['id']) ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Modifier
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
