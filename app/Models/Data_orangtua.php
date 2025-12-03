<?php

namespace App\Models;

use CodeIgniter\Model;

class Data_orangtua extends Model
{
    protected $table      = 'orang_tua';
    protected $primaryKey = 'id_orang_tua';
    protected $returnType = 'array';

    protected $allowedFields = [

        'id_siswa',

        // AYAH
        'nama_ayah','nik_ayah','tempat_lahir_ayah','tanggal_lahir_ayah',
        'alamat_ayah','pendidikan_ayah','pekerjaan_ayah',
        'penghasilan_ayah','berkebutuhan_khusus_ayah',

        // IBU
        'nama_ibu','nik_ibu','tempat_lahir_ibu','tanggal_lahir_ibu',
        'alamat_ibu','pendidikan_ibu','pekerjaan_ibu',
        'penghasilan_ibu','berkebutuhan_khusus_ibu'
    ];
}
