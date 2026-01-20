<?php
$host = "localhost";
$user = "root";      // your MySQL username
$pass = "";          // your MySQL password (default is empty in XAMPP)
$db   = "studyshare"; // database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
