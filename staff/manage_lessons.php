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
        $title = trim($_POST['title'] ?? '');
        $class_id = $_POST['class_id'] ?? null;
        $start_date = $_POST['start_date'] ?? '';
        
        if (empty($title) || empty($class_id) || empty($start_date)) {
            throw new Exception('Please fill in all required fields');
        }
        
        $data = [
            'title' => $title,
            'description' => trim($_POST['description'] ?? ''),
            'class_id' => $class_id,
            'subject' => trim($_POST['subject'] ?? ''),
            'start_date' => $start_date,
            'end_date' => !empty($_POST['end_date']) ? $_POST['end_date'] : $start_date,
            'objectives' => trim($_POST['objectives'] ?? ''),
            'materials' => trim($_POST['materials'] ?? ''),
            'activities' => trim($_POST['activities'] ?? ''),
            'assessment' => trim($_POST['assessment'] ?? ''),
            'status' => $_POST['status'] ?? 'draft',
            'created_by' => $_SESSION['user_id']
        ];
        
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO lesson_plans ($columns) VALUES ($placeholders)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute($data)) {
            $success = 'Lesson plan saved successfully!';
            // Clear the form on success
            if ($success) {
                unset($_POST);
            }
        } else {
            throw new Exception('Failed to save lesson plan');
        }
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Get classes for dropdown
try {
    $classes = $pdo->query("SELECT id, name FROM classes ORDER BY name")->fetchAll();
} catch (PDOException $e) {
    $error = 'Error loading classes: ' . $e->getMessage();
}

// Get lesson plans
$lessons = [];
$filter_class = $_GET['class_id'] ?? null;
$filter_status = $_GET['status'] ?? null;

try {
    $sql = "SELECT lp.*, c.name as class_name 
            FROM lesson_plans lp
            LEFT JOIN classes c ON lp.class_id = c.id
            WHERE 1=1";
    
    $params = [];
    
    if ($filter_class) {
        $sql .= " AND lp.class_id = ?";
        $params[] = $filter_class;
    }
    
    if ($filter_status && in_array($filter_status, ['draft', 'published', 'archived'])) {
        $sql .= " AND lp.status = ?";
        $params[] = $filter_status;
    }
    
    $sql .= " ORDER BY lp.start_date DESC, lp.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Error loading lesson plans: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Lesson Plans - Owen Bright School</title>
    <!-- Bootstrap 5.1.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #bb64b4;
            --primary-hover: #9e4a97;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .status-draft {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-published {
            background-color: #d4edda;
            color: #155724;
        }
        .status-archived {
            background-color: #f8d7da;
            color: #721c24;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 0.3rem;
        }
        .nav-pills .nav-link.active {
            background-color: var(--primary-color);
        }
        .nav-pills .nav-link {
            color: #333;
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
                    <h1 class="h2">Manage Lesson Plans</h1>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLessonModal">
                        <i class="fas fa-plus me-1"></i> New Lesson Plan
                    </button>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label for="class_id" class="form-label">Filter by Class</label>
                                <select class="form-select" id="class_id" name="class_id">
                                    <option value="">All Classes</option>
                                    <?php foreach ($classes as $class): ?>
                                        <option value="<?php echo $class['id']; ?>" <?php echo ($filter_class == $class['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($class['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="status" class="form-label">Filter by Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">All Statuses</option>
                                    <option value="draft" <?php echo ($filter_status === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo ($filter_status === 'published') ? 'selected' : ''; ?>>Published</option>
                                    <option value="archived" <?php echo ($filter_status === 'archived') ? 'selected' : ''; ?>>Archived</option>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-filter me-1"></i> Apply Filters
                                </button>
                                <?php if ($filter_class || $filter_status): ?>
                                    <a href="manage_lessons.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-1"></i> Clear
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Lesson Plans List -->
                <div class="row">
                    <?php if (empty($lessons)): ?>
                        <div class="col-12">
                            <div class="alert alert-info">
                                No lesson plans found. <a href="#" data-bs-toggle="modal" data-bs-target="#addLessonModal">Create a new lesson plan</a> to get started.
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($lessons as $lesson): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="status-badge status-<?php echo $lesson['status']; ?>">
                                                <?php echo ucfirst($lesson['status']); ?>
                                            </span>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-link text-muted" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-2"></i>Export PDF</a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash-alt me-2"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <h5 class="card-title"><?php echo htmlspecialchars($lesson['title']); ?></h5>
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-chalkboard-teacher me-1"></i> 
                                            <?php echo htmlspecialchars($lesson['subject']); ?>
                                        </p>
                                        <p class="text-muted small mb-3">
                                            <i class="fas fa-users me-1"></i> 
                                            <?php echo htmlspecialchars($lesson['class_name']); ?>
                                            <span class="mx-2">•</span>
                                            <i class="far fa-calendar-alt me-1"></i> 
                                            <?php echo date('M j, Y', strtotime($lesson['start_date'])); ?>
                                            <?php if (!empty($lesson['end_date']) && $lesson['end_date'] !== $lesson['start_date']): ?>
                                                - <?php echo date('M j, Y', strtotime($lesson['end_date'])); ?>
                                            <?php endif; ?>
                                        </p>
                                        <?php if (!empty($lesson['description'])): ?>
                                            <p class="card-text">
                                                <?php echo nl2br(htmlspecialchars(substr($lesson['description'], 0, 150) . (strlen($lesson['description']) > 150 ? '...' : ''))); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-footer bg-transparent border-top-0 pt-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="far fa-user me-1"></i> 
                                                <?php 
                                                // This would be replaced with actual creator name from users table
                                                echo 'You';
                                                ?>
                                            </small>
                                            <a href="#" class="btn btn-sm btn-outline-primary">
                                                View Details <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Lesson Plan Modal -->
    <div class="modal fade" id="addLessonModal" tabindex="-1" aria-labelledby="addLessonModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addLessonModalLabel">Create New Lesson Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <ul class="nav nav-pills mb-4" id="lessonTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="basic-tab" data-bs-toggle="pill" data-bs-target="#basic" type="button" role="tab" aria-controls="basic" aria-selected="true">
                                    <i class="fas fa-info-circle me-1"></i> Basic Info
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="details-tab" data-bs-toggle="pill" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="false">
                                    <i class="fas fa-list-ul me-1"></i> Lesson Details
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="lessonTabsContent">
                            <!-- Basic Info Tab -->
                            <div class="tab-pane fade show active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="title" class="form-label">Lesson Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="title" name="title" required 
                                               value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="subject" name="subject" required
                                               value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="class_id" class="form-label">Class <span class="text-danger">*</span></label>
                                        <select class="form-select" id="class_id" name="class_id" required>
                                            <option value="">Select Class</option>
                                            <?php foreach ($classes as $class): ?>
                                                <option value="<?php echo $class['id']; ?>"
                                                    <?php echo (($_POST['class_id'] ?? '') == $class['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($class['name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="draft" <?php echo (($_POST['status'] ?? 'draft') === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                            <option value="published" <?php echo (($_POST['status'] ?? '') === 'published') ? 'selected' : ''; ?>>Published</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="start_date" class="form-label">Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="start_date" name="start_date" required
                                               value="<?php echo htmlspecialchars($_POST['start_date'] ?? date('Y-m-d')); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="end_date" class="form-label">End Date (Optional)</label>
                                        <input type="date" class="form-control" id="end_date" name="end_date"
                                               value="<?php echo htmlspecialchars($_POST['end_date'] ?? ''); ?>">
                                    </div>
                                    <div class="col-12">
                                        <label for="description" class="form-label">Brief Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Lesson Details Tab -->
                            <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                                <div class="mb-3">
                                    <label for="objectives" class="form-label">Learning Objectives</label>
                                    <textarea class="form-control" id="objectives" name="objectives" rows="3" 
                                              placeholder="What will students learn?"><?php echo htmlspecialchars($_POST['objectives'] ?? ''); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="materials" class="form-label">Materials Needed</label>
                                    <textarea class="form-control" id="materials" name="materials" rows="2"
                                              placeholder="List all required materials"><?php echo htmlspecialchars($_POST['materials'] ?? ''); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="activities" class="form-label">Activities</label>
                                    <textarea class="form-control" id="activities" name="activities" rows="4"
                                              placeholder="Step-by-step activities"><?php echo htmlspecialchars($_POST['activities'] ?? ''); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="assessment" class="form-label">Assessment</label>
                                    <textarea class="form-control" id="assessment" name="assessment" rows="3"
                                              placeholder="How will you assess student learning?"><?php echo htmlspecialchars($_POST['assessment'] ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save Lesson Plan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enable tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Auto-format date inputs
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            
            if (startDateInput && !startDateInput.value) {
                startDateInput.valueAsDate = new Date();
            }
            
            // Set min date for end date to match start date
            startDateInput.addEventListener('change', function() {
                if (endDateInput && (!endDateInput.value || new Date(endDateInput.value) < new Date(this.value))) {
                    endDateInput.value = this.value;
                }
                endDateInput.min = this.value;
            });
        });
    </script>
</body>
</html>
