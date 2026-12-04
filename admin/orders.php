<?php
require_once '../config.php';
requireLogin();

// Search functionality
$search = $_GET['search'] ?? '';

try {
    if (!empty($search)) {
        $stmt = $pdo->prepare("SELECT * FROM orders 
            WHERE id LIKE ? 
               OR customer_name LIKE ? 
               OR customer_phone LIKE ?
               OR customer_email LIKE ?
            ORDER BY created_at DESC");
        $searchTerm = "%$search%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        $orders = $stmt->fetchAll();
    } else {
        $orders = getAllOrders($pdo);
    }
} catch (PDOException $e) {
    $orders = [];
    $error = "Erreur lors du chargement des commandes.";
}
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
                <p>Bonjour, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Administrateur') ?></p>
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
                <!-- Search Bar -->
                <div style="margin-bottom: 24px; display: flex; gap: 12px; flex-wrap: wrap;">
                    <form method="GET" action="orders.php" style="display: flex; gap: 12px; flex: 1; min-width: 300px;">
                        <input type="text" name="search" placeholder="Rechercher par N°, nom, téléphone..." 
                               value="<?= htmlspecialchars($search) ?>"
                               style="flex: 1; padding: 10px 16px; border: 1px solid var(--admin-border); border-radius: 8px; font-size: 14px;">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-search"></i> Rechercher
                        </button>
                        <?php if (!empty($search)): ?>
                            <a href="orders.php" class="btn btn-sm" style="background:#eee; color:#333;">
                                <i class="fas fa-times"></i> Effacer
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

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
                                        <p><?= !empty($search) ? "Aucune commande ne correspond à votre recherche." : "Aucune commande pour le moment." ?></p>
                                        <?php if (!empty($search)): ?>
                                            <a href="orders.php" style="color:var(--admin-primary); text-decoration:underline; margin-top:8px; display:inline-block;">Voir toutes les commandes</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($o['id']) ?></strong></td>
                                    <td><?= htmlspecialchars($o['customer_name']) ?></td>
                                    <td><?= htmlspecialchars($o['customer_phone']) ?></td>
                                    <td><strong><?= number_format($o['total_amount'], 0, ',', ' ') ?> FCFA</strong></td>
                                    <td><?= ucfirst(htmlspecialchars(str_replace('_', ' ', $o['payment_method'] ?? '-'))) ?></td>
                                    <td>
                                        <span class="badge badge-<?= htmlspecialchars($o['order_status']) ?>">
                                            <?= ucfirst(htmlspecialchars($o['order_status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= !empty($o['created_at']) ? date('d/m/Y H:i', strtotime($o['created_at'])) : '—' ?></td>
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
