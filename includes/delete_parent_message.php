<?php
session_start();

// Check if user is logged in and is a parent
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'parent') {
    header('Location: login.php');
    exit();
}

// Include database connection and message functions
require_once 'includes/db_connection.php';
require_once 'includes/message_functions.php';

// Check if message ID is provided
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message_id'])) {
    $messageId = filter_input(INPUT_POST, 'message_id', FILTER_VALIDATE_INT);
    
    if ($messageId) {
        // Delete the message (soft delete)
        if (deleteMessage($messageId, $_SESSION['user_id'])) {
            $_SESSION['success_message'] = 'Message deleted successfully.';
        } else {
            $_SESSION['error_message'] = 'Failed to delete message. Please try again.';
        }
    } else {
        $_SESSION['error_message'] = 'Invalid message ID.';
    }
} else {
    $_SESSION['error_message'] = 'Invalid request.';
}

// Redirect back to the messages page
header('Location: parent_messages.php');
exit();
?>
