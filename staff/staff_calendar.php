<?php
session_start();

// Check if user is logged in and is staff
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'staff') {
    header('Location: login.php');
    exit();
}

// Sample events data
$events = [
    [
        'title' => 'Staff Meeting',
        'start' => date('Y-m-d\TH:i:s', strtotime('tomorrow 09:00')),
        'end' => date('Y-m-d\TH:i:s', strtotime('tomorrow 10:30')),
        'color' => '#1cc88a',
        'description' => 'Weekly staff meeting'
    ],
    [
        'title' => 'Parent-Teacher Conference',
        'start' => date('Y-m-d\TH:i:s', strtotime('+2 days 14:00')),
        'end' => date('Y-m-d\TH:i:s', strtotime('+2 days 15:30')),
        'color' => '#4e73df',
        'description' => 'Parent-teacher meetings'
    ],
    [
        'title' => 'School Assembly',
        'start' => date('Y-m-d\TH:i:s', strtotime('next monday 08:00')),
        'allDay' => false,
        'color' => '#f6c23e',
        'description' => 'Weekly school assembly'
    ]
];

// Handle AJAX request for events
if (isset($_GET['action']) && $_GET['action'] === 'get_events') {
    header('Content-Type: application/json');
    echo json_encode($events);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Calendar - Staff Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-purple: #bb64b4;
            --dark-purple: #a54c9e;
            --hover-purple: #8f3a88;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        /* Navbar overrides */
        .navbar {
            background-color: var(--primary-purple) !important;
            padding: 0.8rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            border: none;
        }
        
        .navbar-dark .navbar-nav .nav-link {
            color: white !important;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            font-weight: 500;
            border-radius: 4px;
            margin: 0 2px;
        }
        
        .navbar-dark .navbar-nav .nav-link:hover,
        .navbar-dark .navbar-nav .nav-link:focus,
        .navbar-dark .navbar-nav .nav-link.active {
            color: white !important;
            background-color: var(--hover-purple);
        }
        
        .navbar-dark .navbar-toggler {
            border-color: rgba(255,255,255,0.5);
        }
        
        .navbar-dark .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        .navbar-brand {
            font-weight: 600;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-brand svg {
            width: 30px;
            height: 30px;
        }
        .main-content {
            margin-top: 100px;
            padding: 20px;
        }
        #calendar {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        /* Calendar Header & Buttons */
        .fc-toolbar-title {
            color: var(--primary-purple);
            font-weight: 600;
            text-transform: capitalize;
        }
        
        .fc-button {
            background-color: var(--primary-purple) !important;
            border-color: var(--primary-purple) !important;
            color: white !important;
            text-transform: capitalize;
            font-weight: 500;
            padding: 0.4rem 0.8rem;
            transition: all 0.2s ease;
        }
        
        .fc-button:hover {
            background-color: var(--hover-purple) !important;
            border-color: var(--hover-purple) !important;
            transform: translateY(-1px);
        }
        
        .fc-button:active,
        .fc-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(187, 100, 180, 0.3) !important;
            background-color: var(--hover-purple) !important;
            border-color: var(--hover-purple) !important;
        }
        
        .fc-button-active {
            background-color: var(--dark-purple) !important;
            border-color: var(--dark-purple) !important;
        }
        
        /* Calendar Day Numbers and Headers */
        .fc-daygrid-day-number, 
        .fc-col-header-cell-cushion {
            color: var(--primary-purple);
            text-decoration: none;
            font-weight: 500;
        }
        
        .fc-day-today .fc-daygrid-day-number {
            font-weight: bold;
        }
        .fc-day-today {
            background-color: #f0e6ff !important;
        }
        .fc-event {
            cursor: pointer;
            border-radius: 4px;
            padding: 2px 5px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">School Calendar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="staff_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-content">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">School Events Calendar</h3>
                <button id="addEventBtn" class="btn btn-primary" style="background-color: #6a0dad; border-color: #6a0dad;">
                    <i class="fas fa-plus me-1"></i> Add Event
                </button>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div id="calendar"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: 'staff_calendar.php?action=get_events',
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                },
                eventDidMount: function(info) {
                    if (info.event.extendedProps.description) {
                        info.el.setAttribute('title', info.event.extendedProps.description);
                    }
                },
                eventClick: function(info) {
                    const event = info.event;
                    const start = event.start ? event.start.toLocaleString() : 'No start time';
                    const end = event.end ? event.end.toLocaleString() : 'No end time';
                    const description = event.extendedProps.description || 'No description';
                    
                    alert(`Event: ${event.title}\n\n` +
                          `Start: ${start}\n` +
                          `End: ${end}\n\n` +
                          `Description: ${description}`);
                }
            });

            calendar.render();

            // Add event button click handler
            document.getElementById('addEventBtn').addEventListener('click', function() {
                // Get current date and time
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day = String(now.getDate()).padStart(2, '0');
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                
                // Create a simple form for adding events
                const title = prompt('Enter event title:');
                if (!title) return;
                
                const startDate = prompt('Start date and time (YYYY-MM-DD HH:MM):', 
                    `${year}-${month}-${day} ${hours}:${minutes}`);
                if (!startDate) return;
                
                const endDate = prompt('End date and time (YYYY-MM-DD HH:MM):', 
                    `${year}-${month}-${day} ${(parseInt(hours) + 1).toString().padStart(2, '0')}:${minutes}`);
                if (!endDate) return;
                
                const description = prompt('Event description (optional):', '');
                
                // Format dates for FullCalendar
                const start = new Date(startDate);
                const end = new Date(endDate);
                
                if (isNaN(start.getTime()) || isNaN(end.getTime())) {
                    alert('Invalid date format. Please use YYYY-MM-DD HH:MM format.');
                    return;
                }
                
                // Add the event to the calendar
                calendar.addEvent({
                    title: title,
                    start: start,
                    end: end,
                    description: description || '',
                    color: '#6a0dad'
                });
                
                alert('Event added successfully!');
            });
        });
    </script>
</body>
</html>