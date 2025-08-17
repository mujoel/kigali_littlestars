<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is a parent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header('Location: login.php');
    exit();
}

// Sample events data (same as staff calendar)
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
    <title>School Calendar - Kigali Little Stars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff0f5;
            min-height: 100vh;
        }
        .header {
            background: #bb64b4;
            color: white;
            padding: 20px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .header .logo svg {
            width: 40px;
            height: 40px;
        }
        .header .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .header .nav-links a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .header .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .logout-btn {
            background: #bb64b4;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            background: #bd629f;
            transform: translateY(-2px);
        }
        
        .calendar-container {
            max-width: 1200px;
            margin: 120px auto 40px;
            padding: 0 20px;
        }
        
        .welcome-section {
            background: #fffbe0;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .calendar-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(187, 100, 180, 0.1);
            margin-bottom: 30px;
        }
        
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .calendar-title {
            color: #bb64b4;
            font-size: 28px;
            margin: 0;
        }
        
        .calendar-subtitle {
            color: #666;
            font-size: 16px;
            margin: 10px 0 0;
        }
        
        #calendar {
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }
        
        /* Calendar Customization */
        .fc-toolbar-title {
            color: #bb64b4 !important;
            font-weight: 600 !important;
            text-transform: capitalize !important;
        }
        
        .fc-button {
            background-color: #bb64b4 !important;
            border-color: #bb64b4 !important;
            color: white !important;
            text-transform: capitalize !important;
            font-weight: 500 !important;
            padding: 8px 16px !important;
            border-radius: 15px !important;
            transition: all 0.3s ease !important;
        }
        
        .fc-button:hover {
            background-color: #bd629f !important;
            border-color: #bd629f !important;
            transform: translateY(-2px) !important;
        }
        
        .fc-button:active,
        .fc-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(187, 100, 180, 0.3) !important;
            background-color: #bd629f !important;
            border-color: #bd629f !important;
        }
        
        .fc-button-active {
            background-color: #a54c9e !important;
            border-color: #a54c9e !important;
        }
        
        .fc-daygrid-day-number, 
        .fc-col-header-cell-cushion {
            color: #bb64b4 !important;
            text-decoration: none !important;
            font-weight: 500 !important;
        }
        
        .fc-day-today .fc-daygrid-day-number {
            font-weight: bold !important;
        }
        
        .fc-day-today {
            background-color: #fffbe0 !important;
        }
        
        .fc-event {
            cursor: pointer !important;
            border-radius: 8px !important;
            padding: 4px 8px !important;
            font-size: 0.9em !important;
            border: none !important;
        }
        
        .fc-event:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1) !important;
        }
        
        /* Event Modal Styles */
        .event-modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .event-modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: modalSlideIn 0.3s ease;
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .event-modal-header {
            background: #bb64b4;
            color: white;
            padding: 20px 30px;
            border-radius: 20px 20px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .event-modal-body {
            padding: 30px;
        }
        
        .event-info {
            margin-bottom: 20px;
        }
        
        .event-info h3 {
            color: #bb64b4;
            margin-bottom: 15px;
        }
        
        .event-detail {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: #666;
        }
        
        .event-detail i {
            color: #bb64b4;
            width: 20px;
        }
        
        .event-description {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
        }
        
        .event-modal-footer {
            padding: 20px 30px;
            border-top: 1px solid #e0e0e0;
            text-align: right;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #666;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            opacity: 0.7;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .calendar-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .calendar-title {
                font-size: 24px;
            }
            
            .event-modal-content {
                width: 95%;
                margin: 10% auto;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <nav>
            <div class="logo">
                <svg width="40" height="40" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40" fill="#fffbe0" stroke="#bb64b4" stroke-width="5"/>
                    <path d="M50 20a30 30 0 1 1 0 60 30 30 0 0 1 0-60z" fill="none" stroke="#bb64b4" stroke-width="5"/>
                    <circle cx="50" cy="50" r="15" fill="#bb64b4"/>
                    <path d="M50 35l-10 10 20 0 -10 10" stroke="#fffbe0" stroke-width="5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="nav-links">
                <a href="parent_dashboard.php">Dashboard</a>
                <a href="parent_messages.php">Messages</a>
                <a href="parent_profile.php">Profile</a>
                <button class="logout-btn" onclick="location.href='../logout.php'">Logout</button>
            </div>
        </nav>
    </div>

    <div class="calendar-container">
        <div class="welcome-section">
            <h1>School Calendar</h1>
            <p>Stay updated with all school events, meetings, and important dates.</p>
        </div>

        <div class="calendar-card">
            <div class="calendar-header">
                <div>
                    <h2 class="calendar-title">Upcoming Events</h2>
                    <p class="calendar-subtitle">Click on any event to view details</p>
                </div>
            </div>
            
            <div id="calendar"></div>
        </div>
    </div>

    <!-- Event Details Modal -->
    <div id="eventModal" class="event-modal">
        <div class="event-modal-content">
            <div class="event-modal-header">
                <h3 id="modalEventTitle">Event Details</h3>
                <span class="close" onclick="closeEventModal()">&times;</span>
            </div>
            <div class="event-modal-body">
                <div class="event-info">
                    <div class="event-detail">
                        <i class="fas fa-clock"></i>
                        <span id="modalEventTime">Time</span>
                    </div>
                    <div class="event-detail">
                        <i class="fas fa-calendar"></i>
                        <span id="modalEventDate">Date</span>
                    </div>
                    <div class="event-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <span id="modalEventLocation">School Premises</span>
                    </div>
                    <div class="event-description" id="modalEventDescription">
                        <strong>Description:</strong><br>
                        <span id="modalEventDescText">No description available</span>
                    </div>
                </div>
            </div>
            <div class="event-modal-footer">
                <button class="btn btn-secondary" onclick="closeEventModal()">Close</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>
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
                events: 'parent_calendar.php?action=get_events',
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
                    showEventDetails(info.event);
                },
                height: 'auto',
                aspectRatio: 1.35
            });

            calendar.render();
        });

        function showEventDetails(event) {
            const modal = document.getElementById('eventModal');
            const title = document.getElementById('modalEventTitle');
            const time = document.getElementById('modalEventTime');
            const date = document.getElementById('modalEventDate');
            const description = document.getElementById('modalEventDescText');
            
            title.textContent = event.title;
            
            // Format time
            const startTime = event.start ? event.start.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : 'TBD';
            const endTime = event.end ? event.end.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : 'TBD';
            time.textContent = `${startTime} - ${endTime}`;
            
            // Format date
            const eventDate = event.start ? event.start.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }) : 'TBD';
            date.textContent = eventDate;
            
            // Set description
            description.textContent = event.extendedProps.description || 'No description available';
            
            modal.style.display = 'block';
        }

        function closeEventModal() {
            document.getElementById('eventModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('eventModal');
            if (event.target == modal) {
                closeEventModal();
            }
        }
    </script>
</body>
</html> 