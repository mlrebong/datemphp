<?php require __DIR__ . '/layout/header.php'; ?>

<main class="admin-wrapper">
  <div class="container-fluid px-4 py-4">

    <!-- HEADER -->
    <div class="mb-4">
      <h2 class="fw-bold">Dashboard</h2>
      <p class="text-muted mb-0">
        Welcome, <?= htmlspecialchars($_SESSION['admin_email'] ?? 'Admin'); ?>
      </p>
    </div>

    <!-- ACTION -->
    <div class="mb-4">
      <a href="/project/add" class="btn btn-success">
        ➕ Add New Project
      </a>
    </div>

    <!-- CATEGORY FILTER -->
    <div class="mb-4 d-flex flex-wrap gap-2">
      <?php foreach ($categories as $cat): ?>
        <a
          href="/dashboard?category=<?= urlencode($cat); ?>"
          class="btn btn-sm <?= $category === $cat ? 'btn-primary' : 'btn-outline-primary'; ?>">
          <?= htmlspecialchars($cat); ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- PROJECT GRID -->
    <div class="row g-4">

      <?php if ($projects->num_rows === 0): ?>
        <div class="col-12">
          <div class="alert alert-warning">
            No projects found for <strong><?= htmlspecialchars($category); ?></strong>
          </div>
        </div>
      <?php endif; ?>

      <?php while ($row = $projects->fetch_assoc()): ?>
        <div class="col-xl-3 col-lg-4 col-md-6">

          <div class="project-card">
            <div style="height:220px; overflow:hidden; background:#e5e7eb;">
              <img
                src="/uploads/projects/<?= htmlspecialchars($row['image']); ?>"
                style="width:100%; height:220px; object-fit:cover;"
                onerror="this.src='/assets/placeholder.jpg';">
            </div>

            <div class="project-body">
              <h6 class="fw-bold mb-1"><?= htmlspecialchars($row['name']); ?></h6>
              <span class="badge bg-dark mb-2"><?= htmlspecialchars($row['category']); ?></span>

              <div class="text-muted mb-2">
                📍 <?= htmlspecialchars($row['location']); ?>
              </div>

              <p class="text-muted small">
                <?= mb_strimwidth(strip_tags($row['description']), 0, 80, '...'); ?>
              </p>

              <div class="d-flex gap-2">
                <a href="/project/edit/<?= $row['id']; ?>"
                   class="btn btn-outline-primary btn-sm">
                  Edit
                </a>

                <a href="/project/delete/<?= $row['id']; ?>"
                   onclick="return confirm('Delete this project?')"
                   class="btn btn-outline-danger btn-sm">
                  Delete
                </a>
              </div>
            </div>
          </div>

        </div>
      <?php endwhile; ?>
    </div>

    <!-- NEWS -->
    <section class="py-5">

      <div class="mb-4">
        <h4 class="fw-bold">Updates & News</h4>
      </div>

      <div class="mb-4">
        <a href="/news/add" class="btn btn-primary">
          📰 Add News / Update
        </a>
      </div>

      <div class="row g-4">

        <?php while ($n = $news->fetch_assoc()): ?>
          <div class="col-xl-4 col-lg-6">

            <div class="news-card">
              <div class="news-content">

                <h6><?= htmlspecialchars($n['title']); ?></h6>

                <p>
                  <?= mb_strimwidth(strip_tags($n['description']), 0, 90, '...'); ?>
                </p>

                <div class="news-actions">
                  <a href="/news/edit/<?= $n['id']; ?>"
                     class="btn btn-outline-secondary btn-sm">
                    Edit
                  </a>

                  <a href="/news/delete/<?= $n['id']; ?>"
                     onclick="return confirm('Delete this update?')"
                     class="btn btn-outline-danger btn-sm">
                    Delete
                  </a>
                </div>

              </div>
            </div>

          </div>
        <?php endwhile; ?>

      </div>
    </section>

  </div>
</main>

<?php require __DIR__ . '/layout/footer.php'; ?>
