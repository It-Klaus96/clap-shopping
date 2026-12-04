<?php
require_once '../config.php';
requireLogin();

// Handle delete with security checks
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $productId = $_GET['delete'];
    
    try {
        // First check if product exists
        $check = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $check->execute([$productId]);
        $product = $check->fetch();
        
        if ($product) {
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            header("Location: products.php?deleted=1");
            exit;
        }
    } catch (PDOException $e) {
        $error = "Erreur lors de la suppression.";
    }
}

$products = getAllProducts($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les produits — Administration</title>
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
                <a href="products.php" class="active"><i class="fas fa-box"></i> Produits</a>
                <a href="orders.php"><i class="fas fa-shopping-basket"></i> Commandes</a>
                <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </nav>
        </aside>

        <main class="admin-main">
            <div class="admin-header">
                <h1>Produits</h1>
                <div class="admin-header-actions">
                    <a href="product-edit.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Ajouter un produit
                    </a>
                </div>
            </div>

            <div class="admin-content">
                <?php if (isset($_GET['deleted'])): ?>
                    <div class="alert alert-success">Produit supprimé avec succès.</div>
                <?php endif; ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if (empty($products)): ?>
                    <div style="text-align:center; padding:40px; color:#777;">
                        <i class="fas fa-box-open" style="font-size:3rem; color:#ddd;"></i>
                        <p style="margin:16px 0;">Aucun produit trouvé.</p>
                        <a href="product-edit.php" class="btn btn-primary">Ajouter le premier produit</a>
                    </div>
                <?php else: ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Catégorie</th>
                                <th>Prix (FCFA)</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['id']) ?></td>
                                <td><strong><?= htmlspecialchars($product['name']) ?></strong></td>
                                <td><?= htmlspecialchars($product['category'] ?? '—') ?></td>
                                <td><?= number_format($product['price'], 0, ',', ' ') ?></td>
                                <td>
                                    <?= (int)$product['stock'] ?>
                                    <?php if ((int)$product['stock'] === 0): ?>
                                        <span style="color:var(--admin-danger); font-size:11px;">Rupture</span>
                                    <?php elseif ((int)$product['stock'] < 5): ?>
                                        <span style="color:var(--admin-warning); font-size:11px;">Faible</span>
                                    <?php endif; ?>
                                </td>
                                <td class="admin-actions">
                                    <a href="product-edit.php?id=<?= urlencode($product['id']) ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <a href="products.php?delete=<?= urlencode($product['id']) ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.');">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
