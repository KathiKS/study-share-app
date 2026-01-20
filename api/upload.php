<?php
include "db.php";

header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = $_POST['subject'];
    $year = $_POST['year'];
    $department = $_POST['department'];
    $description = $_POST['description'];
    $uploader = "Anonymous"; // You can replace with logged-in user later

    if (!isset($_FILES['file'])) {
        echo json_encode(["success" => false, "message" => "No file uploaded"]);
        exit;
    }

    $file = $_FILES['file'];
    $targetDir = "../uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = time() . "_" . basename($file["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        $fileUrl = "uploads/" . $fileName;

        $stmt = $conn->prepare("INSERT INTO materials (subject, year, department, description, uploader, file_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $subject, $year, $department, $description, $uploader, $fileUrl);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "File uploaded successfully"]);
        } else {
            echo json_encode(["success" => false, "message" => "Database insert failed"]);
        }

        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "File upload failed"]);
    }
}
?>
