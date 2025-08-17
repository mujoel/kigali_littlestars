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

// Check if this is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . ($_SESSION['role'] === 'staff' ? 'staff_messages.php' : 'parent_dashboard.php'));
    exit();
}

// Get message ID from POST data
$messageId = filter_input(INPUT_POST, 'message_id', FILTER_VALIDATE_INT);

// Validate message ID
if (!$messageId) {
    $_SESSION['error_message'] = 'Invalid message ID.';
    header('Location: ' . ($_SESSION['role'] === 'staff' ? 'staff_messages.php' : 'parent_dashboard.php'));
    exit();
}

// Delete the message
$success = deleteMessage($messageId, $_SESSION['user_id']);

// Set appropriate message
if ($success) {
    $_SESSION['success_message'] = 'Message deleted successfully.';
} else {
    $_SESSION['error_message'] = 'Failed to delete message. Please try again.';
}

// Redirect back to messages
header('Location: ' . ($_SESSION['role'] === 'staff' ? 'staff_messages.php' : 'parent_dashboard.php'));
exit();
?>
