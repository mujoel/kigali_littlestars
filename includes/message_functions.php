<?php
// Include database connection
require_once __DIR__ . '/db_connection.php';

/**
 * Send a message
 * 
 * @param int $senderId The ID of the user sending the message
 * @param int $receiverId The ID of the user receiving the message
 * @param string $subject The message subject
 * @param string $message The message content
 * @return bool True on success, false on failure
 */
function sendMessage($senderId, $receiverId, $subject, $message) {
    global $pdo;
    
    $sql = "INSERT INTO messages (sender_id, receiver_id, subject, message) 
            VALUES (:sender_id, :receiver_id, :subject, :message)";
    
    try {
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':sender_id' => $senderId,
            ':receiver_id' => $receiverId,
            ':subject' => $subject,
            ':message' => $message
        ]);
    } catch (PDOException $e) {
        error_log("Error sending message: " . $e->getMessage());
        return false;
    }
}

/**
 * Get messages received by a user
 * 
 * @param int $userId The ID of the user
 * @return array Array of received messages
 */
function getReceivedMessages($userId) {
    global $pdo;
    
    $sql = "SELECT m.*, u.full_name as sender_name 
            FROM messages m
            JOIN users u ON m.sender_id = u.id
            WHERE m.receiver_id = :user_id 
            AND m.deleted_by_receiver = 0
            ORDER BY m.created_at DESC";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching received messages: " . $e->getMessage());
        return [];
    }
}

/**
 * Get messages sent by a user
 * 
 * @param int $userId The ID of the user
 * @return array Array of sent messages
 */
function getSentMessages($userId) {
    global $pdo;
    
    $sql = "SELECT m.*, u.full_name as receiver_name 
            FROM messages m
            JOIN users u ON m.receiver_id = u.id
            WHERE m.sender_id = :user_id 
            AND m.deleted_by_sender = 0
            ORDER BY m.created_at DESC";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching sent messages: " . $e->getMessage());
        return [];
    }
}

/**
 * Get a single message by ID
 * 
 * @param int $messageId The ID of the message
 * @param int $userId The ID of the user requesting the message (for authorization)
 * @return array|bool The message data or false if not found/unauthorized
 */
function getMessage($messageId, $userId) {
    global $pdo;
    
    $sql = "SELECT m.*, 
                   sender.full_name as sender_name,
                   receiver.full_name as receiver_name
            FROM messages m
            JOIN users sender ON m.sender_id = sender.id
            JOIN users receiver ON m.receiver_id = receiver.id
            WHERE m.id = :message_id 
            AND (m.sender_id = :user_id OR m.receiver_id = :user_id)";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':message_id' => $messageId,
            ':user_id' => $userId
        ]);
        
        $message = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Mark as read if the current user is the receiver
        if ($message && $message['receiver_id'] == $userId && !$message['is_read']) {
            markAsRead($messageId);
        }
        
        return $message ?: false;
    } catch (PDOException $e) {
        error_log("Error fetching message: " . $e->getMessage());
        return false;
    }
}

/**
 * Mark a message as read
 * 
 * @param int $messageId The ID of the message
 * @return bool True on success, false on failure
 */
function markAsRead($messageId) {
    global $pdo;
    
    $sql = "UPDATE messages 
            SET is_read = 1, 
                read_at = NOW() 
            WHERE id = :message_id";
    
    try {
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([':message_id' => $messageId]);
    } catch (PDOException $e) {
        error_log("Error marking message as read: " . $e->getMessage());
        return false;
    }
}

/**
 * Delete a message for the current user
 * 
 * @param int $messageId The ID of the message
 * @param int $userId The ID of the user
 * @return bool True on success, false on failure
 */
function deleteMessage($messageId, $userId) {
    global $pdo;
    
    // First, get the message to check ownership
    $message = getMessage($messageId, $userId);
    if (!$message) {
        return false;
    }
    
    // Determine if user is sender or receiver
    $isSender = ($message['sender_id'] == $userId);
    $isReceiver = ($message['receiver_id'] == $userId);
    
    if ($isSender && $isReceiver) {
        // User is both sender and receiver (shouldn't happen, but just in case)
        $sql = "DELETE FROM messages WHERE id = :message_id";
        $params = [':message_id' => $messageId];
    } else if ($isSender) {
        // User is the sender
        $sql = "UPDATE messages SET deleted_by_sender = 1 WHERE id = :message_id";
        $params = [':message_id' => $messageId];
    } else if ($isReceiver) {
        // User is the receiver
        $sql = "UPDATE messages SET deleted_by_receiver = 1 WHERE id = :message_id";
        $params = [':message_id' => $messageId];
    } else {
        // User is neither sender nor receiver (unauthorized)
        return false;
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    } catch (PDOException $e) {
        error_log("Error deleting message: " . $e->getMessage());
        return false;
    }
}

/**
 * Get staff members for the compose form
 * 
 * @param int $excludeUserId The ID of the user to exclude from results
 * @return array Array of staff members
 */
function getStaffMembers($excludeUserId = null) {
    global $pdo;
    
    $sql = "SELECT id, full_name, email 
            FROM users 
            WHERE role = 'staff' ";
    
    $params = [];
    
    if ($excludeUserId) {
        $sql .= " AND id != :exclude_id ";
        $params[':exclude_id'] = $excludeUserId;
    }
    
    $sql .= " ORDER BY full_name";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching staff members: " . $e->getMessage());
        return [];
    }
}

/**
 * Format a timestamp as a relative time string (e.g., "2 hours ago")
 * 
 * @param string $timestamp The timestamp to format
 * @return string Formatted time string
 */
function timeAgo($timestamp) {
    $timeDiff = time() - strtotime($timestamp);
    
    if ($timeDiff < 60) {
        return 'Just now';
    }
    
    $intervals = [
        31536000 => 'year',
        2592000 => 'month',
        604800 => 'week',
        86400 => 'day',
        3600 => 'hour',
        60 => 'minute',
        1 => 'second'
    ];
    
    foreach ($intervals as $seconds => $label) {
        $interval = floor($timeDiff / $seconds);
        if ($interval >= 1) {
            return $interval . ' ' . $label . ($interval === 1 ? '' : 's') . ' ago';
        }
    }
    
    return 'Just now';
}

/**
 * Get all users for recipient selection
 * 
 * @param int $excludeUserId The ID of the user to exclude from results
 * @return array Array of users with id, full_name, email, and role
 */
function getAllRecipients($excludeUserId = null) {
    global $pdo;
    
    $sql = "SELECT id, full_name, email, role 
            FROM users 
            WHERE id != :exclude_id 
            AND (role = 'staff' OR role = 'parent')
            ORDER BY role DESC, full_name ASC";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':exclude_id' => $excludeUserId ?: 0]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching recipients: " . $e->getMessage());
        return [];
    }
}
?>