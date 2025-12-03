<?php

namespace App\Models;

use CodeIgniter\Model;

class PendaftaranModel extends Model
{
    protected $table            = 'pendaftaran_siswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $allowedFields    = [
        // DATA ORANG TUA / WALI PENGAJUAN AWAL
        'nama', 'umur', 'pekerjaan', 'alamat_kantor', 'telepon',

        // DATA ANAK DIAJUKAN
        'nama_lengkap_siswa', 'nama_panggilan_siswa', 'tempat_lahir',
        'tanggal_lahir', 'kelas_dituju',

        // DATA SISWA DETAIL
        'nama_lengkap', 'nama_panggilan', 'jenis_kelamin', 'nisn',
        'npsn_asal', 'no_kk', 'dok_kk', 'nik', 'no_reg_akta', 'dok_akta',
        'tempat_lahir_siswa', 'tanggal_lahir_siswa', 'anak_ke', 'agama',
        'berkebutuhan_khusus',

        // ALAMAT
        'alamat_jalan', 'alamat_rtrw', 'alamat_dusun', 'alamat_desa',
        'alamat_kecamatan', 'alamat_kodepos', 'tempat_tinggal',
        'moda_transportasi', 'nomor_telepon', 'nomor_hp',
        'penyakit_pernah', 'no_kps',

        // ORANG TUA AYAH
        'ayah_nama','ayah_nik','ayah_tmpt_tgl','ayah_alamat','ayah_pendidikan',
        'ayah_pekerjaan','ayah_penghasilan','ayah_berkebutuhan_khusus',

        // ORANG TUA IBU
        'ibu_nama','ibu_nik','ibu_tmpt_tgl','ibu_alamat','ibu_pendidikan',
        'ibu_pekerjaan','ibu_penghasilan','ibu_berkebutuhan_khusus',

        // DATA PERIODIK
        'tinggi_badan','berat_badan','lingkar_kepala','jarak_rumah',
        'waktu_tempuh','jumlah_saudara',

        // PERKEMBANGAN SISWA → PAUD/TK
        'pernah_paud_tk','nama_tk_sd','alamat_tk_sd','lama_ditunggu_tk',
        'lama_belajar_tk','hobi','cita_cita','pindah_domisili',

        // PRESTASI
        'jenis_prestasi','tingkat_prestasi','nama_prestasi','tahun_prestasi',
        'penyelenggara','peringkat',

        // BEASISWA
        'jenis_beasiswa','keterangan_beasiswa','tahun_mulai_beasiswa',
        'tahun_selesai_beasiswa',

        // KEMAMPUAN MEMBACA
        'kemampuan_membaca_latin','kemampuan_membaca_arab',

        // KEBIASAAN & KARAKTER
        'makanan_disukai','makanan_tidak_disukai','kebiasaan_belajar',
        'kebiasaan_tidur_siang','tidur_dengan','bak_bab_dibantu_oleh',
        'kemandirian_mandi_makan_pakaian','sifat_menonjol','kebiasaan_makan',

        // PEMBAYARAN
        'nama_pengirim','tanggal_pembayaran','jumlah_pembayaran','bukti_pembayaran'
    ];

    protected $returnType = 'array';
}
