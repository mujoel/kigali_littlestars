<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is staff
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: login.php');
    exit();
}

// Get staff information
$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Get statistics
try {
    // Total students
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
    $totalStudents = $stmt->fetch()['total'];
    
    // Total parents
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'parent'");
    $totalParents = $stmt->fetch()['total'];
    
    // Total classes
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM classes");
    $totalClasses = $stmt->fetch()['total'];
    
    // Attendance statistics for current month
    $currentMonth = date('Y-m');
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_records,
            SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count,
            SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_count,
            SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_count
        FROM attendance 
        WHERE DATE_FORMAT(date, '%Y-%m') = ?
    ");
    $stmt->execute([$currentMonth]);
    $attendanceStats = $stmt->fetch();
    
    // Calculate attendance percentages
    $totalAttendance = $attendanceStats['total_records'];
    $presentPercentage = $totalAttendance > 0 ? round(($attendanceStats['present_count'] / $totalAttendance) * 100, 1) : 0;
    $absentPercentage = $totalAttendance > 0 ? round(($attendanceStats['absent_count'] / $totalAttendance) * 100, 1) : 0;
    $latePercentage = $totalAttendance > 0 ? round(($attendanceStats['late_count'] / $totalAttendance) * 100, 1) : 0;
    
    // Recent messages
    $stmt = $pdo->query("
        SELECT m.*, u.full_name as sender_name 
        FROM messages m 
        JOIN users u ON m.sender_id = u.id 
        WHERE m.receiver_id = $userId 
        ORDER BY m.created_at DESC 
        LIMIT 5
    ");
    $recentMessages = $stmt->fetchAll();
    
    // Class-wise student count
    $stmt = $pdo->query("
        SELECT c.name as class_name, COUNT(s.id) as student_count 
        FROM classes c 
        LEFT JOIN students s ON c.id = s.class_id 
        GROUP BY c.id, c.name
    ");
    $classStats = $stmt->fetchAll();
    
    // Recent activities
    $stmt = $pdo->query("
        SELECT * FROM activities 
        ORDER BY created_at DESC 
        LIMIT 10
    ");
    $recentActivities = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Error loading statistics: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports - Staff Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #bb64b4;
            --primary-hover: #a54c9e;
            --bg-color: #f8f9fa;
            --card-bg: #ffffff;
            --text-color: #333333;
            --text-light: #6c757d;
            --border-radius: 10px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .header {
            background: var(--primary-color);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo h1 {
            font-size: 1.5rem;
            margin: 0;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .main-content {
            margin-top: 80px;
            padding: 2rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            text-align: center;
        }

        .stat-card i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .charts-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .chart-card h3 {
            margin-bottom: 1rem;
            color: var(--primary-color);
        }

        .chart-card canvas {
            max-height: 300px !important;
            width: 100% !important;
        }

        .reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .report-card {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .report-card h3 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .report-list {
            list-style: none;
        }

        .report-list li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .report-list li:last-child {
            border-bottom: none;
        }

        .report-list a {
            color: var(--text-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .report-list a:hover {
            color: var(--primary-color);
        }

        .activity-list {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .activity-details h4 {
            margin-bottom: 0.25rem;
        }

        .activity-time {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .btn {
            background: var(--primary-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background: var(--primary-hover);
        }

        @media (max-width: 768px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav>
            <div class="logo">
                <h1>Staff Portal</h1>
            </div>
            <div class="nav-links">
                <a href="staff_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="staff_profile.php"><i class="fas fa-user"></i> My Profile</a>
                <a href="staff_calendar.php"><i class="fas fa-calendar-alt"></i> Calendar</a>
                <a href="staff_reports.php" class="active"><i class="fas fa-chart-line"></i> Reports</a>
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-chart-line"></i> Reports & Analytics</h1>
            <p>Comprehensive overview of school statistics and performance metrics</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-user-graduate"></i>
                <div class="stat-number"><?php echo $totalStudents; ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <div class="stat-number"><?php echo $totalParents; ?></div>
                <div class="stat-label">Total Parents</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-chalkboard-teacher"></i>
                <div class="stat-number"><?php echo $totalClasses; ?></div>
                <div class="stat-label">Total Classes</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-percentage"></i>
                <div class="stat-number"><?php echo $presentPercentage; ?>%</div>
                <div class="stat-label">Attendance Rate (This Month)</div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <div class="chart-card">
                <h3><i class="fas fa-chart-pie"></i> Attendance Overview</h3>
                <canvas id="attendanceChart" width="400" height="200"></canvas>
            </div>
            <div class="chart-card">
                <h3><i class="fas fa-chart-bar"></i> Class Distribution</h3>
                <canvas id="classChart" width="400" height="200"></canvas>
            </div>
        </div>

        <!-- Reports Grid -->
        <div class="reports-grid">
            <div class="report-card">
                <h3><i class="fas fa-file-alt"></i> Academic Reports</h3>
                <ul class="report-list">
                    <li><a href="#"><i class="fas fa-download"></i> Student Progress Reports</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Class Performance Summary</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Individual Student Reports</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Academic Year Summary</a></li>
                </ul>
            </div>

            <div class="report-card">
                <h3><i class="fas fa-clipboard-check"></i> Attendance Reports</h3>
                <ul class="report-list">
                    <li><a href="#"><i class="fas fa-download"></i> Daily Attendance Report</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Monthly Attendance Summary</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Class-wise Attendance</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Attendance Trends</a></li>
                </ul>
            </div>

            <div class="report-card">
                <h3><i class="fas fa-chart-area"></i> Analytics Reports</h3>
                <ul class="report-list">
                    <li><a href="#"><i class="fas fa-download"></i> Enrollment Statistics</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Staff Performance Metrics</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Parent Engagement Report</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> School Growth Analysis</a></li>
                </ul>
            </div>

            <div class="report-card">
                <h3><i class="fas fa-cog"></i> Administrative Reports</h3>
                <ul class="report-list">
                    <li><a href="#"><i class="fas fa-download"></i> Financial Summary</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Resource Utilization</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Event Attendance Reports</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Communication Logs</a></li>
                </ul>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="activity-list">
            <h3><i class="fas fa-history"></i> Recent Activity</h3>
            <?php if (!empty($recentActivities)): ?>
                <?php foreach ($recentActivities as $activity): ?>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-<?php echo $activity['activity_type'] === 'login' ? 'sign-in-alt' : 'edit'; ?>"></i>
                        </div>
                        <div class="activity-details">
                            <h4><?php echo htmlspecialchars($activity['description']); ?></h4>
                            <p class="activity-time"><?php echo date('M j, Y, g:i a', strtotime($activity['created_at'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No recent activities to display.</p>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Attendance Chart
        const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(attendanceCtx, {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent', 'Late'],
                datasets: [{
                    data: [<?php echo $attendanceStats['present_count']; ?>, <?php echo $attendanceStats['absent_count']; ?>, <?php echo $attendanceStats['late_count']; ?>],
                    backgroundColor: ['#28a745', '#dc3545', '#ffc107'],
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

        // Class Distribution Chart
        const classCtx = document.getElementById('classChart').getContext('2d');
        new Chart(classCtx, {
            type: 'bar',
            data: {
                labels: [<?php echo implode(',', array_map(function($class) { return "'" . addslashes($class['class_name']) . "'"; }, $classStats)); ?>],
                datasets: [{
                    label: 'Number of Students',
                    data: [<?php echo implode(',', array_map(function($class) { return $class['student_count']; }, $classStats)); ?>],
                    backgroundColor: '#bb64b4',
                    borderColor: '#a54c9e',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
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