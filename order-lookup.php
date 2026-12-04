<?php
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $orderId = trim($input['orderId'] ?? '');

    if (empty($orderId)) {
        echo json_encode(['success' => false, 'error' => 'Order ID is required']);
        exit;
    }

    // ✅ Fixed: Use ONLY column names that exist in YOUR database
    $stmt = $pdo->prepare("
        SELECT id, order_status, total_amount, created_at, customer_name
        FROM orders
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo json_encode(['success' => false, 'error' => 'Commande introuvable']);
        exit;
    }

    // ✅ Fixed: JOIN with products to get product names
    $stmtItems = $pdo->prepare("
        SELECT oi.quantity, oi.price_at_purchase, p.name, p.image
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    $stmtItems->execute([$order['id']]);
    $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

    // ✅ Return data matching what your frontend expects
    echo json_encode([
        'success' => true,
        'order' => [
            'id' => $order['id'],
            'order_status' => $order['order_status'],
            'total_amount' => $order['total_amount'],
            'created_at' => $order['created_at'],
            'customer_name' => $order['customer_name']
        ],
        'items' => $items ?: []
    ]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request method']);
?>
