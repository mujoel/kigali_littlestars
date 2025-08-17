<?php
require_once '../config/db_config.php';

try {
    echo "<h2>Adding Sample Data to Nursery School System</h2>";
    
    // Sample parents data
    $parents = [
        ['email' => 'john.doe@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'John Doe', 'phone' => '+250788123456', 'role' => 'parent'],
        ['email' => 'jane.smith@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Jane Smith', 'phone' => '+250788123457', 'role' => 'parent'],
        ['email' => 'michael.brown@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Michael Brown', 'phone' => '+250788123458', 'role' => 'parent'],
        ['email' => 'sarah.wilson@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Sarah Wilson', 'phone' => '+250788123459', 'role' => 'parent'],
        ['email' => 'david.johnson@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'David Johnson', 'phone' => '+250788123460', 'role' => 'parent'],
        ['email' => 'emma.davis@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Emma Davis', 'phone' => '+250788123461', 'role' => 'parent'],
        ['email' => 'james.miller@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'James Miller', 'phone' => '+250788123462', 'role' => 'parent'],
        ['email' => 'lisa.garcia@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Lisa Garcia', 'phone' => '+250788123463', 'role' => 'parent'],
        ['email' => 'robert.rodriguez@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Robert Rodriguez', 'phone' => '+250788123464', 'role' => 'parent'],
        ['email' => 'maria.martinez@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Maria Martinez', 'phone' => '+250788123465', 'role' => 'parent'],
        ['email' => 'thomas.anderson@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Thomas Anderson', 'phone' => '+250788123466', 'role' => 'parent'],
        ['email' => 'jennifer.taylor@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Jennifer Taylor', 'phone' => '+250788123467', 'role' => 'parent'],
        ['email' => 'william.thomas@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'William Thomas', 'phone' => '+250788123468', 'role' => 'parent'],
        ['email' => 'elizabeth.jackson@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Elizabeth Jackson', 'phone' => '+250788123469', 'role' => 'parent'],
        ['email' => 'christopher.white@email.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'full_name' => 'Christopher White', 'phone' => '+250788123470', 'role' => 'parent']
    ];
    
    // Sample staff data
    $staff = [
        ['email' => 'teacher.mary@school.com', 'password' => password_hash('teacher123', PASSWORD_DEFAULT), 'full_name' => 'Mary Johnson', 'phone' => '+250788123471', 'role' => 'staff'],
        ['email' => 'teacher.peter@school.com', 'password' => password_hash('teacher123', PASSWORD_DEFAULT), 'full_name' => 'Peter Williams', 'phone' => '+250788123472', 'role' => 'staff'],
        ['email' => 'teacher.anna@school.com', 'password' => password_hash('teacher123', PASSWORD_DEFAULT), 'full_name' => 'Anna Brown', 'phone' => '+250788123473', 'role' => 'staff'],
        ['email' => 'teacher.mike@school.com', 'password' => password_hash('teacher123', PASSWORD_DEFAULT), 'full_name' => 'Mike Davis', 'phone' => '+250788123474', 'role' => 'staff'],
        ['email' => 'teacher.sarah@school.com', 'password' => password_hash('teacher123', PASSWORD_DEFAULT), 'full_name' => 'Sarah Wilson', 'phone' => '+250788123475', 'role' => 'staff']
    ];
    
    // Sample classes
    $classes = [
        ['name' => 'Toddler Class (2-3 years)', 'teacher_id' => 1],
        ['name' => 'Pre-K Class (3-4 years)', 'teacher_id' => 2],
        ['name' => 'Kindergarten A (4-5 years)', 'teacher_id' => 3],
        ['name' => 'Kindergarten B (5-6 years)', 'teacher_id' => 4],
        ['name' => 'Advanced Kindergarten (6-7 years)', 'teacher_id' => 5]
    ];
    
    // Sample students
    $students = [
        ['full_name' => 'Emma Doe', 'date_of_birth' => '2021-03-15', 'parent_id' => 1, 'class_id' => 1],
        ['full_name' => 'Lucas Smith', 'date_of_birth' => '2020-07-22', 'parent_id' => 2, 'class_id' => 2],
        ['full_name' => 'Sophia Brown', 'date_of_birth' => '2020-11-08', 'parent_id' => 3, 'class_id' => 2],
        ['full_name' => 'Oliver Wilson', 'date_of_birth' => '2019-05-12', 'parent_id' => 4, 'class_id' => 3],
        ['full_name' => 'Ava Johnson', 'date_of_birth' => '2019-09-30', 'parent_id' => 5, 'class_id' => 3],
        ['full_name' => 'Noah Davis', 'date_of_birth' => '2019-02-14', 'parent_id' => 6, 'class_id' => 4],
        ['full_name' => 'Isabella Miller', 'date_of_birth' => '2018-12-03', 'parent_id' => 7, 'class_id' => 4],
        ['full_name' => 'William Garcia', 'date_of_birth' => '2018-08-19', 'parent_id' => 8, 'class_id' => 5],
        ['full_name' => 'Mia Rodriguez', 'date_of_birth' => '2018-04-25', 'parent_id' => 9, 'class_id' => 5],
        ['full_name' => 'James Martinez', 'date_of_birth' => '2021-01-10', 'parent_id' => 10, 'class_id' => 1],
        ['full_name' => 'Charlotte Anderson', 'date_of_birth' => '2020-06-18', 'parent_id' => 11, 'class_id' => 2],
        ['full_name' => 'Benjamin Taylor', 'date_of_birth' => '2020-10-05', 'parent_id' => 12, 'class_id' => 3],
        ['full_name' => 'Amelia Thomas', 'date_of_birth' => '2019-03-28', 'parent_id' => 13, 'class_id' => 3],
        ['full_name' => 'Henry Jackson', 'date_of_birth' => '2019-07-14', 'parent_id' => 14, 'class_id' => 4],
        ['full_name' => 'Evelyn White', 'date_of_birth' => '2018-11-20', 'parent_id' => 15, 'class_id' => 5],
        ['full_name' => 'Alexander Doe', 'date_of_birth' => '2021-05-08', 'parent_id' => 1, 'class_id' => 1],
        ['full_name' => 'Sofia Smith', 'date_of_birth' => '2020-12-12', 'parent_id' => 2, 'class_id' => 2],
        ['full_name' => 'Daniel Brown', 'date_of_birth' => '2020-04-30', 'parent_id' => 3, 'class_id' => 2],
        ['full_name' => 'Victoria Wilson', 'date_of_birth' => '2019-01-15', 'parent_id' => 4, 'class_id' => 3],
        ['full_name' => 'Joseph Johnson', 'date_of_birth' => '2019-08-22', 'parent_id' => 5, 'class_id' => 3]
    ];
    
    // Insert parents
    echo "<h3>Adding Parents...</h3>";
    $parentIds = [];
    foreach ($parents as $parent) {
        $stmt = $pdo->prepare("INSERT INTO users (email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$parent['email'], $parent['password'], $parent['full_name'], $parent['phone'], $parent['role']])) {
            $parentIds[] = $pdo->lastInsertId();
            echo "✓ Added parent: {$parent['full_name']}<br>";
        } else {
            echo "✗ Failed to add parent: {$parent['full_name']}<br>";
        }
    }
    
    // Insert staff
    echo "<h3>Adding Staff...</h3>";
    $staffIds = [];
    foreach ($staff as $staffMember) {
        $stmt = $pdo->prepare("INSERT INTO users (email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$staffMember['email'], $staffMember['password'], $staffMember['full_name'], $staffMember['phone'], $staffMember['role']])) {
            $staffIds[] = $pdo->lastInsertId();
            echo "✓ Added staff: {$staffMember['full_name']}<br>";
        } else {
            echo "✗ Failed to add staff: {$staffMember['full_name']}<br>";
        }
    }
    
    // Insert classes
    echo "<h3>Adding Classes...</h3>";
    $classIds = [];
    foreach ($classes as $class) {
        $stmt = $pdo->prepare("INSERT INTO classes (name, teacher_id) VALUES (?, ?)");
        if ($stmt->execute([$class['name'], $class['teacher_id']])) {
            $classIds[] = $pdo->lastInsertId();
            echo "✓ Added class: {$class['name']}<br>";
        } else {
            echo "✗ Failed to add class: {$class['name']}<br>";
        }
    }
    
    // Insert students
    echo "<h3>Adding Students...</h3>";
    foreach ($students as $student) {
        $stmt = $pdo->prepare("INSERT INTO students (full_name, date_of_birth, parent_id, class_id) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$student['full_name'], $student['date_of_birth'], $student['parent_id'], $student['class_id']])) {
            echo "✓ Added student: {$student['full_name']}<br>";
        } else {
            echo "✗ Failed to add student: {$student['full_name']}<br>";
        }
    }
    
    // Add sample attendance records for the last 30 days
    echo "<h3>Adding Sample Attendance Records...</h3>";
    $studentIds = [];
    $stmt = $pdo->query("SELECT id FROM students");
    while ($row = $stmt->fetch()) {
        $studentIds[] = $row['id'];
    }
    
    $statuses = ['present', 'absent', 'late'];
    $weights = [80, 15, 5]; // 80% present, 15% absent, 5% late
    
    for ($i = 0; $i < 30; $i++) {
        $date = date('Y-m-d', strtotime("-$i days"));
        
        foreach ($studentIds as $studentId) {
            $status = $statuses[array_rand($statuses, 1)];
            $stmt = $pdo->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
            $stmt->execute([$studentId, $date, $status]);
        }
    }
    echo "✓ Added attendance records for the last 30 days<br>";
    
    // Add sample progress reports
    echo "<h3>Adding Sample Progress Reports...</h3>";
    foreach ($studentIds as $studentId) {
        $academicPerformance = "Student is making good progress in all areas. Shows enthusiasm for learning and participates actively in class activities.";
        $behavior = "Well-behaved and respectful. Gets along well with peers and follows classroom rules.";
        $teacherComments = "Continue to encourage reading at home. Great improvement in social skills.";
        
        $stmt = $pdo->prepare("INSERT INTO progress_reports (student_id, date, academic_performance, behavior, teacher_comments) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$studentId, date('Y-m-d'), $academicPerformance, $behavior, $teacherComments]);
    }
    echo "✓ Added progress reports for all students<br>";
    
    // Add sample lesson plans
    echo "<h3>Adding Sample Lesson Plans...</h3>";
    $lessonPlans = [
        ['title' => 'Introduction to Colors', 'description' => 'Teaching basic colors through fun activities and games', 'class_id' => 1, 'created_by' => 16],
        ['title' => 'Numbers 1-10', 'description' => 'Learning to count and recognize numbers 1 through 10', 'class_id' => 2, 'created_by' => 17],
        ['title' => 'Alphabet Recognition', 'description' => 'Introducing letters A-Z through songs and activities', 'class_id' => 3, 'created_by' => 18],
        ['title' => 'Basic Shapes', 'description' => 'Learning circle, square, triangle, and rectangle', 'class_id' => 1, 'created_by' => 16],
        ['title' => 'Animal Sounds', 'description' => 'Learning about different animals and their sounds', 'class_id' => 2, 'created_by' => 17],
        ['title' => 'Weather and Seasons', 'description' => 'Understanding different weather conditions and seasons', 'class_id' => 3, 'created_by' => 18],
        ['title' => 'Healthy Eating', 'description' => 'Learning about fruits, vegetables, and healthy food choices', 'class_id' => 4, 'created_by' => 19],
        ['title' => 'Community Helpers', 'description' => 'Learning about different jobs and community helpers', 'class_id' => 5, 'created_by' => 20]
    ];
    
    foreach ($lessonPlans as $plan) {
        $stmt = $pdo->prepare("INSERT INTO lesson_plans (title, description, class_id, created_by) VALUES (?, ?, ?, ?)");
        $stmt->execute([$plan['title'], $plan['description'], $plan['class_id'], $plan['created_by']]);
        echo "✓ Added lesson plan: {$plan['title']}<br>";
    }
    
    // Add sample events
    echo "<h3>Adding Sample Events...</h3>";
    $events = [
        ['title' => 'Parent-Teacher Conference', 'start_time' => '2024-12-15 14:00:00', 'end_time' => '2024-12-15 16:00:00', 'description' => 'Annual parent-teacher conference to discuss student progress', 'event_type' => 'meeting', 'created_by' => 1],
        ['title' => 'Christmas Party', 'start_time' => '2024-12-20 10:00:00', 'end_time' => '2024-12-20 12:00:00', 'description' => 'School Christmas celebration with activities and treats', 'event_type' => 'activity', 'created_by' => 2],
        ['title' => 'New Year Holiday', 'start_time' => '2024-12-31 00:00:00', 'end_time' => '2025-01-02 23:59:59', 'description' => 'School closed for New Year holiday', 'event_type' => 'holiday', 'created_by' => 1],
        ['title' => 'Art Exhibition', 'start_time' => '2025-01-15 15:00:00', 'end_time' => '2025-01-15 17:00:00', 'description' => 'Student art work exhibition for parents', 'event_type' => 'activity', 'created_by' => 3],
        ['title' => 'Sports Day', 'start_time' => '2025-01-25 09:00:00', 'end_time' => '2025-01-25 12:00:00', 'description' => 'Annual sports day with various activities', 'event_type' => 'activity', 'created_by' => 4]
    ];
    
    foreach ($events as $event) {
        $stmt = $pdo->prepare("INSERT INTO events (title, start_time, end_time, description, event_type, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$event['title'], $event['start_time'], $event['end_time'], $event['description'], $event['event_type'], $event['created_by']]);
        echo "✓ Added event: {$event['title']}<br>";
    }
    
    echo "<h3>Sample Data Added Successfully!</h3>";
    echo "<p><strong>Summary:</strong></p>";
    echo "<ul>";
    echo "<li>15 Parents added</li>";
    echo "<li>5 Staff members added</li>";
    echo "<li>5 Classes created</li>";
    echo "<li>20 Students enrolled</li>";
    echo "<li>30 days of attendance records</li>";
    echo "<li>Progress reports for all students</li>";
    echo "<li>8 Lesson plans created</li>";
    echo "<li>5 Events scheduled</li>";
    echo "</ul>";
    
    echo "<p><strong>Login Credentials:</strong></p>";
    echo "<p><strong>Parents:</strong> Use any parent email with password: password123</p>";
    echo "<p><strong>Staff:</strong> Use any staff email with password: teacher123</p>";
    
    echo "<p><a href='parent_dashboard.php'>Go to Parent Dashboard</a> | ";
    echo "<a href='staff_dashboard.php'>Go to Staff Dashboard</a></p>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?> 