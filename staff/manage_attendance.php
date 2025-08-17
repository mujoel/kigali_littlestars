<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is staff
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (empty($_POST['attendance_date'])) {
            throw new Exception('Please select a date');
        }
        
        $attendance_date = $_POST['attendance_date'];
        $class_id = $_POST['class_id'] ?? null;
        
        // Begin transaction
        $pdo->beginTransaction();
        
        // Delete existing attendance for this date and class
        $stmt = $pdo->prepare("DELETE FROM attendance WHERE date = ? AND student_id IN (SELECT id FROM students WHERE class_id = ?)");
        $stmt->execute([$attendance_date, $class_id]);
        
        // Insert new attendance records
        if (!empty($_POST['attendance'])) {
            $stmt = $pdo->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
            
            foreach ($_POST['attendance'] as $student_id => $status) {
                $stmt->execute([$student_id, $attendance_date, $status]);
            }
        }
        
        $pdo->commit();
        $success = 'Attendance saved successfully!';
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Error saving attendance: ' . $e->getMessage();
    }
}

// Get classes for dropdown
try {
    $classes = $pdo->query("SELECT id, name FROM classes ORDER BY name")->fetchAll();
} catch (PDOException $e) {
    $error = 'Error loading classes: ' . $e->getMessage();
}

// Get students for selected class and date
$students = [];
$selected_date = $_POST['attendance_date'] ?? date('Y-m-d');
$selected_class = $_POST['class_id'] ?? null;

if ($selected_class) {
    try {
        $sql = "SELECT s.id, s.full_name, 
                       COALESCE(a.status, 'absent') as status
                FROM students s
                LEFT JOIN attendance a ON s.id = a.student_id 
                    AND a.date = ?
                WHERE s.class_id = ?
                ORDER BY s.full_name";
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$selected_date, $selected_class]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = 'Error loading students: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Attendance - Owen Bright School</title>
    <!-- Bootstrap 5.1.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #bb64b4;
            --primary-hover: #9e4a97;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #f8f9fa;
            border-right: 1px solid #dee2e6;
        }
        .nav-link {
            color: #333;
            border-radius: 5px;
            margin: 5px 0;
        }
        .nav-link:hover, .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }
        .attendance-status {
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: 500;
        }
        .status-present {
            background-color: #d4edda;
            color: #155724;
        }
        .status-absent {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-late {
            background-color: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include '../includes/staff_sidebar.php'; ?>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage Attendance</h1>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <!-- Attendance Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Record Attendance</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="attendance_date" class="form-label">Date</label>
                                    <input type="date" class="form-control" id="attendance_date" name="attendance_date" 
                                           value="<?php echo htmlspecialchars($selected_date); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="class_id" class="form-label">Class</label>
                                    <select class="form-select" id="class_id" name="class_id" required>
                                        <option value="">Select Class</option>
                                        <?php foreach ($classes as $class): ?>
                                            <option value="<?php echo $class['id']; ?>"
                                                <?php echo ($selected_class == $class['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($class['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-1"></i> View/Update
                                    </button>
                                </div>
                            </div>

                            <?php if (!empty($students)): ?>
                                <div class="table-responsive mt-4">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Student Name</th>
                                                <th class="text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($students as $student): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                                    <td class="text-center">
                                                        <div class="btn-group" role="group">
                                                            <input type="radio" class="btn-check" 
                                                                   name="attendance[<?php echo $student['id']; ?>]" 
                                                                   id="present_<?php echo $student['id']; ?>" 
                                                                   value="present"
                                                                   autocomplete="off"
                                                                   <?php echo ($student['status'] === 'present') ? 'checked' : ''; ?>>
                                                            <label class="btn btn-outline-success" for="present_<?php echo $student['id']; ?>">
                                                                <i class="fas fa-check"></i> Present
                                                            </label>

                                                            <input type="radio" class="btn-check" 
                                                                   name="attendance[<?php echo $student['id']; ?>]" 
                                                                   id="absent_<?php echo $student['id']; ?>" 
                                                                   value="absent"
                                                                   autocomplete="off"
                                                                   <?php echo ($student['status'] === 'absent' || $student['status'] === '') ? 'checked' : ''; ?>>
                                                            <label class="btn btn-outline-danger" for="absent_<?php echo $student['id']; ?>">
                                                                <i class="fas fa-times"></i> Absent
                                                            </label>

                                                            <input type="radio" class="btn-check" 
                                                                   name="attendance[<?php echo $student['id']; ?>]" 
                                                                   id="late_<?php echo $student['id']; ?>" 
                                                                   value="late"
                                                                   autocomplete="off"
                                                                   <?php echo ($student['status'] === 'late') ? 'checked' : ''; ?>>
                                                            <label class="btn btn-outline-warning" for="late_<?php echo $student['id']; ?>">
                                                                <i class="fas fa-clock"></i> Late
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Save Attendance
                                    </button>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
                
                <!-- Attendance Summary -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Attendance Summary</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Select a date and class to view attendance summary.</p>
                        <!-- Summary content will be loaded here via AJAX -->
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-submit form when date or class changes
        document.getElementById('attendance_date').addEventListener('change', function() {
            if (document.getElementById('class_id').value) {
                this.form.submit();
            }
        });
        
        document.getElementById('class_id').addEventListener('change', function() {
            if (this.value && document.getElementById('attendance_date').value) {
                this.form.submit();
            }
        });
    </script>
</body>
</html>
