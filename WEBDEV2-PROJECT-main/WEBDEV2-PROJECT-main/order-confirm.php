<?php
$pageTitle = "Order Confirmed";
$currentPage = "menu";
include 'includes/header.php';
?>

<div class="confirm-page">
    <div class="confirm-card glass fade-in visible">
        <div class="success-icon">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h1>Order Received!</h1>
        <p>Thank you for choosing <strong>Pastil-an</strong>. Your authentic Filipino meal is being prepared with care.</p>
        
        <div class="order-details">
            <div class="detail-row">
                <span>Estimated Delivery</span>
                <strong>30-45 Mins</strong>
            </div>
            <div class="detail-row">
                <span>Payment Method</span>
                <strong>Cash on Delivery</strong>
            </div>
            <div class="detail-row">
                <span>Status</span>
                <span class="badge bg-success">Pending Approval</span>
            </div>
        </div>

        <div class="actions">
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
            <a href="menu.php" class="btn btn-primary">Our Menu</a>
        </div>
    </div>
</div>

<style>
    .confirm-page {
        min-height: 85vh; padding: 120px 5% 80px; background: var(--bg-warm);
        display: flex; align-items: center; justify-content: center;
    }
    .confirm-card {
        max-width: 550px; width: 100%; padding: 60px 40px; text-align: center; border-radius: var(--radius-lg);
    }
    .success-icon {
        width: 110px; height: 110px; background: var(--green-primary); color: var(--white);
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        margin: 0 auto 30px; box-shadow: 0 12px 30px rgba(35, 104, 68, 0.25);
    }
    .confirm-card h1 { font-size: 2.8rem; color: var(--green-dark); margin-bottom: 15px; }
    .confirm-card p { color: var(--text-gray); font-size: 1.15rem; line-height: 1.6; margin-bottom: 45px; }
    
    .order-details {
        background: rgba(0,0,0,0.04); border-radius: 16px; padding: 25px; margin-bottom: 45px;
    }
    .detail-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 1rem; }
    .detail-row:last-child { margin-bottom: 0; }
    
    .actions { display: flex; gap: 20px; justify-content: center; }
</style>

<script>
    localStorage.removeItem('cart');
</script>

<?php include 'includes/footer.php'; ?>
