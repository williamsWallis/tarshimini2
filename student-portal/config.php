<?php
// config.php - Database configuration
// FOR INFINITYFREE HOSTING - Your actual InfinityFree credentials
define('DB_HOST', 'sql100.infinityfree.com');      // From your InfinityFree panel
define('DB_NAME', 'if0_40774825_vishi_db');        // Your database name
define('DB_USER', 'if0_40774825');                 // Your database username
define('DB_PASS', 'Tarshi237');                    // Your vPanel password

function getConnection() {
    try {
        $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}
?>