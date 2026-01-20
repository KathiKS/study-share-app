<?php
include "db.php";

header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Fetch comments for a specific file
    $file_id = intval($_GET['file_id']);
    $sql = "SELECT * FROM comments WHERE file_id = $file_id ORDER BY id DESC";
    $result = $conn->query($sql);

    $comments = [];
    while ($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }

    echo json_encode($comments);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add a new comment
    $data = json_decode(file_get_contents("php://input"), true);

    $file_id = intval($data['file_id']);
    $comment = $data['comment'];
    $username = $data['username'];

    $stmt = $conn->prepare("INSERT INTO comments (file_id, comment_text, username) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $file_id, $comment, $username);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Comment added"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to add comment"]);
    }

    $stmt->close();
}
?>
