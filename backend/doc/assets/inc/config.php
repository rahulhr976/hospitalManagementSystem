<?php
$dbuser = "root";
$dbpass = "";          // XAMPP root has no password
$host   = "localhost";
$db     = "hmiphp";    // your correct database name

$mysqli = new mysqli($host, $dbuser, $dbpass, $db);

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}
?>
