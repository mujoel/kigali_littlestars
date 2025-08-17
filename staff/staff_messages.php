<?php
session_start();

// Check if user is logged in and is staff
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'staff') {
    header('Location: login.php');
    exit();
}

// Set page title
$pageTitle = 'Messages - Staff Portal';

// Include database connection and message functions
require_once '../includes/db_connection.php';
require_once '../includes/message_functions.php';

// Get user ID from session
$userId = $_SESSION['user_id'];

// Initialize variables
$error = '';
$composeMode = false;
$replyTo = null;
$replySubject = '';
$replyMessage = '';

// Check if we're in compose mode
if (isset($_GET['compose']) && $_GET['compose'] == 1) {
    $composeMode = true;
    
    // Check if this is a reply
    if (isset($_GET['reply'])) {
        $replyToMessageId = filter_input(INPUT_GET, 'reply', FILTER_VALIDATE_INT);
        if ($replyToMessageId) {
            $replyToMessage = getMessage($replyToMessageId, $userId);
            if ($replyToMessage) {
                $replyTo = $replyToMessage['sender_id'];
                $replySubject = 'Re: ' . (strpos($replyToMessage['subject'], 'Re: ') === 0 ? 
                    $replyToMessage['subject'] : 'Re: ' . $replyToMessage['subject']);
                $replyMessage = "\n\n\n--- Original Message ---\n" . 
                    "From: " . htmlspecialchars($replyToMessage['sender_name']) . "\n" .
                    "Date: " . date('F j, Y, g:i a', strtotime($replyToMessage['created_at'])) . "\n" .
                    "Subject: " . htmlspecialchars($replyToMessage['subject']) . "\n\n" .
                    wordwrap(htmlspecialchars($replyToMessage['message']), 70, "\n");
            }
        }
    }
}

// Handle sending a new message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_message'])) {
        $receiverId = filter_input(INPUT_POST, 'receiver_id', FILTER_VALIDATE_INT);
        $subject = trim(htmlspecialchars($_POST['subject']));
        $message = trim(htmlspecialchars($_POST['message']));
        
        if ($receiverId && $subject && $message) {
            if (sendMessage($userId, $receiverId, $subject, $message)) {
                $_SESSION['success_message'] = 'Message sent successfully!';
                header('Location: staff_messages.php');
                exit();
            } else {
                $error = 'Failed to send message. Please try again.';
                $composeMode = true; // Stay in compose mode on error
            }
        } else {
            $error = 'Please fill in all required fields.';
            $composeMode = true; // Stay in compose mode on error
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
                $_SESSION['success_message'] = "$deletedCount message" . ($deletedCount > 1 ? 's' : '') . " deleted successfully.";
            } else {
                $error = 'Failed to delete messages. Please try again.';
            }
        } else {
            $error = 'No messages selected for deletion.';
        }
        header('Location: staff_messages.php');
        exit();
    }
}

// Get messages for the current user
$receivedMessages = getReceivedMessages($userId);
$sentMessages = getSentMessages($userId);

// Get all possible recipients (staff and parents)
$recipients = getAllRecipients($userId);

// Group recipients by type for better organization in the dropdown
$recipientGroups = [
    'Staff' => [],
    'Parents' => []
];

foreach ($recipients as $recipient) {
    if ($recipient['role'] === 'staff') {
        $recipientGroups['Staff'][] = $recipient;
    } elseif ($recipient['role'] === 'parent') {
        $recipientGroups['Parents'][] = $recipient;
    }
}

// Include the header
include '../includes/header.php';

// Display success/error messages
if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
    echo $_SESSION['success_message'];
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
    unset($_SESSION['success_message']);
}

if (!empty($error)) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
    echo $error;
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
}

?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="staff_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Messages</li>
                </ol>
            </nav>
            
            <h2 class="mb-4">Messages</h2>
            
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php 
                    echo $_SESSION['success_message'];
                    unset($_SESSION['success_message']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <!-- Tabs -->
            <ul class="nav nav-tabs mb-4" id="messagesTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="inbox-tab" data-bs-toggle="tab" data-bs-target="#inbox" type="button" role="tab" aria-controls="inbox" aria-selected="true">
                        Inbox 
                        <?php 
                        $unreadCount = array_reduce($receivedMessages, function($carry, $message) {
                            return $carry + ($message['is_read'] ? 0 : 1);
                        }, 0);
                        if ($unreadCount > 0): ?>
                            <span class="badge bg-danger"><?php echo $unreadCount; ?></span>
                        <?php endif; ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sent-tab" data-bs-toggle="tab" data-bs-target="#sent" type="button" role="tab" aria-controls="sent" aria-selected="false">Sent</button>
                </li>
                <li class="nav-item ms-auto" role="presentation">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#composeModal" style="background-color: #6a0dad; border-color: #6a0dad;">
                        <i class="fas fa-plus me-1"></i> Compose
                    </button>
                </li>
            </ul>
            
            <!-- Tab content -->
            <div class="tab-content" id="messagesTabContent">
                <!-- Inbox -->
                <div class="tab-pane fade show active" id="inbox" role="tabpanel" aria-labelledby="inbox-tab">
                    <?php if (empty($receivedMessages)): ?>
                        <div class="alert alert-info">Your inbox is empty.</div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($receivedMessages as $message): ?>
                                <div class="list-group-item list-group-item-action <?php echo $message['is_read'] ? '' : 'fw-bold'; ?> d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1" style="cursor: pointer;" onclick="viewMessage(<?php echo $message['id']; ?>)">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($message['subject']); ?></h6>
                                            <small><?php echo timeAgo($message['created_at']); ?></small>
                                        </div>
                                        <p class="mb-1">From: <?php echo htmlspecialchars($message['sender_name']); ?></p>
                                        <small class="text-muted">
                                            <?php 
                                            $preview = strip_tags($message['message']);
                                            echo strlen($preview) > 100 ? substr($preview, 0, 100) . '...' : $preview;
                                            ?>
                                        </small>
                                        <?php if (!$message['is_read']): ?>
                                            <span class="position-absolute top-50 end-0 translate-middle-y p-2 bg-primary rounded-circle">
                                                <span class="visually-hidden">New message</span>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="ms-2 d-flex gap-1">
                                        <button class="btn btn-sm btn-outline-primary" onclick="event.stopPropagation(); replyToMessage(<?php echo $message['sender_id']; ?>, '<?php echo htmlspecialchars($message['subject']); ?>')">
                                            <i class="fas fa-reply"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="event.stopPropagation(); deleteMessage(<?php echo $message['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Sent -->
                <div class="tab-pane fade" id="sent" role="tabpanel" aria-labelledby="sent-tab">
                    <?php if (empty($sentMessages)): ?>
                        <div class="alert alert-info">You haven't sent any messages yet.</div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($sentMessages as $message): ?>
                                <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1" style="cursor: pointer;" onclick="viewMessage(<?php echo $message['id']; ?>)">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($message['subject']); ?></h6>
                                            <small><?php echo timeAgo($message['created_at']); ?></small>
                                        </div>
                                        <p class="mb-1">To: <?php echo htmlspecialchars($message['receiver_name']); ?></p>
                                        <small class="text-muted">
                                            <?php 
                                            $preview = strip_tags($message['message']);
                                            echo strlen($preview) > 100 ? substr($preview, 0, 100) . '...' : $preview;
                                            ?>
                                        </small>
                                    </div>
                                    <div class="ms-2 d-flex gap-1">
                                        <button class="btn btn-sm btn-outline-primary" onclick="event.stopPropagation(); replyToMessage(<?php echo $message['receiver_id']; ?>, '<?php echo htmlspecialchars($message['subject']); ?>')">
                                            <i class="fas fa-reply"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="event.stopPropagation(); deleteMessage(<?php echo $message['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Compose Modal -->
<div class="modal fade" id="composeModal" tabindex="-1" aria-labelledby="composeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="composeModalLabel">New Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="staff_messages.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="receiver_id" class="form-label">To</label>
                        <select class="form-select" id="receiver_id" name="receiver_id" required>
                            <option value="" selected disabled>Select recipient</option>
                            <?php foreach ($recipientGroups as $group => $members): ?>
                                <?php if (!empty($members)): ?>
                                    <optgroup label="<?php echo htmlspecialchars($group); ?>">
                                        <?php foreach ($members as $recipient): ?>
                                            <option value="<?php echo $recipient['id']; ?>">
                                                <?php echo htmlspecialchars($recipient['full_name']); ?> 
                                                (<?php echo htmlspecialchars($recipient['email']); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="send_message" class="btn btn-primary" style="background-color: #6a0dad; border-color: #6a0dad;">
                        <i class="fas fa-paper-plane me-1"></i> Send
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Auto-resize textarea
const textarea = document.getElementById('message');
if (textarea) {
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
    
    // Trigger input event to set initial height
    textarea.dispatchEvent(new Event('input'));
}

// Show success message after redirect
if (window.location.search.includes('success=1')) {
    const successAlert = document.createElement('div');
    successAlert.className = 'alert alert-success alert-dismissible fade show';
    successAlert.role = 'alert';
    successAlert.innerHTML = `
        Message sent successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    document.querySelector('.container').prepend(successAlert);
}

// View message function
function viewMessage(messageId) {
    window.location.href = 'view_message.php?id=' + messageId;
}

// Reply to message function
function replyToMessage(recipientId, subject) {
    // Set the recipient and subject for reply
    const receiverSelect = document.querySelector('select[name="receiver_id"]');
    const subjectInput = document.querySelector('input[name="subject"]');
    
    receiverSelect.value = recipientId;
    subjectInput.value = 'Re: ' + subject;
    
    // Open the compose modal
    const modal = new bootstrap.Modal(document.getElementById('composeModal'));
    modal.show();
}

// Delete message function
function deleteMessage(messageId) {
    if (confirm('Are you sure you want to delete this message?')) {
        const formData = new FormData();
        formData.append('action', 'delete_single');
        formData.append('message_id', messageId);
        
        fetch('delete_staff_message_handler.php', {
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
</script>

<?php 
// Include the footer
include '../includes/footer.php';
?>