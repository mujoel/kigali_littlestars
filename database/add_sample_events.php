<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is staff
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: login.php');
    exit();
}

// Sample events data
$sampleEvents = [
    [
        'title' => 'Staff Meeting',
        'start_time' => date('Y-m-d 09:00:00', strtotime('+1 day')),
        'end_time' => date('Y-m-d 10:30:00', strtotime('+1 day')),
        'description' => 'Weekly staff meeting to discuss school matters',
        'event_type' => 'meeting'
    ],
    [
        'title' => 'Parent-Teacher Conference',
        'start_time' => date('Y-m-d 14:00:00', strtotime('+2 days')),
        'end_time' => date('Y-m-d 16:00:00', strtotime('+2 days')),
        'description' => 'Parent-teacher conference with parents of class 3A',
        'event_type' => 'meeting',
        'class_id' => 1
    ],
    [
        'title' => 'School Assembly',
        'start_time' => date('Y-m-d 08:00:00', strtotime('+3 days')),
        'end_time' => date('Y-m-d 09:00:00', strtotime('+3 days')),
        'description' => 'Monthly school assembly with all students',
        'event_type' => 'activity'
    ],
    [
        'title' => 'Lesson Planning',
        'start_time' => date('Y-m-d 13:00:00', strtotime('+4 days')),
        'end_time' => date('Y-m-d 15:00:00', strtotime('+4 days')),
        'description' => 'Weekly lesson planning session',
        'event_type' => 'class'
    ],
    [
        'title' => 'Sports Day',
        'start_time' => date('Y-m-10 09:00:00'),
        'end_time' => date('Y-m-10 14:00:00'),
        'description' => 'Annual school sports day',
        'event_type' => 'activity'
    ],
    [
        'title' => 'Professional Development',
        'start_time' => date('Y-m-15 10:00:00'),
        'end_time' => date('Y-m-15 15:00:00'),
        'description' => 'Teacher training and professional development',
        'event_type' => 'meeting'
    ],
    [
        'title' => 'Field Trip',
        'start_time' => date('Y-m-20 08:00:00'),
        'end_time' => date('Y-m-20 15:00:00'),
        'description' => 'Educational field trip to the science museum',
        'event_type' => 'activity',
        'class_id' => 1
    ]
];

try {
    // Clear existing events (optional)
    // $pdo->exec("TRUNCATE TABLE events");
    
    // Add sample events
    $stmt = $pdo->prepare("INSERT INTO events 
                         (title, start_time, end_time, description, event_type, class_id, created_by) 
                         VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $added = 0;
    foreach ($sampleEvents as $event) {
        // Check if event already exists
        $check = $pdo->prepare("SELECT id FROM events WHERE title = ? AND start_time = ?");
        $check->execute([$event['title'], $event['start_time']]);
        
        if (!$check->fetch()) {
            $stmt->execute([
                $event['title'],
                $event['start_time'],
                $event['end_time'],
                $event['description'],
                $event['event_type'],
                $event['class_id'] ?? null,
                $_SESSION['user_id']
            ]);
            $added++;
        }
    }
    
    echo "Successfully added $added sample events to the calendar. <a href='staff_calendar.php'>View Calendar</a>";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
