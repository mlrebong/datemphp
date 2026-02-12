<?php
require "../db.php";

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$news = $stmt->get_result()->fetch_assoc();

if (!$news) {
    die("News not found");
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="admin-page">
    <div class="container py-5">

        <h3 class="fw-bold mb-4">Edit News</h3>

        <form action="news_update.php" method="post" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= $news['id']; ?>">

            <!-- TITLE -->
            <div class="mb-3">
                <label class="form-label fw-bold">Title</label>
                <input type="text"
                    name="title"
                    class="form-control"
                    value="<?= htmlspecialchars($news['title']); ?>"
                    required>
            </div>

            <!-- EVENT DATE (CALENDAR) -->
            <div class="mb-3">
                <label class="form-label fw-bold">Event Date</label>
                <input type="date"
                    name="event_date"
                    class="form-control"
                    value="<?= $news['event_date']; ?>"
                    required>
            </div>

            <!-- DESCRIPTION -->
            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description"
                    rows="6"
                    class="form-control"
                    required><?= htmlspecialchars($news['description']); ?></textarea>
            </div>

            <!-- FILE -->
            <div class="mb-3">
                <label class="form-label fw-bold">Upload File (optional)</label>
                <input type="file" name="file" class="form-control">
            </div>

            <button class="btn btn-primary">Save Changes</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>

        </form>

    </div>
</body>

</html>