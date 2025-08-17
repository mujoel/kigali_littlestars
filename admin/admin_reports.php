<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Get statistics for reports
try {
    // User statistics
    $stmt = $pdo->query("SELECT role, COUNT(*) as count FROM users WHERE role != 'admin' GROUP BY role");
    $user_stats = $stmt->fetchAll();
    
    // Approval status statistics
    $stmt = $pdo->query("SELECT approval_status, COUNT(*) as count FROM users WHERE role != 'admin' GROUP BY approval_status");
    $approval_stats = $stmt->fetchAll();
    
    // Recent registrations
    $stmt = $pdo->query("SELECT * FROM users WHERE role != 'admin' ORDER BY created_at DESC LIMIT 10");
    $recent_users = $stmt->fetchAll();
    
    // Student statistics
    $stmt = $pdo->query("SELECT COUNT(*) as total_students FROM students");
    $total_students = $stmt->fetch()['total_students'];
    
    // Staff statistics
    $stmt = $pdo->query("SELECT COUNT(*) as total_staff FROM users WHERE role = 'staff' AND approval_status = 'approved'");
    $total_staff = $stmt->fetch()['total_staff'];
    
    // Parent statistics
    $stmt = $pdo->query("SELECT COUNT(*) as total_parents FROM users WHERE role = 'parent' AND approval_status = 'approved'");
    $total_parents = $stmt->fetch()['total_parents'];
    
} catch (PDOException $e) {
    $error_message = "Error fetching reports: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        .chart-container {
            position: relative;
            height: 300px;
            margin: 1rem 0;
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
                        <i class="fas fa-chart-bar"></i> Reports & Analytics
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
        <!-- Key Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-users stats-icon"></i>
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
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-user-friends stats-icon"></i>
                    <div class="stats-number"><?php echo $total_parents ?? 0; ?></div>
                    <p class="text-muted">Registered Parents</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-clock stats-icon"></i>
                    <div class="stats-number"><?php echo count($recent_users ?? []); ?></div>
                    <p class="text-muted">Recent Registrations</p>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row">
            <div class="col-md-6">
                <div class="content-card">
                    <h3><i class="fas fa-pie-chart"></i> User Role Distribution</h3>
                    <div class="chart-container">
                        <canvas id="roleChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="content-card">
                    <h3><i class="fas fa-bar-chart"></i> Approval Status</h3>
                    <div class="chart-container">
                        <canvas id="approvalChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Registrations -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="content-card">
                    <h3><i class="fas fa-history"></i> Recent Registrations</h3>
                    
                    <?php if (empty($recent_users)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No recent registrations found.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Registered</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_users as $user): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $user['role'] === 'staff' ? 'primary' : 'success'; ?>">
                                                    <?php echo ucfirst($user['role']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $user['approval_status'] === 'approved' ? 'success' : 
                                                        ($user['approval_status'] === 'pending' ? 'warning' : 'danger'); 
                                                ?>">
                                                    <?php echo ucfirst($user['approval_status'] ?? 'pending'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Role Distribution Chart
        const roleCtx = document.getElementById('roleChart').getContext('2d');
        new Chart(roleCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_column($user_stats, 'role')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($user_stats, 'count')); ?>,
                    backgroundColor: ['#bb64b4', '#bd629f', '#ff6b9d'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Approval Status Chart
        const approvalCtx = document.getElementById('approvalChart').getContext('2d');
        new Chart(approvalCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($approval_stats, 'approval_status')); ?>,
                datasets: [{
                    label: 'Users',
                    data: <?php echo json_encode(array_column($approval_stats, 'count')); ?>,
                    backgroundColor: ['#ffc107', '#28a745', '#dc3545'],
                    borderWidth: 1,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
</body>
</html> 