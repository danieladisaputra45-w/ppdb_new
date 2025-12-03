<?php

namespace App\Models;

use CodeIgniter\Model;

class Data_periodik extends Model
{
    protected $table      = 'data_periodik';
    protected $primaryKey = 'id_periodik';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_siswa',
        'tinggi_badan','berat_badan','lingkar_kepala',
        'jarak_rumah_sekolah','waktu_tempuh','jumlah_saudara_kandung'
    ];
}
