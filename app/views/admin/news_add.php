<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add News / Update</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container py-5">

        <h4 class="fw-bold mb-4">Add News / Update</h4>

        <form action="news_save.php" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload File (Any Document)</label>
                <input type="file" name="file" class="form-control">
                <small class="text-muted">
                    Allowed: PDF, DOC, DOCX, XLS, PPT, ZIP, Images, etc.
                </small>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
        </form>


    </div>

</body>

</html>