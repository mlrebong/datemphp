<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
  <div class="container-xl">

    <!-- LOGO -->
    <a class="navbar-brand" href="index.php?action=home">
      <img src="lib/logo/DATEM-Logos-With Tagline_Horizontal-White Background-08.png"
        height="60"
        alt="DATEM Logo">
    </a>

    <!-- TOGGLER -->
    <button class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- COLLAPSIBLE MENU -->
    <div class="collapse navbar-collapse" id="navMenu">

      <!-- CENTER MENU -->
      <ul class="navbar-nav mx-auto gap-lg-3">

        <li class="nav-item">
          <a class="nav-link" href="index.php?action=home">HOME</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?action=leadership">LEADERSHIP</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?action=about">ABOUT US</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?action=projects">NEWS & UPDATES</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#">OPPORTUNITIES</a>
        </li>

      </ul>

      <!-- RIGHT SIDE -->
      <ul class="navbar-nav ms-auto gap-3 align-items-lg-center">

        <li class="nav-item">
          <a class="btn custom-btn px-3 py-2 fs-6"
            href="index.php?action=contact">
            CONTACT US
          </a>
        </li>

        <?php if (isset($_SESSION['admin_logged_in'])): ?>

          <li class="nav-item">
            <span class="nav-link fw-bold text-white fs-6 px-2">
              Hi, <?= htmlspecialchars($_SESSION['admin_email'] ?? 'Admin'); ?>
            </span>
          </li>

          <li class="nav-item">
            <a class="btn btn-outline-danger px-2 py-2 fs-6"
              href="index.php?action=logout">
              LOGOUT
            </a>
          </li>

        <?php else: ?>

          <li class="nav-item">
            <a class="btn btn-outline-light px-2 py-2 fs-6"
              href="index.php?page=login"
              ?>
              LOGIN
            </a>

          </li>


        <?php endif; ?>

      </ul>

    </div>
  </div>
</nav>