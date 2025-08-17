<?php
// Test session script
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (isset($_GET['set'])) {
    // Set test session variables
    $_SESSION['test_time'] = date('Y-m-d H:i:s');
    $_SESSION['test_user_id'] = 999;
    
    echo "<p>Session variables set:</p>";
    echo "<pre>" . print_r($_SESSION, true) . "</pre>";
    
    echo "<p><a href='test_session.php?check=1'>Check session</a></p>";
    exit();
}

if (isset($_GET['check'])) {
    echo "<h2>Current Session Data:</h2>";
    echo "<pre>" . print_r($_SESSION, true) . "</pre>";
    
    echo "<h2>Session ID:</h2>";
    echo "<p>" . session_id() . "</p>";
    
    echo "<h2>Session Cookie:</h2>";
    echo "<pre>" . print_r($_COOKIE, true) . "</pre>";
    
    echo "<p><a href='test_session.php?set=1'>Set test session</a></p>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Session Test</title>
</head>
<body>
    <h1>Session Test Page</h1>
    <p><a href="test_session.php?set=1">Set test session</a></p>
    <p><a href="test_session.php?check=1">Check session</a></p>
    
    <h2>Current Session Data:</h2>
    <pre><?php echo print_r($_SESSION, true); ?></pre>
    
    <h2>Session ID:</h2>
    <p><?php echo session_id(); ?></p>
    
    <h2>Session Cookie:</h2>
    <pre><?php echo print_r($_COOKIE, true); ?></pre>
</body>
</html>
