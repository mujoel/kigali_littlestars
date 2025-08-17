<?php
require_once '../config/db_config.php';

try {
    // Create events table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        start_time DATETIME NOT NULL,
        end_time DATETIME,
        description TEXT,
        event_type ENUM('class', 'meeting', 'holiday', 'activity', 'other') DEFAULT 'class',
        class_id INT NULL,
        created_by INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    echo "Events table created successfully or already exists. <a href='staff_calendar.php'>Go to Calendar</a>";
    
} catch (PDOException $e) {
    die("Error creating events table: " . $e->getMessage());
}
