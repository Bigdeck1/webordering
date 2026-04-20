<?php
require_once 'header.php';

// Handle Status Update
if (isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $orderId]);
    header("Location: orders.php?msg=Status Updated");
    exit();
}

// Fetch Orders with User Info
$stmt = $pdo->query("
    SELECT o.*, u.full_name, u.email 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();
?>

<div class="card glass">
    <div class="card-header">
        <h3>Customer Orders</h3>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td>
                    <strong><?php echo $order['full_name']; ?></strong>
                    <br><small><?php echo $order['email']; ?></small>
                </td>
                <td><strong><?php echo formatCurrency($order['total_amount']); ?></strong></td>
                <td>
                    <span class="badge status-<?php echo $order['status']; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </td>
                <td><?php echo date('M d, H:i', strtotime($order['created_at'])); ?></td>
                <td>
                    <form method="POST" style="display: flex; gap: 8px;">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <select name="status" class="admin-select" onchange="this.form.submit()">
                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="preparing" <?php echo $order['status'] == 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                            <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                        <input type="hidden" name="update_status" value="1">
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<style>
    .status-pending { background: #fffaf0; color: #9c4221; }
    .status-preparing { background: #ebf8ff; color: #2b6cb0; }
    .status-completed { background: #e6fffa; color: #2c7a7b; }
    .status-cancelled { background: #fff5f5; color: #c53030; }
    
    .admin-select {
        padding: 6px 12px;
        border-radius: 6px;
        border: 1px solid var(--border);
        font-size: 0.85rem;
        background: var(--white);
    }
</style>

<script>
    document.getElementById('pageTitle').innerText = 'Customer Orders';
</script>

<?php require_once 'footer.php'; ?>
