<?php

namespace App\Models;

use CodeIgniter\Model;

class Data_perkembangan extends Model
{
    protected $table      = 'perkembangan_siswa';
    protected $primaryKey = 'id_perkembangan';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_siswa',

        'pernah_paud_tk','nama_tk_sd','alamat_tk_sd','hobi','cita_cita',

        'jenis_prestasi','tingkat_prestasi','nama_prestasi','tahun_prestasi',
        'penyelenggara','peringkat',

        'jenis_beasiswa','keterangan_beasiswa','tahun_mulai_beasiswa',
        'tahun_selesai_beasiswa',

        'pindah_domisili','lama_ditunggu_tk',
        'kemampuan_membaca_latin','kemampuan_membaca_arab',

        'makanan_disukai','makanan_tidak_disukai','kebiasaan_belajar',
        'tidur_dengan','bak_bab_dibantu_oleh','kebiasaan_tidur_siang',
        'kemandirian_mandi_makan_pakaian','lama_belajar_tk','sifat_menonjol',
        'kebiasaan_makan'
    ];
}
