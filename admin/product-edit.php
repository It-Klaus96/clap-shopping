<?php
require_once '../config.php';
requireLogin();

// Get active categories
try {
    $categories = $pdo->query("SELECT id, name FROM categories WHERE status = 1 ORDER BY name")->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}

$id = $_GET['id'] ?? null;
$product = null;

// Edit mode: load existing product
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        header("Location: products.php");
        exit;
    }
}

// Handle form submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $errors[] = "Requête invalide. Veuillez réessayer.";
    }
    
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $categoryId = (int)($_POST['category_id'] ?? 0);

    // Validation
    if (empty($name)) $errors[] = "Le nom du produit est obligatoire.";
    if ($price <= 0) $errors[] = "Le prix doit être supérieur à 0.";
    if (empty($image)) $errors[] = "Le chemin de l'image est obligatoire.";
    if ($stock < 0) $errors[] = "Le stock ne peut pas être négatif.";
    if ($categoryId <= 0) $errors[] = "Veuillez choisir une catégorie.";

    if (empty($errors)) {
        try {
            if ($id) {
                // Update existing product
                $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, description=?, image=?, stock=?, category_id=? WHERE id=?");
                $stmt->execute([$name, $price, $description, $image, $stock, $categoryId, $id]);
            } else {
                // Create new product
                $stmt = $pdo->prepare("INSERT INTO products (name, price, description, image, stock, category_id) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $price, $description, $image, $stock, $categoryId]);
            }
            header("Location: products.php?saved=1");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de l'enregistrement. Veuillez réessayer.";
        }
    }
    
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
} else {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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
                <h1><?= $id ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>
                <div class="admin-header-actions">
                    <a href="products.php" class="btn btn-sm" style="background:#eee; color:#333;">← Retour</a>
                </div>
            </div>

            <div class="admin-content">
                <?php if (!empty($errors)): ?>
                    <?php foreach ($errors as $error): ?>
                        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div class="table-wrapper" style="max-width: 700px; padding: 30px;">
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                        
                        <div class="form-group">
                            <label for="name">Nom du produit *</label>
                            <input type="text" id="name" name="name" 
                                   value="<?= $product ? htmlspecialchars($product['name']) : htmlspecialchars($_POST['name'] ?? '') ?>" 
                                   required autofocus>
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Prix (FCFA) *</label>
                            <input type="number" id="price" name="price" 
                                   value="<?= $product ? htmlspecialchars($product['price']) : htmlspecialchars($_POST['price'] ?? '') ?>" 
                                   step="1" min="1" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="4"><?= $product ? htmlspecialchars($product['description']) : htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Chemin de l'image *</label>
                            <input type="text" id="image" name="image" 
                                   value="<?= $product ? htmlspecialchars($product['image']) : htmlspecialchars($_POST['image'] ?? '') ?>" 
                                   placeholder="ex: images/produit-1.jpg" required>
                            <?php if ($product && !empty($product['image'])): ?>
                                <div style="margin-top:8px;">
                                    <img src="<?= htmlspecialchars($product['image']) ?>" alt="Aperçu" 
                                         style="max-height:80px; border-radius:4px; border:1px solid #ddd;"
                                         onerror="this.style.display='none'">
                                    <small style="color:#666; display:block; margin-top:4px;">Aperçu actuel</small>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="stock">Stock *</label>
                            <input type="number" id="stock" name="stock" 
                                   value="<?= $product ? htmlspecialchars($product['stock']) : htmlspecialchars($_POST['stock'] ?? '0') ?>" 
                                   min="0" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="category_id">Catégorie *</label>
                            <select id="category_id" name="category_id" required>
                                <option value="">Choisir une catégorie</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= (int)$category['id'] ?>" 
                                        <?= ($product && (int)$product['category_id'] === (int)$category['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($categories)): ?>
                                <p style="color:var(--admin-warning); font-size:13px; margin-top:8px;">
                                    <i class="fas fa-exclamation-triangle"></i> Aucune catégorie disponible. Créez-en une d'abord dans votre base de données.
                                </p>
                            <?php endif; ?>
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
