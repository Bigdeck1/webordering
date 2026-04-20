<?php include_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " | Pastil-an" : "Pastil-an | Filipino Comfort Food"; ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/global.css">
    <?php if (isset($extraCSS)): ?>
        <link rel="stylesheet" href="assets/css/<?php echo $extraCSS; ?>">
    <?php endif; ?>
</head>
<body>
    <nav class="navbar glass" id="navbar">
        <div class="navbar-brand">
            <a href="index.php">
                <img src="https://img.icons8.com/color/96/rice-bowl.png" alt="Logo" class="logo">
                <span class="brand-name">Pastil-<span style="color: var(--green-primary)">an</span></span>
            </a>
        </div>
        
        <div class="navbar-links">
            <a href="index.php" class="<?php echo ($currentPage == 'home') ? 'active' : ''; ?>">Home</a>
            <a href="menu.php" class="<?php echo ($currentPage == 'menu') ? 'active' : ''; ?>">Menu</a>
            <a href="#story">Our Story</a>
            <a href="#contact">Contact</a>
        </div>

        <div class="navbar-actions">
            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                    <a href="admin/menu.php" class="btn btn-login">Dashboard</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-login">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-login">Login</a>
            <?php endif; ?>
            
            <button class="cart-icon" onclick="toggleCart()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                <span class="badge" id="cartBadge">0</span>
            </button>
            
            <button class="mobile-toggle" onclick="toggleMobileMenu()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
        </div>
    </nav>

    <style>
    .navbar {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 5%;
        z-index: 1000;
        transition: var(--transition);
    }
    .navbar-brand a { display: flex; align-items: center; gap: 10px; }
    .navbar-brand .logo { width: 44px; height: 44px; }
    .navbar-brand .brand-name { font-size: 1.6rem; font-weight: 800; color: var(--red-primary); }
    
    .navbar-links { display: flex; gap: 30px; }
    .navbar-links a { 
        font-size: 0.95rem; font-weight: 600; color: var(--text-gray); 
        position: relative; padding: 5px 0;
    }
    .navbar-links a:hover::after, .navbar-links a.active::after { width: 100%; }

    .mobile-toggle { display: none; background: transparent; color: var(--green-primary); }
    
    @media (max-width: 768px) {
        .navbar-links {
            display: none; position: absolute; top: 72px; left: 0; right: 0;
            background: var(--white); flex-direction: column; padding: 20px;
            gap: 15px; box-shadow: var(--shadow-md); border-top: 1px solid var(--border);
        }
        .navbar-links.show { display: flex; }
        .mobile-toggle { display: block; }
    }

    .navbar-actions { display: flex; align-items: center; gap: 20px; }
    .btn-login { 
        border: 2px solid var(--green-primary); color: var(--green-primary);
        padding: 8px 24px;
    }
    .btn-login:hover { background: var(--green-primary); color: var(--white); }
    
    .cart-icon {
        background: var(--green-primary); color: var(--white);
        width: 44px; height: 44px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        position: relative; box-shadow: var(--shadow-sm);
    }
    .cart-icon .badge {
        position: absolute; top: -5px; right: -5px;
        background: var(--red-primary); width: 20px; height: 20px;
        border-radius: 50%; font-size: 10px; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
    }
    </style>
