<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';

// Check if logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to place an order.']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || empty($input['items'])) {
    echo json_encode(['success' => false, 'message' => 'No items in order.']);
    exit();
}

try {
    $pdo->beginTransaction();

    // 1. Create Order
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, delivery_address, payment_method, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->execute([
        $_SESSION['user_id'],
        $input['total'],
        $input['address'] ?? 'Default Address',
        $input['payment']
    ]);
    $orderId = $pdo->lastInsertId();

    // 2. Add Order Items
    $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price_at_time) VALUES (?, ?, ?, ?)");
    foreach ($input['items'] as $item) {
        $itemStmt->execute([
            $orderId,
            $item['id'],
            $item['qty'],
            $item['price']
        ]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'order_id' => $orderId]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
