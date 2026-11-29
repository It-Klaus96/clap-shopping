<?php
require_once '../config.php';
requireLogin();

$categories = $pdo->query("SELECT id, name FROM categories WHERE status = 1 ORDER BY name")->fetchAll();
$id = $_GET['id'] ?? null;
$product = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $image = trim($_POST['image']);
    $stock = (int)$_POST['stock'];
    $categoryId = (int)($_POST['category_id'] ?? 0);

    if ($id) {
        $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, description=?, image=?, stock=?, category_id=? WHERE id=?");
        $stmt->execute([$name, $price, $description, $image, $stock, $categoryId, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, price, description, image, stock, category_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $description, $image, $stock, $categoryId]);
    }

    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? 'Modifier' : 'Ajouter' ?> un produit — Administration</title>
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
                <a href="products.php" class="active"><i class="fas fa-box"></i> Produits</a>
                <a href="orders.php"><i class="fas fa-shopping-basket"></i> Commandes</a>
                <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </nav>
        </aside>

        <main class="admin-main">
            <div class="admin-header">
                <h1><?= $id ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>
                <div class="admin-header-actions">
                    <a href="products.php" class="btn btn-sm" style="background:#eee; color:#333;">← Retour</a>
                </div>
            </div>

            <div class="admin-content">
                <div class="table-wrapper" style="max-width: 700px; padding: 30px;">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Nom du produit *</label>
                            <input type="text" name="name" value="<?= $product ? htmlspecialchars($product['name']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Prix (FCFA) *</label>
                            <input type="number" name="price" value="<?= $product ? htmlspecialchars($product['price']) : '' ?>" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" rows="4"><?= $product ? htmlspecialchars($product['description']) : '' ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Chemin de l'image *</label>
                            <input type="text" name="image" value="<?= $product ? htmlspecialchars($product['image']) : '' ?>" placeholder="ex: images/product-1.jpg" required>
                        </div>
                        <div class="form-group">
                            <label>Stock *</label>
                            <input type="number" name="stock" value="<?= $product ? htmlspecialchars($product['stock']) : '' ?>" min="0" required>
                        </div>
                        <div class="form-group">
                            <label>Catégorie *</label>
                            <select name="category_id" required>
                                <option value="">Choisir une catégorie</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= (int)$category['id'] ?>" <?= $product && (int)$product['category_id'] === (int)$category['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?= $id ? 'Mettre à jour' : 'Ajouter le produit' ?>
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
