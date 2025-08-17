<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is a parent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header('Location: login.php');
    exit();
}

// Initialize variables
$user = null;
$error = null;
$success_message = null;

try {
    // Get user's profile information
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $errors = [];
        
        // Validate inputs
        if (!empty($_POST['full_name'])) {
            $full_name = trim($_POST['full_name']);
            if (strlen($full_name) < 2) {
                $errors[] = 'Full name must be at least 2 characters.';
            }
        }
        
        if (!empty($_POST['phone'])) {
            $phone = trim($_POST['phone']);
            if (!preg_match('/^[+]?[0-9]{10,15}$/', $phone)) {
                $errors[] = 'Please enter a valid phone number.';
            }
        }
        
        if (!empty($_POST['address'])) {
            $address = trim($_POST['address']);
            if (strlen($address) < 5) {
                $errors[] = 'Address must be at least 5 characters.';
            }
        }
        
        if (empty($errors)) {
            // Update user information (only update fields that exist in the database)
            $stmt = $pdo->prepare("UPDATE users SET 
                full_name = ?,
                phone = ?
                WHERE id = ?");
            $stmt->execute([$full_name, $phone, $_SESSION['user_id']]);
            
            $_SESSION['full_name'] = $full_name;
            $success_message = 'Profile updated successfully!';
            $user = null; // Force reload of user data
        } else {
            $error = implode('<br>', $errors);
        }
    }
} catch (PDOException $e) {
    $error = "Error loading profile: " . $e->getMessage();
}

// If user data is null, fetch it again
if ($user === null && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - Kigali Little Stars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff0f5;
            min-height: 100vh;
        }
        .header {
            background: #bb64b4;
            color: white;
            padding: 20px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .header .logo svg {
            width: 40px;
            height: 40px;
        }
        .header .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .header .nav-links a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .header .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .logout-btn {
            background: #bb64b4;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            background: #bd629f;
            transform: translateY(-2px);
        }
        
        .profile-container {
            max-width: 1200px;
            margin: 120px auto 40px;
            padding: 0 20px;
        }
        
        .profile-header {
            background: #fffbe0;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .profile-header h1 {
            color: #bb64b4;
            margin: 0 0 10px;
        }
        
        .profile-header p {
            color: #666;
            margin: 0;
        }
        
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(187, 100, 180, 0.1);
            margin-bottom: 30px;
        }
        
        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: #fffbe0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4em;
            font-weight: bold;
            margin: 0 auto 30px;
        }
        
        .profile-info {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .profile-form {
            display: grid;
            gap: 20px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .form-group label {
            font-weight: bold;
            color: #555;
        }
        
        .form-group input,
        .form-group textarea {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #bb64b4;
            box-shadow: 0 0 0 3px rgba(187, 100, 180, 0.2);
            outline: none;
        }
        
        .profile-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: center;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
        }
        
        .btn-primary {
            background: #bb64b4;
            color: white;
        }
        
        .btn-primary:hover {
            background: #a54c9e;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #555;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="header">
        <nav>
            <div class="logo">
                <svg width="40" height="40" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="45" fill="#fff" />
                    <path d="M50 15c-19.3 0-35 15.7-35 35s15.7 35 35 35 35-15.7 35-35-15.7-35-35-35zm0 65c-16.6 0-30-13.4-30-30s13.4-30 30-30 30 13.4 30 30-13.4 30-30 30z" fill="#bb64b4" />
                    <path d="M50 25c-13.8 0-25 11.2-25 25s11.2 25 25 25 25-11.2 25-25-11.2-25-25-25zm0 45c-11 0-20-9-20-20s9-20 20-20 20 9 20 20-9 20-20 20z" fill="#bb64b4" />
                    <circle cx="35" cy="50" r="5" fill="#bb64b4" />
                    <circle cx="50" cy="50" r="5" fill="#bb64b4" />
                    <circle cx="65" cy="50" r="5" fill="#bb64b4" />
                </svg>
            </div>
            <div class="nav-links">
                <a href="home.html">Home</a>
                <a href="about.html">About</a>
                <a href="gallery.html">Gallery</a>
                <a href="contact.html">Contact</a>
                <form action="../logout.php" method="post">
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </nav>
    </div>

    <div class="profile-container">
        <div class="profile-header">
            <h1>My Profile</h1>
            <p>Update your personal information</p>
        </div>
        
        <div class="profile-card">
            <div class="profile-photo">
                <?php echo strtoupper(substr($user['full_name'] ?? 'U', 0, 1)); ?>
            </div>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="profile-info">
                <form method="POST" class="profile-form">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" required
                               value="<?php echo isset($user['full_name']) ? htmlspecialchars($user['full_name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" readonly
                               value="<?php echo htmlspecialchars($user['email']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                               value="<?php echo isset($user['phone']) ? htmlspecialchars($user['phone']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="3"><?php 
                            echo isset($user['address']) ? htmlspecialchars($user['address']) : ''; 
                        ?></textarea>
                    </div>

                    <div class="profile-actions">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<head>
    <meta charset="UTF-8">
    <title>Profile - Kigali Little Stars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff0f5;
            min-height: 100vh;
        }
        .header {
            background: #bb64b4;
            color: white;
            padding: 20px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .header .logo svg {
            width: 40px;
            height: 40px;
        }
        .header .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .header .nav-links a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .header .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .logout-btn {
            background: #bb64b4;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            background: #bd629f;
            transform: translateY(-2px);
        }
        
        .profile-container {
            max-width: 1200px;
            margin: 120px auto 40px;
            padding: 0 20px;
        }
        
        .profile-header {
            background: #fffbe0;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .profile-header h1 {
            color: #bb64b4;
            margin: 0 0 10px;
        }
        
        .profile-header p {
            color: #666;
            margin: 0;
        }
        
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(187, 100, 180, 0.1);
            margin-bottom: 30px;
        }
        
        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: #fffbe0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4em;
            font-weight: bold;
            margin: 0 auto 30px;
        }
        
        .profile-info {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .profile-form {
            display: grid;
            gap: 20px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .form-group label {
            color: #333;
            font-weight: 500;
        }
        
        .form-group input {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #bb64b4;
            box-shadow: 0 0 0 2px rgba(187, 100, 180, 0.2);
        }
        
        .profile-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #bb64b4;
            color: white;
        }
        
        .btn-primary:hover {
            background: #bd629f;
        }
        
        .btn-secondary {
            background: #fffbe0;
            color: #333;
            border: 1px solid #ddd;
        }
        
        .btn-secondary:hover {
            background: #fff;
            border-color: #bb64b4;
            color: #bb64b4;
        }
        
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success {
            background: #e8f5e9;
            color: #219653;
        }
        
        .error {
            background: #ffebee;
            color: #f44336;
        }
    </style>
</head>
<body>
    <div class="header">
        <nav>
            <div class="logo">
                <svg width="40" height="40" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40" fill="#fffbe0" stroke="#bb64b4" stroke-width="5"/>
                    <path d="M50 20a30 30 0 1 1 0 60 30 30 0 0 1 0-60z" fill="none" stroke="#bb64b4" stroke-width="5"/>
                    <circle cx="50" cy="50" r="15" fill="#bb64b4"/>
                    <path d="M50 35l-10 10 20 0 -10 10" stroke="#fffbe0" stroke-width="5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="nav-links">
                <a href="parent_dashboard.php">Dashboard</a>
                <a href="parent_profile.php">Profile</a>
                <button class="logout-btn" onclick="location.href='../logout.php'">Logout</button>
            </div>
        </nav>
    </div>

    <div class="profile-container">
        <?php if (isset($error)): ?>
            <div class="message error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($success_message)): ?>
            <div class="message success">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <div class="profile-header">
            <h1>My Profile</h1>
            <p>Manage your account information</p>
        </div>

        <div class="profile-card">
            <div class="profile-photo">
                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
            </div>

            <div class="profile-info">
                <form action="" method="POST" class="profile-form">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" 
                               value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone']); ?>">
                    </div>

                    <div class="profile-actions">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
