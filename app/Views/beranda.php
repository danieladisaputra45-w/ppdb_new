<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>SDIT — Selamat Datang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="<?= base_url('adminlte/plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">

    <style>
        .carousel-item img {
            height: 450px;
            object-fit: cover;
        }
    </style>
</head>

<body class="hold-transition layout-top-nav">
    <div class="wrapper">

        <!-- NAVBAR -->
        <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
            <div class="container">

                <a href="<?= base_url() ?>" class="navbar-brand">
                    <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.8; width:40px;">
                    <span class="brand-text font-weight-light">SDIT</span>
                </a>

                <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse order-3" id="navbarCollapse">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item"><a href="<?= base_url() ?>" class="nav-link">Beranda</a></li>
                        <li class="nav-item"><a href="<?= base_url('login') ?>" class="nav-link">Login</a></li>
                        <li class="nav-item"><a href="<?= base_url('daftar') ?>" class="nav-link">Daftar</a></li>
                    </ul>
                </div>

            </div>
        </nav>

        <!-- CAROUSEL -->
        <div id="sditslider" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#sditslider" data-slide-to="0" class="active"></li>
                <li data-target="#sditslider" data-slide-to="1"></li>
                <li data-target="#sditslider" data-slide-to="2"></li>
            </ol>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="<?= base_url('assets/slide/slide1.jpg') ?>" class="d-block w-100">
                    <div class="carousel-caption d-none d-md-block">
                        <h3>Pendidikan Islami Berkualitas</h3>
                        <p>Membangun generasi Qur'ani</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('assets/slide/slide2.jpg') ?>" class="d-block w-100">
                    <div class="carousel-caption d-none d-md-block">
                        <h3>Lingkungan Belajar Nyaman</h3>
                        <p>Guru profesional & fasilitas lengkap</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('assets/slide/slide3.jpg') ?>" class="d-block w-100">
                    <div class="carousel-caption d-none d-md-block">
                        <h3>Komitmen Pada Akhlak</h3>
                        <p>Pembinaan karakter sejak dini</p>
                    </div>
                </div>
            </div>

            <a class="carousel-control-prev" href="#sditslider" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </a>
            <a class="carousel-control-next" href="#sditslider" role="button" data-slide="next">
                <span class="carousel-control-next-icon"></span>
            </a>
        </div>

        <!-- VISI MISI -->
        <section class="content mt-4">
            <div class="container">

                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Visi & Misi SDIT</h3>
                    </div>
                    <div class="card-body">
                        <h5><b>Visi:</b></h5>
                        <p>“Mewujudkan generasi Qur’ani yang berprestasi dan berakhlak mulia.”</p>

                        <h5 class="mt-3"><b>Misi:</b></h5>
                        <ul>
                            <li>Membiasakan siswa mengamalkan akhlak islami.</li>
                            <li>Meningkatkan penguasaan Al-Qur'an.</li>
                            <li>Mengembangkan potensi akademik & non-akademik.</li>
                        </ul>
                    </div>
                </div>

                <!-- VIDEO PROFIL -->
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Video Profil Sekolah</h3>
                    </div>
                    <div class="card-body text-center">
                        <iframe width="100%" height="400" src="https://www.youtube.com/embed/xxxxxxxxxxx" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>

            </div>
        </section>

        <!-- FOOTER -->
        <footer class="main-footer text-center">
            <strong>&copy; <?= date('Y') ?> SDIT. Semua Hak Dilindungi.</strong><br>
            Alamat: Jalan Contoh No.123, Indonesia
        </footer>

    </div>

    <!-- JS -->
    <script src="<?= base_url('adminlte/plugins/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('adminlte/dist/js/adminlte.min.js') ?>"></script>

</body>

</html>
