<?php
require "../db.php";

$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$event_date = $_POST['event_date'];

$fileName = null;

if (!empty($_FILES['file']['name'])) {
  $fileName = time() . "_" . $_FILES['file']['name'];
  move_uploaded_file(
    $_FILES['file']['tmp_name'],
    "../uploads/news/" . $fileName
  );

  $stmt = $conn->prepare("
    UPDATE news
    SET title=?, description=?, event_date=?, file=?
    WHERE id=?
  ");
  $stmt->bind_param("ssssi", $title, $description, $event_date, $fileName, $id);

} else {
  $stmt = $conn->prepare("
    UPDATE news
    SET title=?, description=?, event_date=?
    WHERE id=?
  ");
  $stmt->bind_param("sssi", $title, $description, $event_date, $id);
}

$stmt->execute();

header("Location: dashboard.php");
exit;
