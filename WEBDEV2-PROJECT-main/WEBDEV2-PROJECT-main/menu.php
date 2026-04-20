<?php
$pageTitle = "Explore Our Menu";
$currentPage = "menu";
$extraCSS = "menu.css";
include 'includes/header.php';
require_once 'includes/db.php';

// Fetch all menu items
$stmt = $pdo->query("SELECT * FROM menu_items WHERE is_available = 1");
$menuItems = $stmt->fetchAll();

// Group items by category
$categories = [];
foreach ($menuItems as $item) {
    $categories[$item['category']][] = $item;
}
?>

<div class="menu-hero">
    <div class="container fade-in visible">
        <h1>Handcrafted <span class="highlight">Delights</span></h1>
        <p>Explore our selection of traditional Mindanaoan flavors.</p>
    </div>
</div>

<div class="menu-page">
    <div class="menu-container">
        <!-- Products Section -->
        <main class="menu-main">
            <div class="category-tabs glass fade-in visible">
                <button class="category-btn active" data-category="all">All Items</button>
                <button class="category-btn" data-category="pastil">Pastil</button>
                <button class="category-btn" data-category="rice">Rice</button>
                <button class="category-btn" data-category="sides">Sides</button>
                <button class="category-btn" data-category="drinks">Drinks</button>
                <button class="category-btn" data-category="desserts">Desserts</button>
            </div>

            <div class="menu-grid" id="menuGrid">
                <?php foreach ($menuItems as $item): ?>
                <div class="menu-card fade-in visible" data-category="<?php echo $item['category']; ?>">
                    <div class="card-image">
                        <img src="<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>" onerror="this.src='https://via.placeholder.com/300x200/236844/fff?text=Rice+Bowl'">
                        <span class="category-badge"><?php echo ucfirst($item['category']); ?></span>
                    </div>
                    <div class="card-body">
                        <div class="card-header">
                            <h3><?php echo $item['name']; ?></h3>
                            <span class="price"><?php echo formatCurrency($item['price']); ?></span>
                        </div>
                        <p class="desc"><?php echo $item['description']; ?></p>
                        <button class="btn btn-add" onclick="addToCart(<?php 
                            echo htmlspecialchars(json_encode([
                                'id' => $item['id'],
                                'name' => $item['name'],
                                'price' => (float)$item['price']
                            ])); 
                        ?>)">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Add to Cart
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>

        <!-- Cart Sidebar -->
        <aside class="cart-sidebar">
            <div class="cart-card glass fade-in visible">
                <div class="cart-header">
                    <h3>Your Selection</h3>
                    <span class="item-count" id="cartCount">0 items</span>
                </div>
                
                <div class="cart-items" id="cartContainer">
                    <div class="empty-cart">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        <p>Your cart is empty</p>
                    </div>
                </div>

                <div class="cart-footer" id="cartFooter" style="display: none;">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal">₱0.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery</span>
                        <span>₱20.00</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="totalAmount">₱0.00</span>
                    </div>
                    
                    <div class="payment-section">
                        <h4>Payment</h4>
                        <div class="payment-grid">
                            <label class="pay-opt"><input type="radio" name="pay" value="COD" checked><span>COD</span></label>
                            <label class="pay-opt"><input type="radio" name="pay" value="GCash"><span>GCash</span></label>
                            <label class="pay-opt"><input type="radio" name="pay" value="Card"><span>Card</span></label>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100" onclick="checkout()">
                        Checkout Now
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function addToCart(item) {
    const existing = cart.find(i => i.id === item.id);
    if (existing) {
        existing.qty++;
    } else {
        cart.push({...item, qty: 1});
    }
    updateCart();
}

function updateCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
    updateBadge();
}

function renderCart() {
    const container = document.getElementById('cartContainer');
    const footer = document.getElementById('cartFooter');
    
    if (cart.length === 0) {
        container.innerHTML = `<div class="empty-cart"><p>Your cart is empty</p></div>`;
        footer.style.display = 'none';
        return;
    }

    footer.style.display = 'block';
    container.innerHTML = cart.map(item => `
        <div class="cart-item">
            <div class="item-info">
                <strong>${item.name}</strong>
                <span>₱${item.price.toFixed(2)} x ${item.qty}</span>
            </div>
            <div class="item-actions">
                <button class="qty-btn" onclick="changeQty(${item.id}, -1)">-</button>
                <button class="qty-btn" onclick="changeQty(${item.id}, 1)">+</button>
                <button class="del-btn" onclick="removeItem(${item.id})">×</button>
            </div>
        </div>
    `).join('');

    const sub = cart.reduce((s, i) => s + (i.price * i.qty), 0);
    document.getElementById('subtotal').innerText = '₱' + sub.toFixed(2);
    document.getElementById('totalAmount').innerText = '₱' + (sub + 20).toFixed(2);
    document.getElementById('cartCount').innerText = cart.length + ' items';
}

function changeQty(id, delta) {
    const item = cart.find(i => i.id === id);
    if (item) {
        item.qty += delta;
        if (item.qty <= 0) removeItem(id);
        else updateCart();
    }
}

function removeItem(id) {
    cart = cart.filter(i => i.id !== id);
    updateCart();
}

function updateBadge() {
    const total = cart.reduce((s, i) => s + i.qty, 0);
    document.getElementById('cartBadge').innerText = total;
}

function checkout() {
    if (cart.length === 0) return;
    // For now, redirect to login if not logged in, or confirmation
    window.location.href = 'order-confirm.php';
}

document.addEventListener('DOMContentLoaded', () => {
    updateBadge();
    renderCart();

    // Category Filtering
    const btns = document.querySelectorAll('.category-btn');
    const cards = document.querySelectorAll('.menu-card');

    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            btns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            const cat = btn.dataset.category;
            cards.forEach(card => {
                if (cat === 'all' || card.dataset.category === cat) {
                    card.style.display = 'block';
                    setTimeout(() => card.style.opacity = '1', 10);
                } else {
                    card.style.opacity = '0';
                    setTimeout(() => card.style.display = 'none', 300);
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
