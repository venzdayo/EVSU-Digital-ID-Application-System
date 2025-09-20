<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>EVSU ID Application System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- AdminLTE CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('scss/custom.css') ?>">

  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/logo.png') ?>">
  
</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">
  <?php if (session()->get('user')): ?>
      <!-- User Navbar -->
      <?= $this->include('partials/user_navbar') ?>

      <!-- User Sidebar -->
      <?= $this->include('partials/user_sidebar') ?>
  <?php else: ?>
      <!-- Admin Navbar -->
      <?= $this->include('partials/admin_navbar') ?>

      <!-- Admin Sidebar -->
      <?= $this->include('partials/admin_sidebar') ?>
  <?php endif; ?>


  <!-- Content Wrapper -->
  <?= $this->renderSection('content') ?>

  <!-- Footer -->
  <footer class="main-footer text-center">
    <strong>EVSU ID System</strong> — All rights reserved.
    <p><a class="text-gray" href="<?= base_url('privacy.html') ?>">Privacy Policy</a> | <a class="text-gray" href="<?= base_url('terms.html') ?>">Terms & Conditions</a></p>
  </footer>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="<?= base_url('node_modules/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>

</body>
</html>
