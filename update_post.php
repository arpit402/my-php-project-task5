<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id']) || !isset($data['title']) || !isset($data['content'])) {
    echo json_encode(["error" => "ID, Title and Content required"]);
    exit();
}

$id = intval($data['id']);
$title = $conn->real_escape_string($data['title']);
$content = $conn->real_escape_string($data['content']);

$sql = "UPDATE posts SET title='$title', content='$content' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["message" => "Post updated successfully"]);
} else {
    echo json_encode(["error" => $conn->error]);
}

$conn->close();
?>
