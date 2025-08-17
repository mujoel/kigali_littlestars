<?php if (!isset($_SESSION)) { session_start(); } ?>
<!-- Sidebar -->
<div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <div class="text-center mb-4">
            <div class="logo-svg d-inline-block mb-2">
                <svg width="50" height="50" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40" fill="#fffbe0" stroke="#bb64b4" stroke-width="5"/>
                    <path d="M50 20a30 30 0 1 1 0 60 30 30 0 0 1 0-60z" fill="none" stroke="#bb64b4" stroke-width="5"/>
                    <circle cx="50" cy="50" r="15" fill="#bb64b4"/>
                    <path d="M50 35l-10 10 20 0 -10 10" stroke="#fffbe0" stroke-width="5" stroke-linecap="round"/>
                </svg>
            </div>
            <h5 class="text-primary">Staff Portal</h5>
            <p class="text-muted small mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Staff'); ?></p>
        </div>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'staff_dashboard.php' ? 'active' : ''; ?>" 
                   href="staff_dashboard.php">
                    <i class="fas fa-home me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'manage_students.php' ? 'active' : ''; ?>" 
                   href="manage_students.php">
                    <i class="fas fa-user-graduate me-2"></i>
                    Students
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'manage_attendance.php' ? 'active' : ''; ?>" 
                   href="manage_attendance.php">
                    <i class="fas fa-clipboard-check me-2"></i>
                    Attendance
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'manage_lessons.php' ? 'active' : ''; ?>" 
                   href="manage_lessons.php">
                    <i class="fas fa-book me-2"></i>
                    Lesson Plans
                </a>
            </li>
            <li class="nav-item mt-4 pt-3 border-top">
                <a class="nav-link" href="staff_profile.php">
                    <i class="fas fa-user-cog me-2"></i>
                    My Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-danger" href="logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </a>
            </li>
        </ul>
    </div>
</div>

<style>
.sidebar {
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    z-index: 100;
    padding: 48px 0 0;
    box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    background-color: #f8f9fa;
}

.sidebar-sticky {
    position: relative;
    top: 0;
    height: calc(100vh - 48px);
    padding-top: .5rem;
    overflow-x: hidden;
    overflow-y: auto;
}

.nav-link {
    font-weight: 500;
    color: #333;
    padding: 0.5rem 1rem;
    margin: 0.2rem 0.5rem;
    border-radius: 0.25rem;
    transition: all 0.3s;
}

.nav-link:hover {
    background-color: rgba(187, 100, 180, 0.1);
    color: var(--primary-color);
}

.nav-link.active {
    color: #fff;
    background-color: var(--primary-color);
}

.nav-link i {
    width: 20px;
    text-align: center;
}

.logo-svg {
    transition: transform 0.3s;
}

.logo-svg:hover {
    transform: scale(1.1);
}
</style>
