<?php
session_start();
require_once 'config/db_config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Check for static admin login first
        if ($email === 'admin@school.com' && $password === 'admin123') {
            $_SESSION['user_id'] = 999;
            $_SESSION['email'] = 'admin@school.com';
            $_SESSION['full_name'] = 'System Administrator';
            $_SESSION['role'] = 'admin';
            header('Location: admin/admin_dashboard.php');
            exit();
        }
        
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Check approval status for staff users
                if ($user['role'] === 'staff' && $user['approval_status'] !== 'approved') {
                    if ($user['approval_status'] === 'pending') {
                        $error = 'Your staff account is pending approval. Please contact the administrator.';
                    } elseif ($user['approval_status'] === 'rejected') {
                        $error = 'Your staff account has been rejected. Please contact the administrator for more information.';
                    }
                } else {
                    // Set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Redirect based on role
                    switch ($user['role']) {
                        case 'staff':
                            header('Location: staff/staff_dashboard.php');
                            break;
                        case 'parent':
                            header('Location: parent/parent_dashboard.php');
                            break;
                        default:
                            header('Location: pages/home.html');
                    }
                    exit();
                }
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Database error. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Kigali Little Stars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff0f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .back-home {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 10px 20px;
            background: #bb64b4;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .back-home:hover {
            background: #bd629f;
            transform: translateY(-2px);
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        
        .logo {
            margin-bottom: 30px;
        }
        
        .logo svg {
            width: 80px;
            height: 80px;
        }
        
        h1 {
            color: #bb64b4;
            margin-bottom: 10px;
            font-size: 24px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }
        
        input:focus {
            outline: none;
            border-color: #bb64b4;
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            background: #bb64b4;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .btn:hover {
            background: #bd629f;
        }
        
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .register-links {
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }
        
        .register-links a {
            color: #bb64b4;
            text-decoration: none;
            font-weight: bold;
        }
        
        .register-links a:hover {
            text-decoration: underline;
        }
        
        .admin-info {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid #ffeaa7;
        }
        
        .admin-info i {
            margin-right: 8px;
            color: #f39c12;
        }
    </style>
</head>
<body>
            <a href="pages/home.html" class="back-home">Back to Home</a>
    <div class="container">
        <div class="logo">
            <svg viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="40" fill="#fffbe0" stroke="#bb64b4" stroke-width="5"/>
                <path d="M50 20a30 30 0 1 1 0 60 30 30 0 0 1 0-60z" fill="none" stroke="#bb64b4" stroke-width="5"/>
                <circle cx="50" cy="50" r="15" fill="#bb64b4"/>
                <path d="M50 35l-10 10 20 0 -10 10" stroke="#fffbe0" stroke-width="5" stroke-linecap="round"/>
            </svg>
        </div>
        
        <h1>Welcome Back</h1>
        <p class="subtitle">Sign in to access your account</p>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Sign In</button>
        </form>
        
        <div class="register-links">
            <p>Don't have an account?</p>
            <p>
                <a href="register.php">Register Here</a>
            </p>
        </div>
    </div>
</body>
</html>
