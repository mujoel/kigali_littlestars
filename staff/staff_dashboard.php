<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is staff
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: login.php');
    exit();
}

// Initialize variables
$user = null;
$error = null;

// Get staff information
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    $error = "Error loading profile: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Dashboard - Kigali Little Stars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        /* Header Styles */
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

        .logo-svg {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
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

        .nav-links a, .nav-links button {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }

        .nav-links a:hover, .nav-links button:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .btn {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid white;
        }

        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 6rem auto 2rem;
            padding: 0 2rem;
        }

        .welcome-section {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .welcome-text h2 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .welcome-text p {
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .profile-icon {
            width: 100px;
            height: 100px;
            background: #f0e6ef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--primary-color);
            font-weight: bold;
            flex-shrink: 0;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .dashboard-card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--box-shadow);
            transition: transform 0.3s ease;
            text-align: center;
            text-decoration: none;
            color: var(--text-color);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .dashboard-card i {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .card-desc {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        /* Recent Activity */
        .section-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: var(--primary-color);
        }

        .activity-list {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
        }

        .activity-item {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f0e6ef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            flex-shrink: 0;
        }

        .activity-details h4 {
            margin-bottom: 0.2rem;
            font-size: 1rem;
        }

        .activity-time {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .welcome-section {
                flex-direction: column;
                text-align: center;
            }

            .nav-links {
                display: none;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav>
            <div class="logo">
                <div class="logo-svg">
                    <svg width="40" height="40" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="40" fill="#fffbe0" stroke="#bb64b4" stroke-width="5"/>
                        <path d="M50 20a30 30 0 1 1 0 60 30 30 0 0 1 0-60z" fill="none" stroke="#bb64b4" stroke-width="5"/>
                        <circle cx="50" cy="50" r="15" fill="#bb64b4"/>
                        <path d="M50 35l-10 10 20 0 -10 10" stroke="#fffbe0" stroke-width="5" stroke-linecap="round"/>
                    </svg>
                </div>
                <h1>Staff Portal</h1>
            </div>
            <div class="nav-links">
                <a href="staff_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
                <a href="staff_calendar.php"><i class="fas fa-calendar-alt"></i> Calendar</a>
                <a href="staff_profile.php"><i class="fas fa-user"></i> My Profile</a>
                <a href="staff_reports.php"><i class="fas fa-chart-line"></i> Reports</a>
                <a href="../logout.php" class="btn btn-outline"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Welcome Section -->
        <section class="welcome-section">
            <div class="profile-icon">
                <?php echo strtoupper(substr($user['full_name'] ?? 'S', 0, 1)); ?>
            </div>
            <div class="welcome-text">
                <h2>Welcome back, <?php echo htmlspecialchars($user['full_name'] ?? 'Staff'); ?>!</h2>
                <p>Here's what's happening with your class today.</p>
                <a href="staff_profile.php" class="btn">View Profile</a>
            </div>
        </section>

        <!-- Quick Actions -->
        <h3 class="section-title">Quick Actions</h3>
        <div class="dashboard-grid">
            <a href="manage_students.php" class="dashboard-card">
                <i class="fas fa-user-graduate"></i>
                <h3 class="card-title">Students</h3>
                <p class="card-desc">Manage student records and information</p>
            </a>
            <a href="manage_attendance.php" class="dashboard-card">
                <i class="fas fa-clipboard-check"></i>
                <h3 class="card-title">Attendance</h3>
                <p class="card-desc">Mark and view attendance records</p>
            </a>
            <a href="manage_lessons.php" class="dashboard-card">
                <i class="fas fa-book"></i>
                <h3 class="card-title">Lesson Plans</h3>
                <p class="card-desc">Create and manage lesson plans</p>
            </a>
            <a href="staff_messages.php" class="dashboard-card">
                <i class="fas fa-comment-dots"></i>
                <h3 class="card-title">Messages</h3>
                <p class="card-desc">Communicate with parents and staff</p>
            </a>
        </div>

        <!-- Recent Activity -->
        <h3 class="section-title">Recent Activity</h3>
        <div class="activity-list">
            <div class="activity-item">
                <div class="activity-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="activity-details">
                    <h4>Attendance Marked</h4>
                    <p class="activity-time">Today, 9:30 AM</p>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="activity-details">
                    <h4>Lesson Plan Updated</h4>
                    <p class="activity-time">Yesterday, 3:15 PM</p>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon">
                    <i class="fas fa-comment"></i>
                </div>
                <div class="activity-details">
                    <h4>New Message from Parent</h4>
                    <p class="activity-time">Yesterday, 1:45 PM</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Add any JavaScript functionality here
        document.addEventListener('DOMContentLoaded', function() {
            // Example: Add active class to current nav item
            const currentPage = window.location.pathname.split('/').pop() || 'index.php';
            document.querySelectorAll('.nav-links a').forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
