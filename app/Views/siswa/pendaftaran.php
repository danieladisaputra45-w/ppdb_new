<?= $this->extend('layouts/siswa_template') ?>
<?= $this->section('content') ?>

<style>
    .step-box {
        display: none;
    }

    .step-box.active {
        display: block;
    }
</style>

<div class="container-fluid">
    <h3 class="mb-4">Form Pendaftaran Peserta Didik Baru</h3>

    <form action="<?= base_url('siswa/pendaftaran/simpan') ?>" method="post" enctype="multipart/form-data">

        <!-- =====================================================
         STEP 1
        ====================================================== -->
        <div class="step-box active" id="step1">

            <!-- A. DATA ORANG TUA / WALI -->
            <div class="container-fluid">
                <div class="card card-primary">
                    <div class="card-header">
                        <h5 class="card-title">A. DATA ORANG TUA / WALI (PENGAJUAN AWAL)</h5>
                    </div>
                    <div class="card-body">

                        <div class="form-group">
                            <label>Nama Orang Tua / Wali</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Umur</label>
                            <input type="number" name="umur" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Alamat Kantor</label>
                            <textarea name="alamat_kantor" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control">
                        </div>

                    </div>
                </div>

                <!-- B. DATA ANAK -->
                <div class="card card-success mt-4">
                    <div class="card-header">
                        <h5 class="card-title">B. DATA ANAK YANG DIAJUKAN</h5>
                    </div>
                    <div class="card-body">

                        <div class="form-group">
                            <label>Nama Lengkap Anak</label>
                            <input type="text" name="nama_lengkap_siswa" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Nama Panggilan</label>
                            <input type="text" name="nama_panggilan_siswa" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Kelas yang Dituju</label>
                            <select name="kelas_dituju" class="form-control">
                                <option value="KB">KB</option>
                                <option value="TK A">TK A</option>
                                <option value="TK B">TK B</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            <!-- A. KETERANGAN SISWA LENGKAP -->
            <div class="card card-primary mt-4">
                <div class="card-header">
                    <h5 class="card-title">A. KETERANGAN SISWA</h5>
                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Nama Panggilan</label>
                                <input type="text" name="nama_panggilan" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>NISN</label>
                                <input type="text" name="nisn" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>NPSN TK/SD Asal</label>
                                <input type="text" name="npsn_asal" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Nomor KK</label>
                                <input type="text" name="no_kk" class="form-control">

                                <label>Upload KK</label>
                                <input type="file" name="dok_kk" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>NIK</label>
                                <input type="text" name="nik" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>No Registrasi Akta Lahir</label>
                                <input type="text" name="no_reg_akta" class="form-control">

                                <label>Upload Akta</label>
                                <input type="file" name="dok_akta" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir_siswa" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir_siswa" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Anak ke</label>
                                <input type="number" name="anak_ke" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Agama</label>
                                <input type="text" name="agama" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Berkebutuhan Khusus</label>
                                <input type="text" name="berkebutuhan_khusus" class="form-control">
                            </div>

                        </div>

                        <div class="col-md-6">

                            <h5><b>Alamat</b></h5>

                            <div class="form-group">
                                <label>Jalan</label>
                                <input type="text" name="alamat_jalan" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>RT/RW</label>
                                <input type="text" name="alamat_rtrw" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Dusun</label>
                                <input type="text" name="alamat_dusun" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Desa/Kelurahan</label>
                                <input type="text" name="alamat_desa" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Kecamatan</label>
                                <input type="text" name="alamat_kecamatan" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Kode Pos</label>
                                <input type="text" name="alamat_kodepos" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Tempat Tinggal</label>
                                <input type="text" name="tempat_tinggal" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Moda Transportasi</label>
                                <input type="text" name="moda_transportasi" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Nomor Telepon</label>
                                <input type="text" name="nomor_telepon" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Nomor HP</label>
                                <input type="text" name="nomor_hp" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Penyakit Pernah Diderita</label>
                                <input type="text" name="penyakit_pernah" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>No KPS/KKS/KIP</label>
                                <input type="text" name="no_kps" class="form-control">
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <button type="button" class="btn btn-primary float-right mt-3" onclick="nextStep(2)">Next →</button>
        </div>

        <!-- =====================================================
         STEP 2 – ORANG TUA / WALI
        ====================================================== -->
        <div class="step-box" id="step2">

            <div class="card card-success">
                <div class="card-header">
                    <h5 class="card-title">B. KETERANGAN ORANG TUA / WALI</h5>
                </div>

                <div class="card-body">

                    <!-- AYAH -->
                    <h5><b>1. Data Ayah</b></h5>

                    <div class="row">
                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Nama Ayah</label>
                                <input type="text" name="ayah_nama" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>NIK Ayah</label>
                                <input type="text" name="ayah_nik" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>TTL Ayah</label>
                                <input type="text" name="ayah_tmpt_tgl" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Alamat Ayah</label>
                                <input type="text" name="ayah_alamat" class="form-control">
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Pendidikan</label>
                                <input type="text" name="ayah_pendidikan" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Pekerjaan</label>
                                <input type="text" name="ayah_pekerjaan" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Penghasilan</label>
                                <input type="text" name="ayah_penghasilan" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Berkebutuhan Khusus</label>
                                <input type="text" name="ayah_berkebutuhan_khusus" class="form-control">
                            </div>

                        </div>
                    </div>

                    <hr>

                    <!-- IBU -->
                    <h5><b>2. Data Ibu</b></h5>

                    <div class="row">
                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Nama Ibu</label>
                                <input type="text" name="ibu_nama" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>NIK Ibu</label>
                                <input type="text" name="ibu_nik" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>TTL Ibu</label>
                                <input type="text" name="ibu_tmpt_tgl" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Alamat Ibu</label>
                                <input type="text" name="ibu_alamat" class="form-control">
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Pendidikan</label>
                                <input type="text" name="ibu_pendidikan" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Pekerjaan</label>
                                <input type="text" name="ibu_pekerjaan" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Penghasilan</label>
                                <input type="text" name="ibu_penghasilan" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Berkebutuhan Khusus</label>
                                <input type="text" name="ibu_berkebutuhan_khusus" class="form-control">
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <button type="button" class="btn btn-secondary mt-3" onclick="prevStep(1)">← Previous</button>
            <button type="button" class="btn btn-primary float-right mt-3" onclick="nextStep(3)">Next →</button>

        </div>

        <!-- =====================================================
         STEP 3 – DATA PERIODIK
        ====================================================== -->
        <div class="step-box" id="step3">

            <div class="card card-info">
                <div class="card-header">
                    <h5 class="card-title">C. DATA PERIODIK</h5>
                </div>

                <div class="card-body">

                    <div class="row">
                        <div class="col-md-4">
                            <label>Tinggi Badan (cm)</label>
                            <input type="number" name="tinggi_badan" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Berat Badan (kg)</label>
                            <input type="number" name="berat_badan" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Lingkar Kepala (cm)</label>
                            <input type="number" name="lingkar_kepala" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-4">
                            <label>Jarak Rumah Ke Sekolah (km)</label>
                            <input type="text" name="jarak_rumah" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Waktu Tempuh (menit)</label>
                            <input type="number" name="waktu_tempuh" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Jumlah Saudara Kandung</label>
                            <input type="number" name="jumlah_saudara" class="form-control">
                        </div>
                    </div>

                </div>
            </div>

            <button type="button" class="btn btn-secondary mt-3" onclick="prevStep(2)">← Previous</button>
            <button type="button" class="btn btn-primary float-right mt-3" onclick="nextStep(4)">Next →</button>

        </div>

        <!-- =====================================================
         STEP 4 – PERKEMBANGAN SISWA
        ====================================================== -->
        <div class="step-box" id="step4">

            <div class="card card-warning">
                <div class="card-header">
                    <h5 class="card-title">D. PERKEMBANGAN SISWA</h5>
                </div>

                <div class="card-body">

                    <!-- RIWAYAT PAUD/TK -->
                    <h5><b>1. Riwayat PAUD/TK</b></h5>

                    <div class="row">

                        <div class="col-md-6">
                            <label>Pernah PAUD/TK?</label>
                            <select name="pernah_paud_tk" class="form-control">
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>

                            <label>Nama TK/SD</label>
                            <input type="text" name="nama_tk_sd" class="form-control">

                            <label>Alamat TK/SD</label>
                            <textarea name="alamat_tk_sd" class="form-control"></textarea>

                            <label>Lama Ditunggu di TK</label>
                            <input type="text" name="lama_ditunggu_tk" class="form-control">

                            <label>Lama Belajar di TK</label>
                            <input type="text" name="lama_belajar_tk" class="form-control">

                        </div>

                        <div class="col-md-6">

                            <h5><b>Hobi & Cita-cita</b></h5>

                            <label>Hobi</label>
                            <input type="text" name="hobi" class="form-control">

                            <label>Cita-cita</label>
                            <input type="text" name="cita_cita" class="form-control">

                            <label>Pindah Domisili</label>
                            <textarea name="pindah_domisili" class="form-control"></textarea>

                        </div>
                    </div>

                    <hr>

                    <!-- PRESTASI -->
                    <h5><b>2. Prestasi</b></h5>

                    <div class="row">

                        <div class="col-md-4">
                            <label>Jenis Prestasi</label>
                            <input type="text" name="jenis_prestasi" class="form-control">

                            <label>Tingkat Prestasi</label>
                            <input type="text" name="tingkat_prestasi" class="form-control">

                            <label>Nama Prestasi</label>
                            <input type="text" name="nama_prestasi" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Tahun Prestasi</label>
                            <input type="text" name="tahun_prestasi" class="form-control">

                            <label>Penyelenggara</label>
                            <input type="text" name="penyelenggara" class="form-control">

                            <label>Peringkat</label>
                            <input type="text" name="peringkat" class="form-control">
                        </div>

                    </div>

                    <hr>

                    <!-- BEASISWA -->
                    <h5><b>3. Beasiswa</b></h5>

                    <div class="row">

                        <div class="col-md-6">
                            <label>Jenis Beasiswa</label>
                            <input type="text" name="jenis_beasiswa" class="form-control">

                            <label>Keterangan Beasiswa</label>
                            <textarea name="keterangan_beasiswa" class="form-control"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label>Tahun Mulai</label>
                            <input type="text" name="tahun_mulai_beasiswa" class="form-control">

                            <label>Tahun Selesai</label>
                            <input type="text" name="tahun_selesai_beasiswa" class="form-control">
                        </div>

                    </div>

                    <hr>

                    <!-- KEMAMPUAN MEMBACA -->
                    <h5><b>4. Kemampuan Membaca</b></h5>

                    <div class="row">

                        <div class="col-md-6">
                            <label>Membaca Huruf Latin</label>
                            <select name="kemampuan_membaca_latin" class="form-control">
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label>Membaca Huruf Arab</label>
                            <select name="kemampuan_membaca_arab" class="form-control">
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>

                    </div>

                    <hr>

                    <!-- KEBIASAAN -->
                    <h5><b>5. Kebiasaan & Karakter</b></h5>

                    <div class="row">

                        <div class="col-md-6">

                            <label>Makanan Disukai</label>
                            <textarea name="makanan_disukai" class="form-control"></textarea>

                            <label>Makanan Tidak Disukai</label>
                            <textarea name="makanan_tidak_disukai" class="form-control"></textarea>

                            <label>Kebiasaan Belajar</label>
                            <textarea name="kebiasaan_belajar" class="form-control"></textarea>

                            <label>Kebiasaan Tidur Siang</label>
                            <textarea name="kebiasaan_tidur_siang" class="form-control"></textarea>

                        </div>
                        <div class="col-md-6">

                            <label>Tidur Dengan</label>
                            <input type="text" name="tidur_dengan" class="form-control">

                            <label>BAK/BAB Dibantu Oleh</label>
                            <input type="text" name="bak_bab_dibantu_oleh" class="form-control">

                            <label>Kemandirian</label>
                            <textarea name="kemandirian_mandi_makan_pakaian" class="form-control"></textarea>

                            <label>Sifat Menonjol</label>
                            <textarea name="sifat_menonjol" class="form-control"></textarea>

                            <label>Kebiasaan Makan</label>
                            <textarea name="kebiasaan_makan" class="form-control"></textarea>

                        </div>
                    </div>

                </div>
            </div>

            <button type="button" class="btn btn-secondary mt-3" onclick="prevStep(3)">← Previous</button>
            <button type="button" class="btn btn-primary float-right mt-3" onclick="nextStep(5)">Next →</button>

        </div>

        <!-- =====================================================
     STEP 5 – PEMBAYARAN
====================================================== -->
        <div class="step-box" id="step5">

            <div class="card card-danger">
                <div class="card-header">
                    <h5 class="card-title">📌 Pembayaran Pendaftaran</h5>
                </div>

                <div class="card-body">

                    <!-- Informasi Rekening -->
                    <div class="alert alert-warning mb-4">
                        <strong>Informasi Pembayaran:</strong><br>
                        Silakan transfer biaya pendaftaran ke rekening berikut:<br><br>

                        <b>Bank:</b> BCA<br>
                        <b>No. Rekening:</b> 1234567890<br>
                        <b>Atas Nama:</b> Yayasan Pendidikan Mulia<br><br>

                        Setelah melakukan pembayaran, isi form di bawah dan upload bukti pembayaran.
                    </div>

                    <div class="form-group mb-3">
                        <label>Nama Pengirim <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pengirim" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Tanggal Pembayaran <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_pembayaran" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Jumlah Pembayaran (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_pembayaran" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Upload Bukti Pembayaran <span class="text-danger">*</span></label>
                        <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*, .pdf" required>
                        <small class="text-muted">Format: JPG, PNG, atau PDF</small>
                    </div>

                    <div class="alert alert-info mt-3">
                        Pastikan bukti pembayaran jelas dan sesuai dengan nominal yang ditentukan sekolah.
                    </div>

                </div>
            </div>

            <button type="button" class="btn btn-secondary mt-3" onclick="prevStep(4)">← Previous</button>
            <button type="submit" class="btn btn-success float-right mt-3">Submit ✔</button>

        </div>


    </form>
</div>

<script>
    function nextStep(step) {
        document.querySelectorAll('.step-box').forEach(box => box.classList.remove('active'));
        document.getElementById('step' + step).classList.add('active');
    }

    function prevStep(step) {
        document.querySelectorAll('.step-box').forEach(box => box.classList.remove('active'));
        document.getElementById('step' + step).classList.add('active');
    }
</script>

<?= $this->endSection() ?>