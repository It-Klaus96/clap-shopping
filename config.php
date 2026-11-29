<?php
session_start();

$host = 'localhost';
$dbname = 'clap_shopping';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch(PDOException $e) {
    die("❌ Erreur de connexion : " . $e->getMessage());
}

function getAllProducts($pdo) {
    $stmt = $pdo->query("
        SELECT products.*, categories.name AS category
        FROM products
        LEFT JOIN categories ON products.category_id = categories.id
        ORDER BY products.id
    ");
    return $stmt->fetchAll();
}

function getProductById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getAllOrders($pdo) {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

function getOrderById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getOrderItems($pdo, $orderId) {
    $stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: admin/login.php");
        exit;
    }
}

function loginUser($pdo, $username, $password) {
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user) {
        return false;
    }

    $storedPassword = $user['password'];
    $passwordMatches = password_verify($password, $storedPassword);
    $isLegacyPassword = password_get_info($storedPassword)['algo'] === null;

    if (!$passwordMatches && $isLegacyPassword && hash_equals($storedPassword, $password)) {
        $passwordMatches = true;
        $stmt = $pdo->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
    }

    if ($passwordMatches) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['full_name'];
        return true;
    }

    return false;
}

function logoutUser() {
    session_unset();
    session_destroy();
}
?>
