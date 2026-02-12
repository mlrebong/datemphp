<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="login-page">

  <div class="container mt-5">
    <div class="card p-4 mx-auto login-card" style="max-width:400px;">
      <h4 class="text-center">Login</h4>

      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger text-center">
          Invalid login
        </div>
      <?php endif; ?>

      <form method="post" action="process_login.php">
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button class="btn btn-primary w-100">Login</button>
      </form>
    </div>
  </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>