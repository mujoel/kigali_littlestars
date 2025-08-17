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

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && isset($_POST['user_id'])) {
        $user_id = $_POST['user_id'];
        $action = $_POST['action'];
        
        try {
            switch ($action) {
                case 'approve':
                    $stmt = $pdo->prepare("UPDATE users SET approval_status = 'approved', approved_at = NOW() WHERE id = ?");
                    $stmt->execute([$user_id]);
                    $success_message = "User approved successfully!";
                    break;
                    
                case 'reject':
                    $stmt = $pdo->prepare("UPDATE users SET approval_status = 'rejected' WHERE id = ?");
                    $stmt->execute([$user_id]);
                    $success_message = "User rejected successfully!";
                    break;
                    
                case 'delete':
                    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
                    $stmt->execute([$user_id]);
                    $success_message = "User deleted successfully!";
                    break;
                    
                case 'suspend':
                    $stmt = $pdo->prepare("UPDATE users SET approval_status = 'suspended' WHERE id = ?");
                    $stmt->execute([$user_id]);
                    $success_message = "User suspended successfully!";
                    break;
            }
        } catch (PDOException $e) {
            $error_message = "Error processing request: " . $e->getMessage();
        }
    }
}

// Get all users
try {
    $stmt = $pdo->prepare("
        SELECT * FROM users 
        WHERE role != 'admin' 
        ORDER BY created_at DESC
    ");
    $stmt->execute();
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Error fetching users: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Dashboard</title>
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
        
        .btn-approve { background: #28a745; color: white; border: none; }
        .btn-reject { background: #dc3545; color: white; border: none; }
        .btn-suspend { background: #ffc107; color: black; border: none; }
        .btn-delete { background: #6c757d; color: white; border: none; }
        
        .btn-approve, .btn-reject, .btn-suspend, .btn-delete {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }
        
        .btn-back {
            background: var(--primary-color);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }
        
        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        .status-suspended { background: #e2e3e5; color: #383d41; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="admin-title mb-0">
                        <i class="fas fa-users"></i> Manage Users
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

        <div class="content-card">
            <h3><i class="fas fa-user-cog"></i> User Management</h3>
            
            <?php if (empty($users)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No users found.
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
                                <th>Status</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $user['role'] === 'staff' ? 'primary' : 'success'; ?>">
                                            <?php echo ucfirst($user['role']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['phone']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $user['approval_status'] ?? 'pending'; ?>">
                                            <?php echo ucfirst($user['approval_status'] ?? 'pending'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            
                                            <?php if ($user['approval_status'] === 'pending'): ?>
                                                <button type="submit" name="action" value="approve" class="btn-approve">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                                <button type="submit" name="action" value="reject" class="btn-reject">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            <?php elseif ($user['approval_status'] === 'approved'): ?>
                                                <button type="submit" name="action" value="suspend" class="btn-suspend">
                                                    <i class="fas fa-pause"></i> Suspend
                                                </button>
                                            <?php elseif ($user['approval_status'] === 'suspended'): ?>
                                                <button type="submit" name="action" value="approve" class="btn-approve">
                                                    <i class="fas fa-play"></i> Activate
                                                </button>
                                            <?php endif; ?>
                                            
                                            <button type="submit" name="action" value="delete" class="btn-delete" 
                                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                                <i class="fas fa-trash"></i> Delete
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 