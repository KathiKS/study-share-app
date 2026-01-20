<?php
include "db.php";

header("Content-Type: application/json");

// Fetch all files from materials table, newest first
$sql = "SELECT * FROM materials ORDER BY id DESC";
$result = $conn->query($sql);

$files = [];
while ($row = $result->fetch_assoc()) {
    $files[] = $row;
}

echo json_encode($files);
?>
