<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['title']) || !isset($data['content'])) {
    echo json_encode(["error" => "Title and Content required"]);
    exit();
}

$title = $conn->real_escape_string($data['title']);
$content = $conn->real_escape_string($data['content']);

$sql = "INSERT INTO posts (title, content) VALUES ('$title', '$content')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["message" => "Post added successfully"]);
} else {
    echo json_encode(["error" => $conn->error]);
}

$conn->close();
?>
