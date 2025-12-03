<?= $this->extend('layouts/auth_template') ?> 
<?= $this->section('content') ?>

<div class="register-box">
  <div class="register-logo"><b>PPDB</b> Register</div>

  <div class="card">
    <div class="card-body register-card-body">
      <form action="/register" method="post">

        <input type="text" name="username" class="form-control mb-3" placeholder="Nama Lengkap" required>

        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <!-- Tambahan Role -->
        <select name="role" class="form-control mb-3" required>
          <option value="">-- Pilih Role --</option>
          <option value="siswa">Siswa</option>
          <option value="admin">Admin</option>
          <option value="kepala_sekolah">Kepala Sekolah</option>
        </select>

        <button class="btn btn-success btn-block">Daftar</button>

      </form>

      <p class="mt-3"><a href="/login">Sudah punya akun?</a></p>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
