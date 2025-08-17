<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is staff
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'staff') {
    header('Location: login.php');
    exit();
}

// Initialize variables
$students = [];
$error = null;
$success = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate required fields
        $required = ['full_name', 'date_of_birth', 'class_id', 'parent_id'];
        $missing = [];
        $data = [];
        
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $missing[] = $field;
            } else {
                $data[$field] = trim($_POST[$field]);
            }
        }
        
        // If no validation errors, proceed with database insertion
        if (empty($missing) && !$error) {
            // Prepare student data
            $studentData = [
                'full_name' => $data['full_name'],
                'date_of_birth' => $data['date_of_birth'],
                'class_id' => $data['class_id'],
                'parent_id' => $data['parent_id']
            ];
            
            // Insert student
            $sql = "INSERT INTO students (full_name, date_of_birth, class_id, parent_id) 
                    VALUES (:full_name, :date_of_birth, :class_id, :parent_id)";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute($studentData);
            
            if ($result) {
                $success = 'Student added successfully!';
                // Clear the form after successful submission
                $_POST = [];
            } else {
                $error = 'Failed to add student. Please try again.';
            }
        } elseif (!empty($missing)) {
            $error = 'Please fill in all required fields: ' . implode(', ', $missing);
        }
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

// Fetch students with class and parent information
try {
    $sql = "SELECT 
                s.*, 
                c.name as class_name, 
                u.full_name as parent_name,
                u.email as parent_email,
                u.phone as parent_phone
            FROM students s 
            LEFT JOIN classes c ON s.class_id = c.id 
            LEFT JOIN users u ON s.parent_id = u.id 
            ORDER BY s.full_name";
    $stmt = $pdo->query($sql);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Error loading students: ' . $e->getMessage();
}

// Fetch classes for dropdown
try {
    $classes = $pdo->query("SELECT id, name FROM classes ORDER BY name")->fetchAll();
} catch (PDOException $e) {
    $error = 'Error loading classes: ' . $e->getMessage();
}

// Fetch parents for dropdown
try {
    $parents = $pdo->query("SELECT id, full_name FROM users WHERE role = 'parent' ORDER BY full_name")->fetchAll();
} catch (PDOException $e) {
    $error = 'Error loading parents: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Kigali Little Stars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

        .main-content {
            margin-top: 100px;
            padding: 20px;
        }

        .page-title {
            color: var(--primary-color);
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 600;
            color: var(--primary-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .table th {
            border-top: none;
            color: var(--text-light);
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .table td {
            vertical-align: middle;
        }

        .action-btns .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #f0e6ef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <a href="staff_dashboard.php" class="text-white me-3">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h2 class="mb-0">Student Management</h2>
                </div>
                <a href="staff_dashboard.php" class="btn btn-outline-light">
                    <i class="fas fa-tachometer-alt me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="page-title mb-0">Student Records</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="fas fa-plus me-1"></i> Add New Student
            </button>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 60px;"></th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Parent</th>
                                <th>Contact</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($students)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">No students found.</div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                                    <?php 
                                                    $initials = '';
                                                    $name_parts = explode(' ', $student['full_name']);
                                                    $initials .= !empty($name_parts[0]) ? strtoupper(substr($name_parts[0], 0, 1)) : '';
                                                    $initials .= !empty($name_parts[1]) ? strtoupper(substr($name_parts[1], 0, 1)) : '';
                                                    echo $initials ?: '?';
                                                    ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($student['full_name']); ?></div>
                                                    <small class="text-muted">ID: <?php echo htmlspecialchars($student['id']); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($student['class_name'] ?? 'N/A'); ?></td>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($student['parent_name'] ?? 'N/A'); ?></div>
                                            <?php if (!empty($student['parent_phone'])): ?>
                                                <small class="text-muted"><?php echo htmlspecialchars($student['parent_phone']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($student['parent_email'])): ?>
                                                <a href="mailto:<?php echo htmlspecialchars($student['parent_email']); ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-envelope me-1"></i> Email
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">No email</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (($student['status'] ?? '') === 'Active'): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="action-btns">
                                                <button class="btn btn-sm btn-outline-primary me-1" title="View Details">
                                                    <i class="far fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-secondary me-1" title="Edit">
                                                    <i class="far fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Student Modal -->
    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addStudentForm" method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" required 
                                   value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" name="date_of_birth" class="form-control" required
                                           value="<?php echo htmlspecialchars($_POST['date_of_birth'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Class <span class="text-danger">*</span></label>
                                    <select name="class_id" class="form-select" required>
                                        <option value="">Select Class</option>
                                        <?php foreach ($classes ?? [] as $class): ?>
                                            <option value="<?php echo $class['id']; ?>"
                                                <?php echo (($_POST['class_id'] ?? '') == $class['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($class['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Parent/Guardian <span class="text-danger">*</span></label>
                            <select name="parent_id" class="form-select" required>
                                <option value="">Select Parent/Guardian</option>
                                <?php foreach ($parents ?? [] as $parent): ?>
                                    <option value="<?php echo $parent['id']; ?>"
                                        <?php echo (($_POST['parent_id'] ?? '') == $parent['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($parent['full_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="addStudentForm" class="btn btn-primary">Add Student</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show success/error messages
            <?php if ($success): ?>
                showAlert('success', '<?php echo addslashes($success); ?>');
            <?php endif; ?>
            
            <?php if ($error): ?>
                showAlert('danger', '<?php echo addslashes($error); ?>');
            <?php endif; ?>
            
            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });
            
            // Reset form on modal close
            const addStudentModal = document.getElementById('addStudentModal');
            if (addStudentModal) {
                addStudentModal.addEventListener('hidden.bs.modal', function () {
                    document.getElementById('addStudentForm')?.reset();
                });
            }
        });
        
        function showAlert(type, message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
            alertDiv.role = 'alert';
            alertDiv.style.zIndex = '1100';
            alertDiv.style.transition = 'opacity 0.3s';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            document.body.appendChild(alertDiv);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                alertDiv.style.opacity = '0';
                setTimeout(() => alertDiv.remove(), 300);
            }, 5000);
        }
    </script>
</body>
</html>
