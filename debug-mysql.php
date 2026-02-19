<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Starting MySQL Test...\n";

try {
    $mysqli = new mysqli("localhost", "root", "", "wordpress_magangg");
    if ($mysqli->connect_errno) {
        throw new Exception("Connect failed: " . $mysqli->connect_error);
    }
    echo "Connection successful! Host info: " . $mysqli->host_info . "\n";
    
    // Check tables
    $result = $mysqli->query("SHOW TABLES");
    echo "Tables in database:\n";
    while ($row = $result->fetch_array()) {
        echo "- " . $row[0] . "\n";
    }
    
    $mysqli->close();
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
echo "Test finished.\n";
?>
