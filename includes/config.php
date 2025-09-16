<?php
// Only define constants if they are not already defined
defined('DB_SERVER') || define('DB_SERVER', 'localhost');
defined('DB_USER')   || define('DB_USER', 'root');
defined('DB_PASS')   || define('DB_PASS', '');
defined('DB_NAME')   || define('DB_NAME', 'livenews');

// Create database connection
$con = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}
?>
