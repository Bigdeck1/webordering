<?php
require_once 'header.php';

// Handle Item Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: menu.php?msg=Item Deleted");
    exit();
}

// Handle Add/Edit Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $desc = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $cat = $_POST['category'];
    $img = sanitize($_POST['image_url']);
    $avail = isset($_POST['available']) ? 1 : 0;

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $stmt = $pdo->prepare("UPDATE menu_items SET name=?, description=?, price=?, category=?, image_url=?, is_available=? WHERE id=?");
        $stmt->execute([$name, $desc, $price, $cat, $img, $avail, $_POST['id']]);
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO menu_items (name, description, price, category, image_url, is_available) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $desc, $price, $cat, $img, $avail]);
    }
    header("Location: menu.php?msg=Success");
    exit();
}

// Fetch Items
$stmt = $pdo->query("SELECT * FROM menu_items ORDER BY category, name");
$items = $stmt->fetchAll();
?>

<div class="card glass">
    <div class="card-header">
        <h3>Menu Inventory</h3>
        <button class="btn btn-primary" onclick="showAddModal()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add New Item
        </button>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <img src="../<?php echo $item['image_url']; ?>" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/40'">
                        <div>
                            <strong style="display: block;"><?php echo $item['name']; ?></strong>
                            <small style="color: var(--text-light);"><?php echo substr($item['description'], 0, 30); ?>...</small>
                        </div>
                    </div>
                </td>
                <td><span style="text-transform: capitalize;"><?php echo $item['category']; ?></span></td>
                <td><strong><?php echo formatCurrency($item['price']); ?></strong></td>
                <td>
                    <span class="badge <?php echo $item['is_available'] ? 'bg-success' : 'bg-danger'; ?>">
                        <?php echo $item['is_available'] ? 'Available' : 'Unavailable'; ?>
                    </span>
                </td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <button class="btn-icon" onclick='editItem(<?php echo json_encode($item); ?>)' title="Edit">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </button>
                        <a href="?delete=<?php echo $item['id']; ?>" class="btn-icon text-danger" onclick="return confirm('Are you sure?')" title="Delete">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div id="itemModal" class="modal-overlay" style="display: none;">
    <div class="modal-card card">
        <h3 id="modalTitle">Add Menu Item</h3>
        <form method="POST" action="menu.php">
            <input type="hidden" name="id" id="itemId">
            <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div class="form-group" style="grid-column: span 2;">
                    <label>Item Name</label>
                    <input type="text" name="name" id="itemName" required class="admin-input">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" id="itemCategory" class="admin-input">
                        <option value="pastil">Pastil</option>
                        <option value="rice">Rice</option>
                        <option value="sides">Sides</option>
                        <option value="drinks">Drinks</option>
                        <option value="desserts">Desserts</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price (PHP)</label>
                    <input type="number" step="0.01" name="price" id="itemPrice" required class="admin-input">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Image URL</label>
                    <input type="text" name="image_url" id="itemImage" placeholder="assets/images/..." class="admin-input">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Description</label>
                    <textarea name="description" id="itemDesc" rows="3" class="admin-input"></textarea>
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="available" id="itemAvail" checked> Available for sale
                    </label>
                </div>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px;">
                <button type="button" class="btn" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Item</button>
            </div>
        </form>
    </div>
</div>

<style>
    .admin-input { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); font-family: inherit; }
    .btn-icon { background: var(--bg-warm); color: var(--green-primary); padding: 8px; border-radius: 8px; transition: var(--transition); }
    .btn-icon:hover { background: var(--green-primary); color: var(--white); }
    .text-danger { color: var(--red-primary); }
    .text-danger:hover { background: var(--red-primary); color: var(--white); }
    
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 1000; }
    .modal-card { width: 100%; max-width: 500px; padding: 40px; }
</style>

<script>
function showAddModal() {
    document.getElementById('modalTitle').innerText = 'Add New Item';
    document.getElementById('itemId').value = '';
    document.getElementById('itemName').value = '';
    document.getElementById('itemPrice').value = '';
    document.getElementById('itemDesc').value = '';
    document.getElementById('itemModal').style.display = 'flex';
}

function editItem(item) {
    document.getElementById('modalTitle').innerText = 'Edit Item';
    document.getElementById('itemId').value = item.id;
    document.getElementById('itemName').value = item.name;
    document.getElementById('itemCategory').value = item.category;
    document.getElementById('itemPrice').value = item.price;
    document.getElementById('itemImage').value = item.image_url;
    document.getElementById('itemDesc').value = item.description;
    document.getElementById('itemAvail').checked = item.is_available == 1;
    document.getElementById('itemModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('itemModal').style.display = 'none';
}
</script>

<?php require_once 'footer.php'; ?>
