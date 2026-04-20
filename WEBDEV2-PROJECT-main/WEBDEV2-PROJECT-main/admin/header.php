<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();

$adminName = $_SESSION['user_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Pastil-an</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/global.css">
    <style>
        :root {
            --sidebar-width: 280px;
            --topbar-height: 80px;
            --admin-bg: #f8fafc;
        }
        body { background: var(--admin-bg); display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: var(--green-dark);
            color: var(--white);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 100;
            box-shadow: 4px 0 24px rgba(0,0,0,0.1);
        }
        .sidebar-brand {
            padding: 40px 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .sidebar-brand img { width: 44px; }
        .sidebar-brand span { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 800; }
        
        .sidebar-nav { padding: 30px 0; flex: 1; }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px 30px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: var(--transition);
            font-weight: 600;
            font-size: 0.95rem;
        }
        .nav-link:hover {
            color: var(--white);
            background: rgba(255,255,255,0.03);
        }
        .nav-link.active {
            color: var(--white);
            background: rgba(255,255,255,0.08);
            border-left: 5px solid var(--yellow);
        }
        
        .sidebar-footer { padding: 30px; border-top: 1px solid rgba(255,255,255,0.05); }
        .logout-btn { color: #fecaca; display: flex; align-items: center; gap: 12px; text-decoration: none; font-weight: 700; transition: var(--transition); }
        .logout-btn:hover { color: var(--white); transform: translateX(5px); }

        /* Main Content */
        .admin-main {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            height: var(--topbar-height);
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            border-bottom: 1px solid var(--border);
        }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .user-text { text-align: right; }
        .user-text strong { display: block; font-size: 0.95rem; }
        .user-text small { color: var(--text-light); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .avatar { width: 44px; height: 44px; background: var(--green-primary); color: var(--white); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.2rem; }
        
        .content-area { padding: 50px 40px; }
        
        /* Dashboard Tables */
        .card { padding: 35px; border-radius: var(--radius-lg); border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .card-header h3 { font-size: 1.5rem; font-weight: 800; }
        
        .admin-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
        .admin-table th { text-align: left; padding: 15px 20px; color: var(--text-light); text-transform: uppercase; font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; }
        .admin-table td { padding: 20px; background: var(--white); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .admin-table td:first-child { border-left: 1px solid var(--border); border-radius: 12px 0 0 12px; }
        .admin-table td:last-child { border-right: 1px solid var(--border); border-radius: 0 12px 12px 0; }
        
        /* Badges */
        .status-badge { padding: 6px 14px; border-radius: 8px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; }
    </style>
</head>
<body>
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <img src="https://img.icons8.com/color/96/rice-bowl.png" alt="Logo">
            <span>Pastil-an</span>
        </div>
        <nav class="sidebar-nav">
            <a href="menu.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'menu.php' ? 'active' : ''; ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                Inventory
            </a>
            <a href="orders.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                Orders
            </a>
            <a href="reports.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                Analytics
            </a>
        </nav>
        <div class="sidebar-footer">
            <a href="../logout.php" class="logout-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Sign Out
            </a>
        </div>
    </aside>

    <main class="admin-main">
        <header class="topbar">
            <h2 id="pageTitle" style="font-family: 'Inter', sans-serif; font-weight: 800; font-size: 1.6rem; color: var(--text-dark);">Overview</h2>
            <div class="user-info">
                <div class="user-text">
                    <strong><?php echo $adminName; ?></strong>
                    <small>Administrator</small>
                </div>
                <div class="avatar"><?php echo substr($adminName, 0, 1); ?></div>
            </div>
        </header>
        <div class="content-area">
