<?php
require_once 'header.php';

// Stats Calculation
$totalSales = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0;
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$popularItem = $pdo->query("SELECT name FROM menu_items m JOIN order_items oi ON m.id = oi.menu_item_id GROUP BY m.id ORDER BY SUM(quantity) DESC LIMIT 1")->fetchColumn() ?: 'None';

// Recent Customer Activity
$recentUsers = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<div class="reports-grid">
    <div class="stat-card glass">
        <div class="stat-icon" style="background: rgba(35, 104, 68, 0.1); color: var(--green-primary);">₱</div>
        <div class="stat-info">
            <small>Total Revenue</small>
            <h3><?php echo formatCurrency($totalSales); ?></h3>
        </div>
    </div>
    <div class="stat-card glass">
        <div class="stat-icon" style="background: rgba(250, 204, 21, 0.1); color: var(--yellow);">📦</div>
        <div class="stat-info">
            <small>Pending Orders</small>
            <h3><?php echo $pendingOrders; ?></h3>
        </div>
    </div>
    <div class="stat-card glass">
        <div class="stat-icon" style="background: rgba(230, 46, 46, 0.1); color: var(--red-primary);">👥</div>
        <div class="stat-info">
            <small>Total Customers</small>
            <h3><?php echo $totalUsers; ?></h3>
        </div>
    </div>
    <div class="stat-card glass">
        <div class="stat-icon" style="background: rgba(45, 122, 82, 0.1); color: #2d7a52;">🔥</div>
        <div class="stat-info">
            <small>Best Seller</small>
            <h3><?php echo $popularItem; ?></h3>
        </div>
    </div>
</div>

<div class="card glass" style="margin-top: 40px;">
    <div class="card-header">
        <h3>Newest Customers</h3>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Email</th>
                <th>Joined Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentUsers as $user): ?>
            <tr>
                <td><strong><?php echo $user['full_name']; ?></strong></td>
                <td><?php echo $user['email']; ?></td>
                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<style>
    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
    }
    .stat-card {
        padding: 30px;
        display: flex;
        align-items: center;
        gap: 20px;
        border-radius: var(--radius-md);
    }
    .stat-icon {
        width: 60px; height: 60px;
        border-radius: 15px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        font-weight: 800;
    }
    .stat-info small { color: var(--text-light); text-transform: uppercase; font-size: 0.75rem; font-weight: 700; letter-spacing: 1px; }
    .stat-info h3 { font-size: 1.6rem; color: var(--text-dark); margin-top: 5px; }
</style>

<script>
    document.getElementById('pageTitle').innerText = 'System Reports';
</script>

<?php require_once 'footer.php'; ?>
