<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container py-5">
        <h2 class="fw-bold mb-4">Add New Project</h2>

        <form action="project_add_process.php" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Project Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" required>
            </div>

            <!-- ✅ CATEGORY (THIS WAS MISSING / WRONG BEFORE) -->
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select" required>
                    <option value="">-- Select Category --</option>
                    <option value="Residential">Residential</option>
                    <option value="Office">Office</option>
                    <option value="Hotel & Resort">Hotel & Resort</option>
                    <option value="Institutional">Institutional</option>
                    <option value="Commercial">Commercial</option>
                    <option value="Infrastructure">Infrastructure</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Project Image</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            <button class="btn btn-success">Save Project</button>
        </form>
    </div>

</body>

</html>