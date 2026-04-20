<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashed_password])) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Pastil-an</title>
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
            max-width: 450px;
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
            margin-bottom: 24px;
            text-decoration: none;
        }
        .auth-logo img { width: 44px; height: 44px; }
        .auth-logo span { 
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem; font-weight: 800; color: var(--white); 
        }
        h2 { text-align: center; color: var(--text-dark); margin-bottom: 24px; font-size: 1.8rem; }
        
        .form-group { margin-bottom: 15px; }
        label { display: block; color: var(--text-gray); font-size: 0.85rem; font-weight: 600; margin-bottom: 6px; }
        input {
            width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid var(--border);
            background: var(--white); color: var(--text-dark); font-size: 0.95rem; transition: var(--transition);
        }
        input:focus { border-color: var(--green-primary); background: var(--white); outline: none; box-shadow: 0 0 0 4px rgba(35, 104, 68, 0.1); }
        
        .error-msg { background: rgba(230, 46, 46, 0.1); border: 1px solid var(--red-primary); color: var(--red-dark); padding: 10px; border-radius: 8px; font-size: 0.8rem; margin-bottom: 15px; text-align: center; }
        .success-msg { background: rgba(35, 104, 68, 0.1); border: 1px solid var(--green-primary); color: var(--green-dark); padding: 10px; border-radius: 8px; font-size: 0.8rem; margin-bottom: 15px; text-align: center; }
        
        .btn-auth {
            width: 100%; padding: 14px; border-radius: 12px; background: var(--yellow);
            color: var(--green-dark); font-weight: 800; font-size: 1rem; margin-top: 10px;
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
        
        <h2>Create Account</h2>
        
        <?php if ($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success-msg"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Juan Dela Cruz" required>
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="juan@example.com" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Min. 8 characters" required>
            </div>
            
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Re-type password" required>
            </div>
            
            <button type="submit" class="btn btn-auth">Create Account</button>
        </form>
        
        <div class="auth-footer">
            Already have an account? <a href="login.php">Sign In</a>
        </div>
    </div>
</body>
</html>
