<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin/menu.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Pastil-an</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/global.css">
    <style>
        body {
            background: linear-gradient(135deg, var(--green-dark) 0%, var(--green-primary) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: var(--radius-lg);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: var(--shadow-lg);
        }
        .auth-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 30px;
            text-decoration: none;
        }
        .auth-logo img { width: 48px; height: 48px; }
        .auth-logo span { 
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem; font-weight: 800; color: var(--white); 
        }
        h2 { text-align: center; color: var(--text-dark); margin-bottom: 24px; font-size: 1.8rem; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; color: var(--text-gray); font-size: 0.85rem; font-weight: 600; margin-bottom: 8px; }
        input {
            width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid var(--border);
            background: var(--white); color: var(--text-dark); font-size: 1rem; transition: var(--transition);
        }
        input:focus { border-color: var(--green-primary); background: var(--white); outline: none; box-shadow: 0 0 0 4px rgba(35, 104, 68, 0.1); }
        
        .error-msg {
            background: rgba(230, 46, 46, 0.15); border: 1px solid var(--red-primary);
            color: #ff9999; padding: 12px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 20px;
            text-align: center;
        }
        
        .btn-auth {
            width: 100%; padding: 14px; border-radius: 12px; background: var(--yellow);
            color: var(--green-dark); font-weight: 800; font-size: 1rem; margin-top: 10px;
            box-shadow: 0 4px 15px rgba(250, 204, 21, 0.3);
        }
        .btn-auth:hover { background: var(--yellow-light); transform: translateY(-2px); }
        
        .auth-footer { text-align: center; margin-top: 24px; color: rgba(255,255,255,0.6); font-size: 0.9rem; }
        .auth-footer a { color: var(--yellow); font-weight: 700; }
    </style>
</head>
<body>
    <div class="auth-card">
        <a href="index.php" class="auth-logo">
            <img src="https://img.icons8.com/color/96/rice-bowl.png" alt="Logo">
            <span>Pastil-an</span>
        </a>
        
        <h2>Welcome Back</h2>
        
        <?php if ($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="name@example.com" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn btn-auth">Sign In</button>
        </form>
        
        <div class="auth-footer">
            Don't have an account? <a href="register.php">Sign Up</a>
        </div>
    </div>
</body>
</html>
