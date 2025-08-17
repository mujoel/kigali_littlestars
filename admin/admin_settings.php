<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$success_message = '';
$error_message = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Update school information
        if (isset($_POST['school_name'])) {
            $stmt = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'school_name'");
            $stmt->execute([$_POST['school_name']]);
        }
        
        if (isset($_POST['school_email'])) {
            $stmt = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'school_email'");
            $stmt->execute([$_POST['school_email']]);
        }
        
        if (isset($_POST['school_phone'])) {
            $stmt = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'school_phone'");
            $stmt->execute([$_POST['school_phone']]);
        }
        
        if (isset($_POST['school_address'])) {
            $stmt = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'school_address'");
            $stmt->execute([$_POST['school_address']]);
        }
        
        // Update system settings
        if (isset($_POST['registration_enabled'])) {
            $stmt = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'registration_enabled'");
            $stmt->execute([$_POST['registration_enabled']]);
        }
        
        if (isset($_POST['staff_approval_required'])) {
            $stmt = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'staff_approval_required'");
            $stmt->execute([$_POST['staff_approval_required']]);
        }
        
        if (isset($_POST['session_timeout_minutes'])) {
            $stmt = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'session_timeout_minutes'");
            $stmt->execute([$_POST['session_timeout_minutes']]);
        }
        
        $success_message = "Settings updated successfully!";
        
    } catch (PDOException $e) {
        $error_message = "Error updating settings: " . $e->getMessage();
    }
}

// Get current settings
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM system_settings");
    $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    $error_message = "Error fetching settings: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #bb64b4;
            --secondary-color: #bd629f;
        }
        
        body {
            background: #fff0f5;
            min-height: 100vh;
        }
        
        .admin-header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .admin-title {
            color: var(--primary-color);
            font-weight: bold;
        }
        
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .btn-back {
            background: var(--primary-color);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }
        
        .btn-save {
            background: var(--primary-color);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 5px;
            font-weight: bold;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(187, 100, 180, 0.25);
        }
        
        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="admin-title mb-0">
                        <i class="fas fa-cog"></i> System Settings
                    </h1>
                </div>
                <div class="col-md-6 text-end">
                    <a href="admin_dashboard.php" class="btn btn-back me-2">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                    <a href="../logout.php" class="btn btn-back">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <!-- School Information -->
            <div class="content-card">
                <h3><i class="fas fa-school"></i> School Information</h3>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="school_name" class="form-label">School Name</label>
                            <input type="text" class="form-control" id="school_name" name="school_name" 
                                   value="<?php echo htmlspecialchars($settings['school_name'] ?? 'Kigali Little Stars'); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="school_email" class="form-label">School Email</label>
                            <input type="email" class="form-control" id="school_email" name="school_email" 
                                   value="<?php echo htmlspecialchars($settings['school_email'] ?? 'info@kigalilittlestars.com'); ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="school_phone" class="form-label">School Phone</label>
                            <input type="tel" class="form-control" id="school_phone" name="school_phone" 
                                   value="<?php echo htmlspecialchars($settings['school_phone'] ?? '+250788000000'); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="school_address" class="form-label">School Address</label>
                            <input type="text" class="form-control" id="school_address" name="school_address" 
                                   value="<?php echo htmlspecialchars($settings['school_address'] ?? 'Kigali, Rwanda'); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Settings -->
            <div class="content-card">
                <h3><i class="fas fa-cogs"></i> System Configuration</h3>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="registration_enabled" name="registration_enabled" value="true"
                                       <?php echo ($settings['registration_enabled'] ?? 'true') === 'true' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="registration_enabled">
                                    Enable User Registration
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="staff_approval_required" name="staff_approval_required" value="true"
                                       <?php echo ($settings['staff_approval_required'] ?? 'true') === 'true' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="staff_approval_required">
                                    Require Staff Approval
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="session_timeout_minutes" class="form-label">Session Timeout (minutes)</label>
                            <input type="number" class="form-control" id="session_timeout_minutes" name="session_timeout_minutes" 
                                   value="<?php echo htmlspecialchars($settings['session_timeout_minutes'] ?? '30'); ?>" min="5" max="480">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="content-card">
                <h3><i class="fas fa-shield-alt"></i> Security Settings</h3>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="max_login_attempts" class="form-label">Maximum Login Attempts</label>
                            <input type="number" class="form-control" id="max_login_attempts" name="max_login_attempts" 
                                   value="<?php echo htmlspecialchars($settings['max_login_attempts'] ?? '5'); ?>" min="3" max="10">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" value="true"
                                       <?php echo ($settings['maintenance_mode'] ?? 'false') === 'true' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="maintenance_mode">
                                    Maintenance Mode
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-save">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 