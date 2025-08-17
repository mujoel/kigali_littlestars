<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is a parent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header('Location: login.php');
    exit();
}

// Include message functions
require_once '../includes/message_functions.php';

// Get user ID from session
$userId = $_SESSION['user_id'];

// Initialize variables
$error = '';
$success = '';

// Handle sending a new message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_message'])) {
        $receiverId = filter_input(INPUT_POST, 'receiver_id', FILTER_VALIDATE_INT);
        $subject = trim(htmlspecialchars($_POST['subject']));
        $message = trim(htmlspecialchars($_POST['message']));
        
        if ($receiverId && $subject && $message) {
            if (sendMessage($userId, $receiverId, $subject, $message)) {
                $success = 'Message sent successfully!';
            } else {
                $error = 'Failed to send message. Please try again.';
            }
        } else {
            $error = 'Please fill in all required fields.';
        }
    } 
    // Handle message deletion
    elseif (isset($_POST['delete_selected'])) {
        if (!empty($_POST['message_ids'])) {
            $deletedCount = 0;
            foreach ($_POST['message_ids'] as $messageId) {
                if (deleteMessage($messageId, $userId)) {
                    $deletedCount++;
                }
            }
            if ($deletedCount > 0) {
                $success = "$deletedCount message" . ($deletedCount > 1 ? 's' : '') . " deleted successfully.";
            } else {
                $error = 'Failed to delete messages. Please try again.';
            }
        } else {
            $error = 'No messages selected for deletion.';
        }
    }
}

// Get messages for the current user
$receivedMessages = getReceivedMessages($userId);
$sentMessages = getSentMessages($userId);

// Get all staff members for the compose form
$recipients = getStaffMembers();

// Calculate unread count
$unreadCount = array_reduce($receivedMessages, function($carry, $message) {
    return $carry + ($message['is_read'] ? 0 : 1);
}, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages - Kigali Little Stars</title>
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
        
        .messages-container {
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
        
        .messages-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .compose-btn {
            background: #bb64b4;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .compose-btn:hover {
            background: #bd629f;
            transform: translateY(-2px);
            color: white;
        }
        
        .messages-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }
        
        .tab-btn {
            background: white;
            border: 2px solid #bb64b4;
            color: #bb64b4;
            padding: 15px 30px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            flex: 1;
            text-align: center;
        }
        .tab-btn.active {
            background: #bb64b4;
            color: white;
        }
        .tab-btn:hover {
            transform: translateY(-2px);
        }
        
        .messages-content {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(187, 100, 180, 0.1);
        }
        
        .message-item {
            border: 1px solid #e0e0e0;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .message-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .message-item.unread {
            border-left: 5px solid #bb64b4;
            background: #fffbe0;
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .message-subject {
            font-weight: bold;
            color: #333;
            font-size: 18px;
        }
        
        .message-meta {
            color: #666;
            font-size: 14px;
        }
        
        .message-preview {
            color: #666;
            margin-top: 10px;
            line-height: 1.5;
        }
        
        .message-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .action-btn.primary {
            background: #bb64b4;
            color: white;
        }
        .action-btn.secondary {
            background: #f0f0f0;
            color: #666;
        }
        .action-btn:hover {
            transform: translateY(-1px);
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        .empty-state i {
            font-size: 4em;
            color: #bb64b4;
            margin-bottom: 20px;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        .alert-danger {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .modal-header {
            background: #bb64b4;
            color: white;
            padding: 20px 30px;
            border-radius: 20px 20px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: #bb64b4;
        }
        
        .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            background: white;
            transition: border-color 0.3s ease;
        }
        .form-select:focus {
            outline: none;
            border-color: #bb64b4;
        }
        
        .modal-footer {
            padding: 20px 30px;
            border-top: 1px solid #e0e0e0;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: #bb64b4;
            color: white;
        }
        .btn-secondary {
            background: #f0f0f0;
            color: #666;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            opacity: 0.7;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .messages-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .messages-tabs {
                flex-direction: column;
            }
            
            .message-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .modal-content {
                width: 95%;
                margin: 10% auto;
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
                <a href="parent_messages.php">Messages <?php if ($unreadCount > 0): ?><span style="background: #ff4444; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px;"><?php echo $unreadCount; ?></span><?php endif; ?></a>
                <a href="parent_profile.php">Profile</a>
                <button class="logout-btn" onclick="location.href='../logout.php'">Logout</button>
            </div>
        </nav>
    </div>

    <div class="messages-container">
        <div class="welcome-section">
            <h1>Messages</h1>
            <p>Stay connected with teachers and staff. Send and receive important communications.</p>
            </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

        <div class="messages-header">
            <h2>Your Messages</h2>
            <button class="compose-btn" onclick="openComposeModal()">
                <i class="fas fa-plus"></i>
                Compose Message
            </button>
        </div>

        <div class="messages-tabs">
            <button class="tab-btn active" onclick="showTab('inbox')">
                Inbox <?php if ($unreadCount > 0): ?><span style="background: #ff4444; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px;"><?php echo $unreadCount; ?></span><?php endif; ?>
                    </button>
            <button class="tab-btn" onclick="showTab('sent')">
                        Sent Messages
                    </button>
        </div>

        <div class="messages-content">
            <!-- Inbox Tab -->
            <div id="inbox-tab" class="tab-content">
                    <?php if (empty($receivedMessages)): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>Your inbox is empty</h3>
                        <p>No messages yet. Start a conversation with teachers or staff!</p>
                    </div>
                    <?php else: ?>
                                        <?php foreach ($receivedMessages as $message): ?>
                        <div class="message-item <?php echo !$message['is_read'] ? 'unread' : ''; ?>" onclick="viewMessage(<?php echo $message['id']; ?>)">
                            <div class="message-header">
                                <div class="message-subject">
                                                        <?php echo htmlspecialchars($message['subject']); ?>
                                                        <?php if (!$message['is_read']): ?>
                                        <span style="background: #bb64b4; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px;">New</span>
                                                        <?php endif; ?>
                                </div>
                                <div class="message-meta">
                                    <?php echo timeAgo($message['created_at']); ?>
                                </div>
                            </div>
                            <div class="message-meta">
                                From: <?php echo htmlspecialchars($message['sender_name']); ?>
                            </div>
                            <div class="message-preview">
                                <?php 
                                $preview = strip_tags($message['message']);
                                echo strlen($preview) > 100 ? substr($preview, 0, 100) . '...' : $preview;
                                ?>
                            </div>
                            <div class="message-actions">
                                <button class="action-btn primary" onclick="event.stopPropagation(); replyToMessage(<?php echo $message['sender_id']; ?>, '<?php echo htmlspecialchars($message['subject']); ?>')">
                                    <i class="fas fa-reply"></i> Reply
                                </button>
                                <button class="action-btn secondary" onclick="event.stopPropagation(); deleteMessage(<?php echo $message['id']; ?>)">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            <!-- Sent Tab -->
            <div id="sent-tab" class="tab-content" style="display: none;">
                    <?php if (empty($sentMessages)): ?>
                    <div class="empty-state">
                        <i class="fas fa-paper-plane"></i>
                        <h3>No sent messages</h3>
                        <p>You haven't sent any messages yet.</p>
                    </div>
                    <?php else: ?>
                                        <?php foreach ($sentMessages as $message): ?>
                        <div class="message-item" onclick="viewMessage(<?php echo $message['id']; ?>)">
                            <div class="message-header">
                                <div class="message-subject">
                                                        <?php echo htmlspecialchars($message['subject']); ?>
                                </div>
                                <div class="message-meta">
                                    <?php echo timeAgo($message['created_at']); ?>
                                </div>
                            </div>
                            <div class="message-meta">
                                To: <?php echo htmlspecialchars($message['receiver_name']); ?>
                                                    <?php if ($message['is_read']): ?>
                                    <span style="background: #4caf50; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px;">Read</span>
                                                    <?php else: ?>
                                    <span style="background: #ff9800; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px;">Unread</span>
                                                    <?php endif; ?>
                            </div>
                            <div class="message-preview">
                                <?php 
                                $preview = strip_tags($message['message']);
                                echo strlen($preview) > 100 ? substr($preview, 0, 100) . '...' : $preview;
                                ?>
                            </div>
                            <div class="message-actions">
                                <button class="action-btn secondary" onclick="event.stopPropagation(); deleteMessage(<?php echo $message['id']; ?>)">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
        </div>
    </div>
</div>

<!-- Compose Modal -->
    <div id="composeModal" class="modal">
        <div class="modal-content">
                <div class="modal-header">
                <h3>Compose Message</h3>
                <span class="close" onclick="closeComposeModal()">&times;</span>
                </div>
            <form method="POST" action="parent_messages.php">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">To:</label>
                        <select class="form-select" name="receiver_id" required>
                            <option value="">Select a staff member</option>
                            <?php foreach ($recipients as $recipient): ?>
                                            <option value="<?php echo $recipient['id']; ?>">
                                                <?php echo htmlspecialchars($recipient['full_name']); ?> 
                                                (<?php echo htmlspecialchars($recipient['email']); ?>)
                                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject:</label>
                        <input type="text" class="form-control" name="subject" id="composeSubject" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message:</label>
                        <textarea class="form-control" name="message" rows="6" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeComposeModal()">Cancel</button>
                    <button type="submit" name="send_message" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </div>
            </form>
    </div>
</div>

<script>
        function showTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => {
                content.style.display = 'none';
            });
            
            // Remove active class from all tab buttons
            const tabButtons = document.querySelectorAll('.tab-btn');
            tabButtons.forEach(button => {
                button.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName + '-tab').style.display = 'block';
            
            // Add active class to clicked button
            event.target.classList.add('active');
        }
        
        function openComposeModal() {
            document.getElementById('composeModal').style.display = 'block';
        }
        
        function closeComposeModal() {
            document.getElementById('composeModal').style.display = 'none';
        }
        
        function replyToMessage(senderId, subject) {
            // Set the recipient and subject for reply
            const receiverSelect = document.querySelector('select[name="receiver_id"]');
            const subjectInput = document.getElementById('composeSubject');
            
            receiverSelect.value = senderId;
            subjectInput.value = 'Re: ' + subject;
            
            openComposeModal();
        }
        
        function viewMessage(messageId) {
            window.location.href = 'view_parent_message.php?id=' + messageId;
        }
        
        function deleteMessage(messageId) {
            if (confirm('Are you sure you want to delete this message?')) {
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
                        location.reload();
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
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('composeModal');
            if (event.target == modal) {
                closeComposeModal();
            }
        }
        
        // Auto-resize textarea
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.querySelector('textarea[name="message"]');
    if (textarea) {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
            }
});
</script>
</body>
</html>
