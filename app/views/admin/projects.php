<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit;
}
require "../db.php";

$result = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");
?>
<!doctype html>
<html>

<head>
    <title>Projects | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin-theme.css">
</head>

<body>

    <?php include "admin_navbar.php"; ?>

    <div class="container py-4">

        <div class="d-flex justify-content-between mb-3">
            <h3 class="fw-bold">Projects</h3>
            <a href="project_add.php" class="btn btn-success">+ Add Project</a>
        </div>

        <div class="card shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="120">Image</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <img src="../uploads/projects/<?= $row['image']; ?>" class="img-fluid rounded">
                            </td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['location']); ?></td>
                            <td>
                                <a href="project_delete.php?id=<?= $row['id']; ?>"
                                    onclick="return confirm('Delete project?')"
                                    class="btn btn-sm btn-danger">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>