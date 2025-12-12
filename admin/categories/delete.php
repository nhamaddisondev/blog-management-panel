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

// Check if category has posts
$checkStmt = $conn->prepare("SELECT COUNT(*) as c FROM posts WHERE category_id = ?");
$checkStmt->bind_param("i", $id);
$checkStmt->execute();
$count = $checkStmt->get_result()->fetch_assoc()['c'] ?? 0;

if ($count > 0) {
    // Cannot delete - has posts
    header("Location: list.php?error=has_posts");
    exit();
}

// Delete category
$stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: list.php?deleted=1");
} else {
    header("Location: list.php?error=delete_failed");
}
exit();
?>