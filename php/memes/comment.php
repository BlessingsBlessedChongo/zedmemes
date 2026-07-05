<?php
session_start();
header('Content-Type: application/json');
require_once "../../db.php";

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$meme_id = isset($_POST['meme_id']) ? intval($_POST['meme_id']) : 0;
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : "";

// Basic validation
if ($meme_id <= 0 || empty($comment)) {
    echo json_encode(["success" => false, "message" => "Meme or comment missing."]);
    exit;
}

// Insert comment
$stmt = $conn->prepare("INSERT INTO comments (meme_id, user_id, comment) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $meme_id, $user_id, $comment);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to save comment."]);
}
