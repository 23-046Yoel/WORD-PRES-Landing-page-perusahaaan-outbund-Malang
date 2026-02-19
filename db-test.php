    <?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $mysqli = new mysqli("localhost", "root", "", "wordpress_magangg");
    echo "Connection successful! Server version: " . $mysqli->server_info . "\n";
    $mysqli->close();
} catch (Exception $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
?>
