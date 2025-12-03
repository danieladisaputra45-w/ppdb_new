<?= $this->extend('layouts/auth_template') ?>
<?= $this->section('content') ?>

<div class="login-box">
  <div class="login-logo"><b>PPDB</b> Login</div>

  <div class="card">
    <div class="card-body login-card-body">

      <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
      <?php endif; ?>

      <form action="/login" method="post">
        <input type="email" name="email" class="form-control mb-3" placeholder="Email">
        <input type="password" name="password" class="form-control mb-3" placeholder="Password">
        <button class="btn btn-primary btn-block">Masuk</button>
      </form>

      <p class="mt-2"><a href="/register">Daftar Siswa Baru</a></p>

    </div>
  </div>
</div>

<?= $this->endSection() ?>
