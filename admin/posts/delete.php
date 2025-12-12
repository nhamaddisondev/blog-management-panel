<?php
session_start();
require "../../includes/connection.php";

if (!isset($_SESSION['userid'])) {
    header("Location: ../../users/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: list.php");
    exit();
}

// Fetch post to get image filename
$stmt = $conn->prepare("SELECT image FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    header("Location: list.php");
    exit();
}

// Delete image file if exists
if (!empty($post['image'])) {
    $imagePath = "../../assets/uploads/" . $post['image'];
    if (file_exists($imagePath)) {
        @unlink($imagePath);
    }
}

// Delete post from database
$delStmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
$delStmt->bind_param("i", $id);

if ($delStmt->execute()) {
    header("Location: list.php?deleted=1");
} else {
    header("Location: list.php?error=delete_failed");
}
exit();
