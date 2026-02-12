<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-light shadow-sm sticky-top admin-navbar">
  <div class="container-fluid px-4">

    <a class="navbar-brand d-flex align-items-center fw-bold text-dark" href="dashboard.php">
      <img
        src="../lib/logo/DATEM-Logos-With Tagline_Horizontal-White Background-08.png"
        alt="DATEM Logo"
        class="admin-logo me-2">
      DATEM Admin
    </a>


    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link text-dark <?= $current === 'dashboard.php' ? 'active fw-bold' : '' ?>"
            href="dashboard.php">
            Dashboard
          </a>
        </li>
      </ul>

      <span class="text-dark small me-3">
        <?= htmlspecialchars($_SESSION['admin_email']); ?>
      </span>

      <a href="../logout.php" class="btn btn-outline-dark btn-sm px-3">
        Logout
      </a>
    </div>
  </div>
</nav>