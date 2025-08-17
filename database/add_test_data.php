<?php
require_once '../config/db_config.php';

try {
    echo "<h2>Adding Test Data for Parent Progress</h2>";
    
    // Check if we have any existing data
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM students");
    $studentCount = $stmt->fetch()['count'];
    
    if ($studentCount == 0) {
        echo "<p>No students found. Adding sample data...</p>";
        
        // Add a sample parent
        $stmt = $pdo->prepare("INSERT INTO users (email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?)");
        $hashedPassword = password_hash('password123', PASSWORD_DEFAULT);
        $stmt->execute(['testparent@school.com', $hashedPassword, 'Test Parent', '+250788123456', 'parent']);
        $parentId = $pdo->lastInsertId();
        echo "✓ Added test parent (ID: $parentId)<br>";
        
        // Add a sample teacher
        $stmt = $pdo->prepare("INSERT INTO users (email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['testteacher@school.com', $hashedPassword, 'Test Teacher', '+250788123457', 'staff']);
        $teacherId = $pdo->lastInsertId();
        echo "✓ Added test teacher (ID: $teacherId)<br>";
        
        // Add a sample class
        $stmt = $pdo->prepare("INSERT INTO classes (name, teacher_id) VALUES (?, ?)");
        $stmt->execute(['Test Class (3-4 years)', $teacherId]);
        $classId = $pdo->lastInsertId();
        echo "✓ Added test class (ID: $classId)<br>";
        
        // Add a sample student
        $stmt = $pdo->prepare("INSERT INTO students (full_name, date_of_birth, parent_id, class_id) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Test Student', '2020-06-15', $parentId, $classId]);
        $studentId = $pdo->lastInsertId();
        echo "✓ Added test student (ID: $studentId)<br>";
        
        // Add sample attendance records for the last 30 days
        echo "<p>Adding attendance records...</p>";
        for ($i = 0; $i < 30; $i++) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $status = rand(1, 100) <= 85 ? 'present' : (rand(1, 100) <= 80 ? 'absent' : 'late');
            
            $stmt = $pdo->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
            $stmt->execute([$studentId, $date, $status]);
        }
        echo "✓ Added 30 days of attendance records<br>";
        
        // Add sample progress reports
        echo "<p>Adding progress reports...</p>";
        $progressReports = [
            [
                'date' => date('Y-m-d', strtotime('-7 days')),
                'academic_performance' => 'Student is making excellent progress in reading and writing. Shows great enthusiasm for learning.',
                'behavior' => 'Very well-behaved and respectful. Gets along well with peers.',
                'teacher_comments' => 'Continue reading practice at home. Great improvement in social skills.'
            ],
            [
                'date' => date('Y-m-d', strtotime('-14 days')),
                'academic_performance' => 'Good progress in mathematics. Can count to 20 and recognize basic shapes.',
                'behavior' => 'Generally well-behaved. Sometimes needs reminders to follow classroom rules.',
                'teacher_comments' => 'Practice counting at home. Working on following instructions.'
            ],
            [
                'date' => date('Y-m-d', strtotime('-21 days')),
                'academic_performance' => 'Showing improvement in all areas. Enjoys art and music activities.',
                'behavior' => 'Well-behaved during group activities. Good sharing skills.',
                'teacher_comments' => 'Encourage creative activities at home. Great progress in social development.'
            ]
        ];
        
        foreach ($progressReports as $report) {
            $stmt = $pdo->prepare("INSERT INTO progress_reports (student_id, date, academic_performance, behavior, teacher_comments) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$studentId, $report['date'], $report['academic_performance'], $report['behavior'], $report['teacher_comments']]);
        }
        echo "✓ Added 3 progress reports<br>";
        
        echo "<h3>Test Data Added Successfully!</h3>";
        echo "<p><strong>Login Credentials:</strong></p>";
        echo "<p><strong>Parent Email:</strong> testparent@school.com</p>";
        echo "<p><strong>Password:</strong> password123</p>";
        echo "<p><a href='../parent/parent_progress.php'>View Parent Progress</a></p>";
        
    } else {
        echo "<p>Students already exist in the database. No need to add test data.</p>";
        echo "<p>You can use any existing parent account to test the progress functionality.</p>";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?> 