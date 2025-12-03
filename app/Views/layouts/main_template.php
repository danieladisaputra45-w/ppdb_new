<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PPDB | Dashboard</title>

  <link rel="stylesheet" href="<?= base_url('adminlte/plugins/fontawesome-free/css/all.min.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/adminlte.min.css'); ?>">
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

  <!-- Navbar -->
  <?= $this->include('partials/navbar') ?>

  <!-- Main Sidebar -->
  <?= $this->include('partials/sidebar') ?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
      <?= $this->renderSection('content') ?>
  </div>

  <!-- Footer -->
  <?= $this->include('partials/footer') ?>

</div>

<script src="<?= base_url('adminlte/plugins/jquery/jquery.min.js'); ?>"></script>
<script src="<?= base_url('adminlte/dist/js/adminlte.min.js'); ?>"></script>

</body>
</html>
