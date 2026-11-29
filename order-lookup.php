<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $orderId = trim($data['orderId'] ?? '');

    if (empty($orderId)) {
        echo json_encode(['success' => false, 'error' => 'Order ID missing']);
        exit;
    }

    $order = getOrderById($pdo, $orderId);

    if (!$order) {
        echo json_encode(['success' => false]);
        exit;
    }

    $items = getOrderItems($pdo, $orderId);

    echo json_encode([
        'success' => true,
        'order' => $order,
        'items' => $items
    ]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request']);
?>
