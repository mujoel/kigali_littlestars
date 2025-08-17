<?php
require_once '../config/db_config.php';

try {
    // Get list of all tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h2>Tables in database: nursery_school</h2>";
    echo "<ul>";
    
    // List all tables
    foreach ($tables as $table) {
        echo "<li>$table</li>";
        
        // Show table structure
        echo "<ul>";
        $columns = $pdo->query("DESCRIBE `$table`")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $column) {
            echo "<li>{$column['Field']} ({$column['Type']})";
            if ($column['Key'] === 'PRI') echo " - PRIMARY KEY";
            echo "</li>";
        }
        echo "</ul>";
    }
    
    echo "</ul>";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
