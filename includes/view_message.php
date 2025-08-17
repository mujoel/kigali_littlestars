<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Include database connection and message functions
require_once 'includes/db_connection.php';
require_once 'includes/message_functions.php';

// Get message ID from URL
$messageId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Redirect if no valid message ID
if (!$messageId) {
    header('Location: ' . ($_SESSION['role'] === 'staff' ? 'staff_messages.php' : 'parent_dashboard.php'));
    exit();
}

// Get the message
$message = getMessage($messageId, $_SESSION['user_id']);

// Redirect if message not found or user not authorized
if (!$message) {
    $_SESSION['error_message'] = 'Message not found or you do not have permission to view it.';
    header('Location: ' . ($_SESSION['role'] === 'staff' ? 'staff_messages.php' : 'parent_dashboard.php'));
    exit();
}

// Mark message as read if the current user is the receiver
if ($message['receiver_id'] == $_SESSION['user_id'] && !$message['is_read']) {
    markAsRead($messageId);
    $message['is_read'] = 1;
    $message['read_at'] = date('Y-m-d H:i:s');
}

// Set page title
$pageTitle = 'View Message';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message - Kigali Little Stars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8f9fa;
        }
        .header {
            background: #bb64b4;
            color: white;
            padding: 15px 0;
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
        .logo svg {
            width: 50px;
            height: 50px;
        }
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-menu a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .user-menu a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .main-content {
            margin-top: 90px;
            padding: 20px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }
        .footer {
            background: #bb64b4;
            color: white;
            padding: 30px 0;
            margin-top: 40px;
        }
        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .social-icon:hover {
            background: #fff;
            color: #bb64b4;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav>
            <div class="logo">
                <svg width="60" height="60" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40" fill="#fffbe0" stroke="#fff" stroke-width="5"/>
                    <path d="M50 20a30 30 0 1 1 0 60 30 30 0 0 1 0-60z" fill="none" stroke="#fff" stroke-width="5"/>
                    <circle cx="50" cy="50" r="15" fill="#fff"/>
                    <path d="M50 35l-10 10 20 0 -10 10" stroke="#bb64b4" stroke-width="5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="user-menu">
                <a href="staff_dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="staff_messages.php">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="staff_profile.php">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </nav>
    </header>

    <div class="main-content">
        <div class="container">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="staff_messages.php">Messages</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">View Message</li>
                </ol>
            </nav>
            
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><?php echo htmlspecialchars($message['subject']); ?></h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="messageActions" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="messageActions">
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#deleteMessageModal">
                                    <i class="fas fa-trash me-2"></i>Delete
                                </a>
                            </li>
                            <?php if ($_SESSION['role'] === 'staff'): ?>
                            <li>
                                <a class="dropdown-item" href="staff_messages.php?compose=1&reply=<?php echo $message['id']; ?>">
                                    <i class="fas fa-reply me-2"></i>Reply
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-4">
                        <div>
                            <h6 class="mb-1">
                                From: <?php echo htmlspecialchars($message['sender_name']); ?>
                            </h6>
                            <small class="text-muted">
                                To: <?php echo htmlspecialchars($message['receiver_name']); ?>
                            </small>
                        </div>
                        <div class="text-end">
                            <small class="text-muted">
                                <?php echo date('F j, Y, g:i a', strtotime($message['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                    
                    <div class="message-content">
                        <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                    </div>
                    
                    <?php if ($message['attachments']): ?>
                    <div class="mt-4">
                        <h6>Attachments</h6>
                        <div class="list-group">
                            <?php 
                            $attachments = json_decode($message['attachments'], true);
                            foreach ($attachments as $attachment): 
                            ?>
                                <a href="download_attachment.php?message_id=<?php echo $message['id']; ?>&file=<?php echo urlencode($attachment['name']); ?>" class="list-group-item list-group-item-action">
                                    <i class="fas fa-paperclip me-2"></i> <?php echo htmlspecialchars($attachment['name']); ?>
                                    <span class="badge bg-secondary ms-2"><?php echo formatFileSize($attachment['size']); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($_SESSION['role'] === 'staff'): ?>
            <div class="text-end mb-4">
                <a href="staff_messages.php?compose=1&reply=<?php echo $message['id']; ?>" class="btn btn-primary">
                    <i class="fas fa-reply me-1"></i> Reply
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteMessageModal" tabindex="-1" aria-labelledby="deleteMessageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteMessageModalLabel">Delete Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this message? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="delete_message.php" method="POST" class="d-inline">
                    <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 text-center">
                    <div class="social-links">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Kigali Little Stars. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Auto-resize textarea in compose modal
        document.addEventListener('DOMContentLoaded', function() {
            const textareas = document.querySelectorAll('textarea.auto-resize');
            
            textareas.forEach(textarea => {
                // Set initial height
                textarea.style.height = 'auto';
                textarea.style.height = (textarea.scrollHeight) + 'px';
                
                // Auto-resize on input
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });
            });
            
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Auto-dismiss alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>