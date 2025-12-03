<?php

namespace App\Models;

use CodeIgniter\Model;

class Data_siswa extends Model
{
    protected $table      = 'siswa';
    protected $primaryKey = 'id_siswa';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_user',
        'nama_lengkap', 'nama_panggilan', 'jenis_kelamin', 'nisn', 'npsn_asal',
        'no_kk', 'file_kk',
        'nik',
        'no_reg_akta', 'file_akta',
        'tempat_lahir', 'tanggal_lahir',
        'anak_ke', 'jumlah_saudara',
        'agama', 'berkebutuhan_khusus',
        'alamat_jalan', 'rt', 'rw', 'dusun', 'kelurahan', 'kecamatan', 'kode_pos',
        'tempat_tinggal', 'moda_transportasi',
        'no_telp', 'no_hp',
        'penyakit_pernah_diderita', 'no_kps_kks_kip'
    ];
}
