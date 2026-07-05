<?php
session_start();
header('Content-Type: application/json');
require_once "../../db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

// Check for image file
if (!isset($_FILES['meme_image']) || $_FILES['meme_image']['error'] !== 0) {
    echo json_encode(["success" => false, "message" => "Image upload failed."]);
    exit;
}

// Sanitize caption
$caption = isset($_POST['caption']) ? trim($_POST['caption']) : null;

// Validate file type
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$fileType = mime_content_type($_FILES['meme_image']['tmp_name']);

if (!in_array($fileType, $allowedTypes)) {
    echo json_encode(["success" => false, "message" => "Invalid image format."]);
    exit;
}

// Generate unique filename
$ext = pathinfo($_FILES['meme_image']['name'], PATHINFO_EXTENSION);
$filename = uniqid("meme_", true) . "." . $ext;
$uploadPath = "../../uploads/" . $filename;
$relativePath = "uploads/" . $filename;

// Move file
if (!move_uploaded_file($_FILES['meme_image']['tmp_name'], $uploadPath)) {
    echo json_encode(["success" => false, "message" => "Failed to save file."]);
    exit;
}

// Insert into DB
$stmt = $conn->prepare("INSERT INTO memes (user_id, image_path, caption, uploaded_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iss", $_SESSION['user_id'], $relativePath, $caption);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "DB insert failed."]);
}
