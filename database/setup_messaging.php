<?php
require_once 'config/db_config.php';

try {
    // Create messages table if it doesn't exist
    $sql = "CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        sender_id INT NOT NULL,
        receiver_id INT NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        read_at TIMESTAMP NULL,
        deleted_by_sender BOOLEAN DEFAULT FALSE,
        deleted_by_receiver BOOLEAN DEFAULT FALSE,
        FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql);
    echo "Messages table created successfully.<br>";
    
    // Check if we have any users to create sample messages
    $stmt = $pdo->query("SELECT id, role FROM users WHERE role IN ('staff', 'parent') LIMIT 5");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($users) >= 2) {
        // Get a staff member and a parent
        $staff = null;
        $parent = null;
        
        foreach ($users as $user) {
            if ($user['role'] === 'staff' && !$staff) {
                $staff = $user;
            } elseif ($user['role'] === 'parent' && !$parent) {
                $parent = $user;
            }
        }
        
        if ($staff && $parent) {
            // Check if sample messages already exist
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE subject LIKE 'Welcome%'");
            $stmt->execute();
            $existingCount = $stmt->fetchColumn();
            
            if ($existingCount == 0) {
                // Create sample messages
                $sampleMessages = [
                    [
                        'sender_id' => $staff['id'],
                        'receiver_id' => $parent['id'],
                        'subject' => 'Welcome to Kigali Little Stars',
                        'message' => 'Dear Parent,\n\nWelcome to Kigali Little Stars! We are excited to have your child join our school community.\n\nPlease feel free to reach out if you have any questions.\n\nBest regards,\nSchool Staff'
                    ],
                    [
                        'sender_id' => $parent['id'],
                        'receiver_id' => $staff['id'],
                        'subject' => 'Thank you for the welcome',
                        'message' => 'Dear Staff,\n\nThank you for the warm welcome! We are looking forward to this academic year.\n\nBest regards,\nParent'
                    ],
                    [
                        'sender_id' => $staff['id'],
                        'receiver_id' => $parent['id'],
                        'subject' => 'Parent-Teacher Conference Reminder',
                        'message' => 'Dear Parent,\n\nThis is a reminder that we have a parent-teacher conference scheduled for next week.\n\nPlease confirm your attendance.\n\nBest regards,\nSchool Staff'
                    ]
                ];
                
                $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, subject, message) VALUES (?, ?, ?, ?)");
                
                foreach ($sampleMessages as $msg) {
                    $stmt->execute([$msg['sender_id'], $msg['receiver_id'], $msg['subject'], $msg['message']]);
                }
                
                echo "Sample messages created successfully.<br>";
            } else {
                echo "Sample messages already exist.<br>";
            }
        } else {
            echo "Need at least one staff member and one parent to create sample messages.<br>";
        }
    } else {
        echo "Need at least 2 users (staff and parent) to create sample messages.<br>";
    }
    
    echo "<br>Messaging system setup completed successfully!<br>";
    echo "<a href='parent_dashboard.php'>Go to Parent Dashboard</a> | ";
    echo "<a href='staff_dashboard.php'>Go to Staff Dashboard</a>";
    
} catch (PDOException $e) {
    echo "Error setting up messaging system: " . $e->getMessage();
}
?>
