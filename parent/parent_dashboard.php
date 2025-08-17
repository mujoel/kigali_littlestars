<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is a parent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header('Location: login.php');
    exit();
}

// Get student information for this parent
try {
    $stmt = $pdo->prepare("SELECT s.*, c.name as class_name 
                         FROM students s 
                         JOIN classes c ON s.class_id = c.id 
                         WHERE s.parent_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $students = $stmt->fetchAll();

    // Get recent attendance for each student
    $attendance = [];
    foreach ($students as $student) {
        $stmt = $pdo->prepare("SELECT * FROM attendance WHERE student_id = ? ORDER BY date DESC LIMIT 5");
        $stmt->execute([$student['id']]);
        $attendance[$student['id']] = $stmt->fetchAll();
    }

    // Get progress reports for each student
    $progress_reports = [];
    foreach ($students as $student) {
        $stmt = $pdo->prepare("SELECT * FROM progress_reports WHERE student_id = ? ORDER BY date DESC LIMIT 3");
        $stmt->execute([$student['id']]);
        $progress_reports[$student['id']] = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $error = "Error loading data: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parent Dashboard - Kigali Little Stars</title>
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
    
    .dashboard-container {
      max-width: 1200px;
      margin: 120px auto 40px;
      padding: 0 20px;
    }
    
    .welcome-section {
      background: #fffbe0;
      padding: 40px;
      border-radius: 20px;
      margin-bottom: 30px;
      text-align: center;
    }
    
    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-bottom: 40px;
    }
    
    .dashboard-card {
      background: white;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(187, 100, 180, 0.1);
      transition: transform 0.3s ease;
    }
    
    .dashboard-card:hover {
      transform: translateY(-5px);
    }
    
    .student-info {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 20px;
    }
    
    .student-photo {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: #fffbe0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2em;
      font-weight: bold;
    }
    
    .student-details {
      flex: 1;
    }
    
    .student-details h2 {
      color: #333;
      margin: 0;
    }
    
    .student-details p {
      color: #666;
      margin: 5px 0 0;
    }
    
    .attendance-section {
      margin-top: 30px;
    }
    
    .attendance-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    
    .attendance-item {
      background: #fffbe0;
      padding: 15px;
      border-radius: 15px;
      text-align: center;
      transition: all 0.3s ease;
    }
    
    .attendance-item:hover {
      transform: translateY(-2px);
    }
    
    .attendance-item.status-present {
      background: #e8f5e9;
      color: #219653;
    }
    
    .attendance-item.status-absent {
      background: #ffebee;
      color: #f44336;
    }
    
    .attendance-item.status-late {
      background: #fff3e0;
      color: #ff9800;
    }
    
    .progress-section {
      margin-top: 40px;
      padding: 30px;
      background: #fffbe0;
      border-radius: 20px;
    }
    
    .progress-section h2 {
      color: #bb64b4;
      margin-bottom: 20px;
      text-align: center;
    }
    
    .progress-reports {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    
    .progress-report {
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .progress-report h3 {
      color: #333;
      margin: 0 0 10px;
    }
    
    .progress-report p {
      color: #666;
      margin: 0;
    }
    
    .quick-links {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-top: 40px;
    }
    
    .quick-link-card {
      background: white;
      padding: 20px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transition: transform 0.3s ease;
    }
    
    .quick-link-card:hover {
      transform: translateY(-5px);
    }
    
    .quick-link-card i {
      font-size: 2em;
      color: #bb64b4;
      margin-bottom: 10px;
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
                <a href="parent_calendar.php">Calendar</a>
                <a href="parent_profile.php">Profile</a>
                <button class="logout-btn" onclick="location.href='../logout.php'">Logout</button>
            </div>
        </nav>
    </div>

    <div class="dashboard-container">
        <?php if (isset($error)): ?>
            <div class="error-message">
                <p><?php echo htmlspecialchars($error); ?></p>
            </div>
        <?php endif; ?>

        <?php if (empty($students)): ?>
            <div class="no-students">
                <h2>No Students Linked to Your Account</h2>
                <p>It looks like you haven't registered any students yet.</p>
                <p>To get started:</p>
                <ol>
                    <li>Contact the school administration to register your child.</li>
                    <li>Once registered, the school will link your child to your account.</li>
                </ol>
                <p>Need help? Contact us at:</p>
                <p>Email: info@kigalilittlestars.com</p>
                <p>Phone: +250 788 111 111</p>
            </div>
        <?php else: ?>
            <div class="welcome-section">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
                <p>Your children's progress is our priority. Stay connected with their education journey.</p>
            </div>

            <div class="dashboard-grid">
                <?php foreach ($students as $student): ?>
                    <div class="dashboard-card">
                        <div class="student-info">
                            <div class="student-photo">
                                <?php echo strtoupper(substr($student['full_name'], 0, 1)); ?>
                            </div>
                            <div class="student-details">
                                <h2><?php echo htmlspecialchars($student['full_name']); ?></h2>
                                <p>Class: <?php echo htmlspecialchars($student['class_name']); ?></p>
                            </div>
                        </div>

                        <div class="attendance-section">
                            <h3>Recent Attendance</h3>
                            <div class="attendance-grid">
                                <?php foreach ($attendance[$student['id']] as $attend): ?>
                                    <div class="attendance-item status-<?php echo htmlspecialchars($attend['status']); ?>">
                                        <p><?php echo date('M d', strtotime($attend['date'])); ?></p>
                                        <p><?php echo ucfirst($attend['status']); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="progress-section">
                            <h2>Recent Progress Reports</h2>
                            <div class="progress-reports">
                                <?php foreach ($progress_reports[$student['id']] as $report): ?>
                                    <div class="progress-report">
                                        <h3><?php echo date('M d, Y', strtotime($report['date'])); ?></h3>
                                        <p><strong>Academic Performance:</strong> <?php echo htmlspecialchars($report['academic_performance']); ?></p>
                                        <p><strong>Behavior:</strong> <?php echo htmlspecialchars($report['behavior']); ?></p>
                                        <p><strong>Teacher Comments:</strong> <?php echo htmlspecialchars($report['teacher_comments']); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="quick-links">
            <a href="parent_calendar.php" class="quick-link-card" style="text-decoration: none; color: inherit;">
                <i class="fas fa-calendar"></i>
                <h3>View Calendar</h3>
                <p>Check school events and holidays</p>
            </a>
            <a href="parent_messages.php" class="quick-link-card" style="text-decoration: none; color: inherit;">
                <i class="fas fa-envelope"></i>
                <h3>Send Message</h3>
                <p>Contact teachers and staff</p>
            </a>
            <a href="parent_documents.php" class="quick-link-card" style="text-decoration: none; color: inherit;">
                <i class="fas fa-file-alt"></i>
                <h3>View Documents</h3>
                <p>Access important documents</p>
            </a>
            <a href="parent_progress.php" class="quick-link-card" style="text-decoration: none; color: inherit;">
                <i class="fas fa-chart-line"></i>
                <h3>Student Progress</h3>
                <p>Track academic performance</p>
            </a>
        </div>
    </div>
</body>
</html>
        <div class="welcome-section">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
            <p>Your children's progress is our priority. Stay connected with their education journey.</p>
        </div>

        <div class="dashboard-grid">
            <?php foreach ($students as $student): ?>
                <div class="dashboard-card">
                    <div class="student-info">
                        <div class="student-photo">
                            <?php echo strtoupper(substr($student['full_name'], 0, 1)); ?>
                        </div>
                        <div class="student-details">
                            <h2><?php echo htmlspecialchars($student['full_name']); ?></h2>
                            <p>Class: <?php 
                                $stmt = $pdo->prepare("SELECT name FROM classes WHERE id = ?");
                                $stmt->execute([$student['class_id']]);
                                $class = $stmt->fetch();
                                echo htmlspecialchars($class['name']);
                            ?></p>
                        </div>
                    </div>

                    <div class="attendance-section">
                        <h3>Recent Attendance</h3>
                        <div class="attendance-grid">
                            <?php foreach ($attendance[$student['id']] as $attend): ?>
                        <div class="attendance-item status-<?php echo $attend['status']; ?>">
                            <p><?php echo date('M d', strtotime($attend['date'])); ?></p>
                            <p><?php echo ucfirst($attend['status']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="progress-section">
            <h2>Recent Progress Reports</h2>
            <div class="progress-reports">
                <?php foreach ($students as $student): ?>
                    <?php
                    $stmt = $pdo->prepare("SELECT * FROM progress_reports WHERE student_id = ? ORDER BY date DESC LIMIT 1");
                    $stmt->execute([$student['id']]);
                    $report = $stmt->fetch();
                    if ($report): ?>
                        <div class="progress-report">
                            <h3><?php echo htmlspecialchars($student['full_name']); ?></h3>
                            <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($report['date'])); ?></p>
                            <p><strong>Academic Performance:</strong> <?php echo htmlspecialchars($report['academic_performance']); ?></p>
                            <p><strong>Behavior:</strong> <?php echo htmlspecialchars($report['behavior']); ?></p>
                            <p><strong>Teacher's Comments:</strong> <?php echo htmlspecialchars($report['teacher_comments']); ?></p>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>
