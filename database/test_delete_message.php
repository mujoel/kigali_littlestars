<?php
session_start();
require_once '../config/db_config.php';
require_once '../includes/message_functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Not logged in";
    exit();
}

$userId = $_SESSION['user_id'];
echo "User ID: $userId<br>";

// Test the deleteMessage function directly
if (isset($_GET['message_id'])) {
    $messageId = (int)$_GET['message_id'];
    echo "Testing deletion of message ID: $messageId<br>";
    
    // First, get the message to see if it exists
    $message = getMessage($messageId, $userId);
    if ($message) {
        echo "Message found:<br>";
        echo "Sender ID: " . $message['sender_id'] . "<br>";
        echo "Receiver ID: " . $message['receiver_id'] . "<br>";
        echo "Is sender: " . ($message['sender_id'] == $userId ? 'Yes' : 'No') . "<br>";
        echo "Is receiver: " . ($message['receiver_id'] == $userId ? 'Yes' : 'No') . "<br>";
        
        // Try to delete
        $result = deleteMessage($messageId, $userId);
        if ($result) {
            echo "SUCCESS: Message deleted successfully<br>";
        } else {
            echo "FAILED: Message deletion failed<br>";
        }
    } else {
        echo "Message not found or user not authorized<br>";
    }
} else {
    echo "No message ID provided. Add ?message_id=X to test deletion.<br>";
}

// Show some sample messages for testing
echo "<h3>Sample Messages:</h3>";
$receivedMessages = getReceivedMessages($userId);
$sentMessages = getSentMessages($userId);

echo "<h4>Received Messages:</h4>";
foreach ($receivedMessages as $msg) {
    echo "ID: {$msg['id']} - From: {$msg['sender_name']} - Subject: {$msg['subject']} - ";
    echo "<a href='test_delete_message.php?message_id={$msg['id']}'>Test Delete</a><br>";
}

echo "<h4>Sent Messages:</h4>";
foreach ($sentMessages as $msg) {
    echo "ID: {$msg['id']} - To: {$msg['receiver_name']} - Subject: {$msg['subject']} - ";
    echo "<a href='test_delete_message.php?message_id={$msg['id']}'>Test Delete</a><br>";
}
?> 