<?php

namespace App\Models;

use CodeIgniter\Model;

class Data_pengajuan extends Model
{
    protected $table      = 'pengajuan';
    protected $primaryKey = 'id_pengajuan';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_user', 'id_siswa',
        'nama_ortu', 'umur_ortu', 'pekerjaan', 'alamat_kantor', 'telepon',
        'nama_lengkap_siswa', 'nama_panggilan_siswa', 'tempat_tanggal_lahir',
        'kelas_dituju', 'kelas_keterangan',
        'status_pengajuan', 'tanggal_pengajuan'
    ];
}
