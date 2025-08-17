<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is a parent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header('Location: login.php');
    exit();
}

// Include message functions
require_once 'includes/message_functions.php';

// Get message ID from URL
$messageId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$messageId) {
    header('Location: parent_messages.php');
    exit();
}

// Get the message
$message = getMessage($messageId, $_SESSION['user_id']);
if (!$message) {
    header('Location: parent_messages.php');
    exit();
}

// Mark message as read if the current user is the receiver
if ($message['receiver_id'] == $_SESSION['user_id'] && !$message['is_read']) {
    markAsRead($messageId);
    $message['is_read'] = 1;
    $message['read_at'] = date('Y-m-d H:i:s');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Message - Kigali Little Stars</title>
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
        
        .message-container {
            max-width: 1200px;
            margin: 120px auto 40px;
            padding: 0 20px;
        }
        
        .breadcrumb {
            background: #fffbe0;
            padding: 15px 25px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .breadcrumb a {
            color: #bb64b4;
            text-decoration: none;
        }
        .breadcrumb a:hover {
            text-decoration: underline;
        }
        
        .message-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(187, 100, 180, 0.1);
            margin-bottom: 30px;
        }
        
        .message-header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .message-subject {
            font-size: 28px;
            color: #333;
            margin-bottom: 15px;
        }
        
        .message-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .message-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .message-info strong {
            color: #bb64b4;
        }
        
        .message-date {
            color: #666;
            font-size: 14px;
        }
        
        .message-content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 15px;
            line-height: 1.8;
            font-size: 16px;
            color: #333;
            white-space: pre-wrap;
        }
        
        .message-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: flex-end;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary {
            background: #bb64b4;
            color: white;
        }
        .btn-secondary {
            background: #f0f0f0;
            color: #666;
        }
        .btn-danger {
            background: #f44336;
            color: white;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-read {
            background: #e8f5e9;
            color: #2e7d32;
        }
        .status-unread {
            background: #fff3e0;
            color: #f57c00;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .message-meta {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .message-actions {
                flex-direction: column;
            }
            
            .message-card {
                padding: 20px;
            }
            
            .message-subject {
                font-size: 24px;
            }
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
                <a href="parent_messages.php">Messages</a>
                <a href="parent_profile.php">Profile</a>
                <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
            </div>
        </nav>
    </div>

    <div class="message-container">
        <div class="breadcrumb">
            <a href="parent_dashboard.php">Dashboard</a> &gt; 
            <a href="parent_messages.php">Messages</a> &gt; 
            View Message
        </div>

        <div class="message-card">
            <div class="message-header">
                <h1 class="message-subject"><?php echo htmlspecialchars($message['subject']); ?></h1>
                <div class="message-meta">
                    <div class="message-info">
                        <div><strong>From:</strong> <?php echo htmlspecialchars($message['sender_name']); ?></div>
                        <div><strong>To:</strong> <?php echo htmlspecialchars($message['receiver_name']); ?></div>
                        <div><strong>Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($message['created_at'])); ?></div>
                        <?php if ($message['is_read'] && $message['read_at']): ?>
                            <div><strong>Read:</strong> <?php echo date('M j, Y, g:i a', strtotime($message['read_at'])); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="message-date">
                        <?php if ($message['is_read']): ?>
                            <span class="status-badge status-read">Read</span>
                        <?php else: ?>
                            <span class="status-badge status-unread">Unread</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="message-content">
                <?php echo nl2br(htmlspecialchars($message['message'])); ?>
            </div>
            
            <div class="message-actions">
                <a href="parent_messages.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Messages
                </a>
                <a href="parent_messages.php?compose=1&reply=<?php echo $message['id']; ?>" class="btn btn-primary">
                    <i class="fas fa-reply"></i>
                    Reply
                </a>
                <button class="btn btn-danger" onclick="deleteMessage(<?php echo $message['id']; ?>)">
                    <i class="fas fa-trash"></i>
                    Delete
                </button>
            </div>
        </div>
    </div>

    <script>
        function deleteMessage(messageId) {
            if (confirm('Are you sure you want to delete this message? This action cannot be undone.')) {
                const formData = new FormData();
                formData.append('action', 'delete_single');
                formData.append('message_id', messageId);
                
                fetch('delete_message_handler.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.href = 'parent_messages.php';
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the message.');
                });
            }
        }
    </script>
</body>
</html>
