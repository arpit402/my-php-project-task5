<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo json_encode(["error" => "Post ID required"]);
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM posts WHERE id=$id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode(["message" => "No post found"]);
}

$conn->close();
?>
