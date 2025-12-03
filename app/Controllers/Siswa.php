<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\Data_siswa;
use App\Models\Data_pengajuan;
use App\Models\Data_orangtua;
use App\Models\Data_periodik;
use App\Models\Data_perkembangan;

class Siswa extends Controller
{

    protected $dataSiswa;
    protected $dataPengajuan;
    protected $dataOrangTua;
    protected $dataPeriodik;
    protected $dataPerkembangan;
    
    public function __construct()
    {
        $this->dataSiswa = new Data_siswa();
        $this->dataPengajuan = new Data_pengajuan();
        $this->dataOrangTua = new Data_orangtua();
        $this->dataPeriodik = new Data_periodik();
        $this->dataPerkembangan = new Data_perkembangan();
        helper(['form', 'url']);
    }

    public function dashboard()
    {
        $idUser = session()->get('id');
        
        $data = [
            'title' => 'Dashboard Siswa',
            'siswa' => $this->dataSiswa->where('id_user', $idUser)->first(),
            'pengajuan' => $this->dataPengajuan->where('id_user', $idUser)->first()
        ];
        
        return view('siswa/dashboard', $data);
    }

    public function pendaftaran()
    {
        $idUser = session()->get('id');
        $siswa = $this->dataSiswa->where('id_user', $idUser)->first();
        
        $data = [
            'title' => 'Form Pendaftaran',
            'siswa' => $siswa,
            'validation' => \Config\Services::validation()
        ];
        
        return view('siswa/pendaftaran', $data);
    }

    public function savePendaftaran()
    {
        $idUser = session()->get('id');
        
        // Validasi data siswa
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[150]',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
            'nisn' => 'required|max_length[20]',
            'nik' => 'required|max_length[20]',
            'tempat_lahir' => 'required|max_length[100]',
            'tanggal_lahir' => 'required|valid_date',
            'file_kk' => 'uploaded[file_kk]|max_size[file_kk,2048]|ext_in[file_kk,jpg,jpeg,png,pdf]',
            'file_akta' => 'uploaded[file_akta]|max_size[file_akta,2048]|ext_in[file_akta,jpg,jpeg,png,pdf]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Upload files
        $fileKK = $this->request->getFile('file_kk');
        $fileAkta = $this->request->getFile('file_akta');
        
        $namaFileKK = $fileKK->getRandomName();
        $namaFileAkta = $fileAkta->getRandomName();
        
        $fileKK->move('uploads/kk', $namaFileKK);
        $fileAkta->move('uploads/akta', $namaFileAkta);

        // Simpan data siswa
        $dataSiswa = [
            'id_user' => $idUser,
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'nama_panggilan' => $this->request->getPost('nama_panggilan'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'nisn' => $this->request->getPost('nisn'),
            'npsn_asal' => $this->request->getPost('npsn_asal'),
            'no_kk' => $this->request->getPost('no_kk'),
            'file_kk' => $namaFileKK,
            'nik' => $this->request->getPost('nik'),
            'no_reg_akta' => $this->request->getPost('no_reg_akta'),
            'file_akta' => $namaFileAkta,
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'anak_ke' => $this->request->getPost('anak_ke'),
            'jumlah_saudara' => $this->request->getPost('jumlah_saudara'),
            'agama' => $this->request->getPost('agama'),
            'alamat_jalan' => $this->request->getPost('alamat_jalan'),
            'rt' => $this->request->getPost('rt'),
            'rw' => $this->request->getPost('rw'),
            'kelurahan' => $this->request->getPost('kelurahan'),
            'kecamatan' => $this->request->getPost('kecamatan'),
            'kode_pos' => $this->request->getPost('kode_pos'),
            'no_hp' => $this->request->getPost('no_hp')
        ];

        $this->dataSiswa->insert($dataSiswa);
        $idSiswa = $this->dataSiswa->getInsertID();

        // Simpan data orang tua
        $dataOrangTua = [
            'id_siswa' => $idSiswa,
            'nama_ayah' => $this->request->getPost('nama_ayah'),
            'nik_ayah' => $this->request->getPost('nik_ayah'),
            'pekerjaan_ayah' => $this->request->getPost('pekerjaan_ayah'),
            'nama_ibu' => $this->request->getPost('nama_ibu'),
            'nik_ibu' => $this->request->getPost('nik_ibu'),
            'pekerjaan_ibu' => $this->request->getPost('pekerjaan_ibu')
        ];
        
        $this->dataOrangTua->insert($dataOrangTua);

        // Buat pengajuan
        $dataPengajuan = [
            'id_user' => $idUser,
            'id_siswa' => $idSiswa,
            'nama_ortu' => $this->request->getPost('nama_ayah'),
            'nama_lengkap_siswa' => $this->request->getPost('nama_lengkap'),
            'kelas_dituju' => $this->request->getPost('kelas_dituju'),
            'status_pengajuan' => 'Proses'
        ];
        
        $this->dataPengajuan->insert($dataPengajuan);

        return redirect()->to('/siswa/status')->with('success', 'Pendaftaran berhasil disimpan!');
    }

    public function status()
    {
        $idUser = session()->get('id');
        $pengajuan = $this->dataPengajuan
            ->select('pengajuan.*, siswa.nama_lengkap, siswa.nisn')
            ->join('siswa', 'siswa.id_siswa = pengajuan.id_siswa')
            ->where('pengajuan.id_user', $idUser)
            ->first();
        
        $data = [
            'title' => 'Status Pendaftaran',
            'pengajuan' => $pengajuan
        ];
        
        return view('siswa/status', $data);
    }

    public function pengumuman()
    {
        $idUser = session()->get('id');
        $pengajuan = $this->dataPengajuan->where('id_user', $idUser)->first();
        
        $data = [
            'title' => 'Pengumuman',
            'pengajuan' => $pengajuan
        ];
        
        return view('siswa/pengumuman', $data);
    }

    public function editProfile()
    {
        $idUser = session()->get('id');
        $siswa = $this->dataSiswa->where('id_user', $idUser)->first();
        
        $data = [
            'title' => 'Edit Profil',
            'siswa' => $siswa
        ];
        
        return view('siswa/edit_profile', $data);
    }
}
    

