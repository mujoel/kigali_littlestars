<?php
// Ensure sessions are only started once
if (session_status() === PHP_SESSION_NONE) {
    // Set session parameters
    $session_name = 'kigalilittlestars_session';
    $secure = false; // Set to true if using HTTPS
    $httponly = true; // Prevents JavaScript access to session ID
    
    // Set session cookie parameters
    session_set_cookie_params([
        'lifetime' => 86400, // 24 hours
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'],
        'secure' => $secure,
        'httponly' => $httponly,
        'samesite' => 'Lax' // Helps with CSRF protection
    ]);
    
    // Set the session name
    session_name($session_name);
    
    // Start the session
    session_start();
    
    // Regenerate session ID periodically to prevent session fixation
    if (!isset($_SESSION['last_regeneration'])) {
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    } else if ($_SESSION['last_regeneration'] < time() - 1800) { // 30 minutes
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if user has a specific role
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}
?>
