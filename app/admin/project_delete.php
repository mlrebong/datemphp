<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit;
}

require "../db.php";

$id = (int)$_GET['id'];

// Get image name from DB
$stmt = $conn->prepare("SELECT image FROM projects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row) {
    $imagePath = "../uploads/projects/" . $row['image'];

    // ✅ SAFE DELETE (NO WARNING)
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    // Delete DB record
    $del = $conn->prepare("DELETE FROM projects WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();
}

// Redirect back to dashboard
header("Location: dashboard.php");
exit;
