<?php
require_once '../config.php';
requireLogin();

// Get dashboard stats safely
try {
    $totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'")->fetchColumn();
    $totalRevenue = $pdo->query("SELECT SUM(total_amount) FROM orders")->fetchColumn();
    $totalRevenue = $totalRevenue ?: 0;

    $recentOrders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();
} catch (PDOException $e) {
    $totalProducts = 0;
    $totalOrders = 0;
    $pendingOrders = 0;
    $totalRevenue = 0;
    $recentOrders = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord — Administration</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <h3>🛒 CLAP SHOPPING</h3>
                <p>Bonjour, <?= isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Administrateur' ?></p>
            </div>
            <nav class="admin-sidebar-nav">
                <a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
                <a href="products.php"><i class="fas fa-box"></i> Produits</a>
                <a href="orders.php"><i class="fas fa-shopping-basket"></i> Commandes</a>
                <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Tableau de bord</h1>
                <div class="admin-header-actions">
                    <span><?= date('d/m/Y H:i') ?></span>
                </div>
            </div>

            <div class="admin-content">
                <!-- Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Produits</h3>
                        <div class="value"><?= $totalProducts ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Commandes</h3>
                        <div class="value"><?= $totalOrders ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>En attente</h3>
                        <div class="value" style="color: var(--admin-warning);"><?= $pendingOrders ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Chiffre d'affaires</h3>
                        <div class="value" style="font-size: 1.4rem;"><?= number_format($totalRevenue, 0, ',', ' ') ?> FCFA</div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <h2 style="margin: 30px 0 15px; font-size: 1.1rem;">Commandes récentes</h2>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>N° Commande</th>
                                <th>Client</th>
                                <th>Total</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOrders)): ?>
                                <tr><td colspan="5" style="text-align:center; color:#777; padding:20px;">Aucune commande pour le moment.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentOrders as $o): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($o['id']) ?></strong></td>
                                    <td><?= htmlspecialchars($o['customer_name']) ?></td>
                                    <td><?= number_format($o['total_amount'], 0, ',', ' ') ?> FCFA</td>
                                    <td>
                                        <span class="badge badge-<?= htmlspecialchars($o['order_status']) ?>">
                                            <?= ucfirst(htmlspecialchars($o['order_status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= !empty($o['created_at']) ? date('d/m/Y H:i', strtotime($o['created_at'])) : '—' ?></td>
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
