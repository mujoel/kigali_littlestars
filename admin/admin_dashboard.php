<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Handle approval/rejection actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && isset($_POST['user_id'])) {
        $user_id = $_POST['user_id'];
        $action = $_POST['action'];
        
        try {
            if ($action === 'approve') {
                $stmt = $pdo->prepare("UPDATE users SET approval_status = 'approved', approved_at = NOW() WHERE id = ?");
                $stmt->execute([$user_id]);
                $success_message = "User approved successfully!";
            } elseif ($action === 'reject') {
                $stmt = $pdo->prepare("UPDATE users SET approval_status = 'rejected' WHERE id = ?");
                $stmt->execute([$user_id]);
                $success_message = "User rejected successfully!";
            }
        } catch (PDOException $e) {
            $error_message = "Error processing request: " . $e->getMessage();
        }
    }
}

// Get statistics
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users WHERE role != 'admin'");
    $total_users = $stmt->fetch()['total_users'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as pending_approvals FROM users WHERE approval_status = 'pending'");
    $pending_approvals = $stmt->fetch()['pending_approvals'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_students FROM students");
    $total_students = $stmt->fetch()['total_students'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_staff FROM users WHERE role = 'staff' AND approval_status = 'approved'");
    $total_staff = $stmt->fetch()['total_staff'];
    
} catch (PDOException $e) {
    $error_message = "Error fetching statistics: " . $e->getMessage();
}

// Get pending approvals
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE approval_status = 'pending' ORDER BY created_at DESC");
    $stmt->execute();
    $pending_users = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Error fetching pending approvals: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Kigali Little Stars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #bb64b4;
            --secondary-color: #bd629f;
            --accent-color: #f8f9fa;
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
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .approval-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .btn-approve {
            background: #28a745;
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            margin-right: 0.5rem;
        }
        
        .btn-reject {
            background: #dc3545;
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }
        
        .btn-logout {
            background: var(--primary-color);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }
        
        .alert {
            border-radius: 10px;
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
                        <i class="fas fa-user-shield"></i> Admin Dashboard
                    </h1>
                </div>
                <div class="col-md-6 text-end">
                    <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <a href="../logout.php" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-users stats-icon"></i>
                    <div class="stats-number"><?php echo $total_users ?? 0; ?></div>
                    <p class="text-muted">Total Users</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-clock stats-icon"></i>
                    <div class="stats-number"><?php echo $pending_approvals ?? 0; ?></div>
                    <p class="text-muted">Pending Approvals</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-graduation-cap stats-icon"></i>
                    <div class="stats-number"><?php echo $total_students ?? 0; ?></div>
                    <p class="text-muted">Total Students</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-chalkboard-teacher stats-icon"></i>
                    <div class="stats-number"><?php echo $total_staff ?? 0; ?></div>
                    <p class="text-muted">Approved Staff</p>
                </div>
            </div>
        </div>

        <!-- Pending Approvals -->
        <div class="row">
            <div class="col-12">
                <div class="approval-card">
                    <h3><i class="fas fa-user-clock"></i> Pending Registration Approvals</h3>
                    
                    <?php if (empty($pending_users)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No pending approvals at this time.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Phone</th>
                                        <th>Registered</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pending_users as $user): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $user['role'] === 'staff' ? 'primary' : 'success'; ?>">
                                                    <?php echo ucfirst($user['role']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                                            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                            <td>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" name="action" value="approve" class="btn-approve">
                                                        <i class="fas fa-check"></i> Approve
                                                    </button>
                                                    <button type="submit" name="action" value="reject" class="btn-reject">
                                                        <i class="fas fa-times"></i> Reject
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="approval-card">
                    <h3><i class="fas fa-cogs"></i> Quick Actions</h3>
                    <div class="row">
                        <div class="col-md-3">
                            <a href="admin_manage_users.php" class="btn btn-outline-primary w-100 mb-2">
                                <i class="fas fa-users"></i> Manage Users
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="admin_reports.php" class="btn btn-outline-success w-100 mb-2">
                                <i class="fas fa-chart-bar"></i> View Reports
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="admin_settings.php" class="btn btn-outline-info w-100 mb-2">
                                <i class="fas fa-cog"></i> System Settings
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-warning w-100 mb-2">
                                <i class="fas fa-database"></i> Backup System
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 