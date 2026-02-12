<?php
session_start();
require '../db.php';

$title = $_POST['title'];
$description = $_POST['description'];

$fileName = null;

/* UPLOAD DIRECTORY */
$uploadDir = "../uploads/news/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$fileName = null;

if (!empty($_FILES['file']['name'])) {
    $fileName = time() . '_' . basename($_FILES['file']['name']);
    $targetPath = $uploadDir . $fileName;

    if (!move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
        die("Upload failed");
    }
}

/* INSERT TO DB */
$stmt = $conn->prepare("
  INSERT INTO news (title, description, file)
  VALUES (?, ?, ?)
");

$stmt->bind_param("sss", $title, $description, $fileName);
$stmt->execute();

header("Location: dashboard.php");
exit;
