<?php
session_start();
require_once '../config/db_config.php';
require_once 'message_functions.php';

// Check if user is logged in and is staff
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated or not staff']);
    exit();
}

$userId = $_SESSION['user_id'];
$response = ['success' => false, 'message' => 'Invalid request'];

// Handle single message deletion
if ($_POST['action'] === 'delete_single' && isset($_POST['message_id'])) {
    $messageId = (int)$_POST['message_id'];
    
    if (deleteMessage($messageId, $userId)) {
        $response = ['success' => true, 'message' => 'Message deleted successfully'];
    } else {
        $response = ['success' => false, 'message' => 'Failed to delete message'];
    }
}

// Handle multiple message deletion
if ($_POST['action'] === 'delete_multiple' && isset($_POST['message_ids']) && is_array($_POST['message_ids'])) {
    $deletedCount = 0;
    $failedCount = 0;
    
    foreach ($_POST['message_ids'] as $messageId) {
        $messageId = (int)$messageId;
        if (deleteMessage($messageId, $userId)) {
            $deletedCount++;
        } else {
            $failedCount++;
        }
    }
    
    if ($deletedCount > 0) {
        $response = [
            'success' => true, 
            'message' => "$deletedCount message(s) deleted successfully" . 
                        ($failedCount > 0 ? ", $failedCount failed" : "")
        ];
    } else {
        $response = ['success' => false, 'message' => 'Failed to delete messages'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 