<?php

namespace App\Controllers;
// load models
use App\Models\M_Admin;
use App\Models\M_Buku;
use App\Models\M_Kategori;
use App\Models\M_Rak;
use App\Models\M_Peminjaman;
use App\Models\M_Anggota;

use chillerlan\QRCode\QRCode;

class Admin extends BaseController
{
    protected $model;
    protected $M_Anggota;
    protected $anggotaModel;


    public function __construct()
    {
        $this->anggotaModel = new M_Anggota();

    }
    public function login()
    {
        return view('Backend/Login/login');
    }
    public function dashboard()
    {
        if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
            session()->setFlashdata('error','silakan login terlebih dahulu!');
            ?>
            <script>
                document.location = "<?= base_url('admin/login-admin') ?>";
            </script>
            <?php
        }
        else{
            echo view('Backend/Template/header');
            echo view('Backend/Template/sidebar');
            echo view('Backend/Login/dashboard_admin');
            echo view('Backend/Template/footer');
        }
    }
    
    public function autentikasi(){
    $modelAdmin = new M_Admin(); 
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    // Ambil data user
    $cekUser = $modelAdmin->getDataAdmin(['username_admin' => $username, 'is_delete_admin' => '0']);
    
    if ($cekUser->getNumRows() > 0){
        $dataUser = $cekUser->getRowArray();
        
        // Membandingkan input password dengan Hash ($2y$10...) di database
        if (password_verify($password, $dataUser['password_admin'])) {
            
            // Set Session
            $dataSession = [
                'ses_id'    => $dataUser['id_admin'],
                'ses_user'  => $dataUser['nama_admin'],
                'ses_level' => $dataUser['akses_level']
            ];
            session()->set($dataSession);
            
            session()->setFlashdata('success','Login Berhasil!');
            // SESUAIKAN dengan Routes.php: /admin/dashboard-admin
            return redirect()->to(base_url('admin/dashboard-admin')); 
            
        } else {
            session()->setFlashdata('error', 'Password Salah!');
            return redirect()->back();
        }
    } else {
        session()->setFlashdata('error', 'Username Tidak Ditemukan!');
        return redirect()->back();
    }
}
    public function logout(){
        session()->remove('ses_id');
        session()->remove('ses_user');
        session()->remove('ses_level');
        session()->setFlashdata('info','Anda telah keluar dari sistem!');
        ?>
        <script>
            document.location = "<?= base_url('/admin/login-admin');?>";
        </script>
        <?php
        
    }
    // 1. Fungsi untuk menampilkan halaman form input
    public function master_data_admin()
{
    $modelAdmin = new M_Admin;
    $data = [
        'title' => 'Master Data Admin',
        'data_admin' => $modelAdmin->getDataAdmin()->getResultArray()
    ];
    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar');
    echo view('Backend/MasterAdmin/master-data-admin', $data);
    echo view('Backend/Template/footer');
}

public function input_admin()
{
    $data = ['title' => 'Input Admin'];
    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar');
    echo view('Backend/MasterAdmin/input-admin');
    echo view('Backend/Template/footer');
}

public function simpan_admin()
{
    $modelAdmin = new M_Admin;

    // Generate ID admin baru
    $query = $modelAdmin->autoNumber()->getRowArray();
    if ($query) {
        $lastId = $query['id_admin'];
        $newId = 'ADM' . str_pad((int)substr($lastId, 3) + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $newId = 'ADM001';
    }

    $dataSimpan = [
        'id_admin' => $newId,
        'nama_admin' => $this->request->getPost('nama_admin'),
        'username_admin' => $this->request->getPost('username_admin'),
        'password_admin' => password_hash($this->request->getPost('password_admin'), PASSWORD_BCRYPT),
        'akses_level' => $this->request->getPost('akses_level'),
        'is_delete_admin' => '0',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];

    $modelAdmin->insertDataAdmin($dataSimpan);
    session()->setFlashdata('success', 'Data Admin berhasil ditambahkan!');
    return redirect()->to('/admin/master-data-admin');
}

public function edit_admin($id)
{
    $modelAdmin = new M_Admin;
    $dataAdmin = $modelAdmin->getDataAdmin(['id_admin' => $id])->getRowArray();

    if (!$dataAdmin) {
        session()->setFlashdata('error', 'Data admin tidak ditemukan!');
        return redirect()->to('/admin/master-data-admin');
    }

    $data = ['title' => 'Edit Admin', 'data_admin' => $dataAdmin];
    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar');
    echo view('Backend/MasterAdmin/edit-admin', $data);
    echo view('Backend/Template/footer');
}

public function update_admin()
{
    $modelAdmin = new M_Admin;
    $idAdmin = $this->request->getPost('id_admin');

    $dataUpdate = [
        'nama_admin' => $this->request->getPost('nama_admin'),
        'username_admin' => $this->request->getPost('username_admin'),
        'akses_level' => $this->request->getPost('akses_level'),
        'updated_at' => date('Y-m-d H:i:s')
    ];

    $password = $this->request->getPost('password_admin');
    if (!empty($password)) {
        $dataUpdate['password_admin'] = password_hash($password, PASSWORD_BCRYPT);
    }

    $modelAdmin->updateDataAdmin($dataUpdate, ['id_admin' => $idAdmin]);
    session()->setFlashdata('success', 'Data Admin berhasil diperbarui!');
    return redirect()->to('/admin/master-data-admin');
}

public function hapus_admin($id)
{
    $modelAdmin = new M_Admin;
    // Soft delete: ubah is_delete_admin menjadi 1
    $modelAdmin->updateDataAdmin(['is_delete_admin' => '1'], ['id_admin' => $id]);
    session()->setFlashdata('success', 'Data Admin berhasil dihapus!');
    return redirect()->to('/admin/master-data-admin');
}

    public function master_data_buku()
{
    $modelBuku = new M_Buku;
    $data = [
        'title' => 'Master Data Buku',
        'data_buku' => $modelBuku->getDataBuku()->getResultArray()
    ];
    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar');
    echo view('Backend/MasterBuku/master-data-buku', $data);
    echo view('Backend/Template/footer');
}

public function input_buku()
{
    $modelKategori = new M_Kategori;
    $modelRak = new M_Rak;
    $data = [
        'title' => 'Input Buku',
        'data_kategori' => $modelKategori->getDataKategori()->getResultArray(),
        'data_rak' => $modelRak->getDataRak()->getResultArray()
    ];
    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar');
    echo view('Backend/MasterBuku/input-buku', $data);
    echo view('Backend/Template/footer');
}

public function simpan_buku()
{
    $modelBuku = new M_Buku;

    // Auto number ID
    $query = $modelBuku->autoNumber()->getRowArray();
    if ($query) {
        $lastId = $query['id_buku'];
        $newId = 'BKU' . str_pad((int)substr($lastId, 3) + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $newId = 'BKU001';
    }

    $judulBuku = $this->request->getPost('judul_buku');
    $pengarang = $this->request->getPost('pengarang');
    $penerbit = $this->request->getPost('penerbit');
    $tahun = $this->request->getPost('tahun');
    $jumlahEksemplar = $this->request->getPost('jumlah_eksemplar');
    $kategoriBuku = $this->request->getPost('id_kategori');
    $keterangan = $this->request->getPost('keterangan');
    $rak = $this->request->getPost('id_rak');

    // Validasi cover_buku
    if (!$this->validate([
        'cover_buku' => 'uploaded[cover_buku]|max_size[cover_buku,1024]|ext_in[cover_buku,jpg,jpeg,png]',
        'e_book' => 'uploaded[e_book]|max_size[e_book,10240]|ext_in[e_book,pdf]',
    ])) {
        session()->setFlashdata('error', 'Format file tidak sesuai! Cover: jpg/png max 1MB, E-Book: pdf max 10MB');
        return redirect()->to('/admin/input-buku')->withInput();
    }

    // Upload cover
    $fileCover = $this->request->getFile('cover_buku');
    $namaCover = 'Cover-Buku-' . date('ymdHis') . '.' . $fileCover->getExtension();
    $fileCover->move('Assets/CoverBuku', $namaCover);

    // Upload e-book
    $fileEbook = $this->request->getFile('e_book');
    $namaEbook = 'E-Book-' . date('ymdHis') . '.' . $fileEbook->getExtension();
    $fileEbook->move('Assets/E-Book', $namaEbook);

    $dataSimpan = [
        'id_buku' => $newId,
        'judul_buku' => $judulBuku,
        'pengarang' => $pengarang,
        'penerbit' => $penerbit,
        'tahun' => $tahun,
        'jumlah_eksemplar' => $jumlahEksemplar,
        'id_kategori' => $kategoriBuku,
        'keterangan' => $keterangan,
        'id_rak' => $rak,
        'cover_buku' => $namaCover,
        'e_book' => $namaEbook,
        'is_delete_buku' => '0',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];

    $modelBuku->insertDataBuku($dataSimpan);
    session()->setFlashdata('success', 'Data Buku berhasil ditambahkan!');
    return redirect()->to('/admin/master-data-buku');
}

public function edit_buku($id)
{
    $modelBuku = new M_Buku;
    $dataBuku = $modelBuku->getDataBuku(['id_buku' => $id])->getRowArray();

    if (!$dataBuku) {
        session()->setFlashdata('error', 'Data buku tidak ditemukan!');
        return redirect()->to('/admin/master-data-buku');
    }

    $modelKategori = new M_Kategori;
    $modelRak = new M_Rak;
    $data = [
        'title' => 'Edit Buku',
        'data_buku' => $dataBuku,
        'data_kategori' => $modelKategori->getDataKategori()->getResultArray(),
        'data_rak' => $modelRak->getDataRak()->getResultArray()
    ];
    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar');
    echo view('Backend/MasterBuku/edit-buku', $data);
    echo view('Backend/Template/footer');
}

public function update_buku()
{
    $modelBuku = new M_Buku;
    $idBuku = $this->request->getPost('id_buku');

    $dataUpdate = [
        'judul_buku' => $this->request->getPost('judul_buku'),
        'pengarang' => $this->request->getPost('pengarang'),
        'penerbit' => $this->request->getPost('penerbit'),
        'tahun' => $this->request->getPost('tahun'),
        'jumlah_eksemplar' => $this->request->getPost('jumlah_eksemplar'),
        'id_kategori' => $this->request->getPost('id_kategori'),
        'keterangan' => $this->request->getPost('keterangan'),
        'id_rak' => $this->request->getPost('id_rak'),
        'updated_at' => date('Y-m-d H:i:s')
    ];

    // Jika cover diganti
    $fileCover = $this->request->getFile('cover_buku');
    if ($fileCover && $fileCover->isValid() && !$fileCover->hasMoved()) {
        // Validasi
        if (!$this->validate([
            'cover_buku' => 'max_size[cover_buku,1024]|ext_in[cover_buku,jpg,jpeg,png]',
        ])) {
            session()->setFlashdata('error', 'Cover tidak valid! (jpg/png max 1MB)');
            return redirect()->to('/admin/edit-buku/' . $idBuku)->withInput();
        }
        // Hapus file lama
        $oldCover = $this->request->getPost('old_cover');
        if ($oldCover && file_exists('Assets/CoverBuku/' . $oldCover)) {
            unlink('Assets/CoverBuku/' . $oldCover);
        }
        $namaCover = 'Cover-Buku-' . date('ymdHis') . '.' . $fileCover->getExtension();
        $fileCover->move('Assets/CoverBuku', $namaCover);
        $dataUpdate['cover_buku'] = $namaCover;
    }

    // Jika e-book diganti
    $fileEbook = $this->request->getFile('e_book');
    if ($fileEbook && $fileEbook->isValid() && !$fileEbook->hasMoved()) {
        if (!$this->validate([
            'e_book' => 'max_size[e_book,10240]|ext_in[e_book,pdf]',
        ])) {
            session()->setFlashdata('error', 'E-Book tidak valid! (pdf max 10MB)');
            return redirect()->to('/admin/edit-buku/' . $idBuku)->withInput();
        }
        $oldEbook = $this->request->getPost('old_e_book');
        if ($oldEbook && file_exists('Assets/E-Book/' . $oldEbook)) {
            unlink('Assets/E-Book/' . $oldEbook);
        }
        $namaEbook = 'E-Book-' . date('ymdHis') . '.' . $fileEbook->getExtension();
        $fileEbook->move('Assets/E-Book', $namaEbook);
        $dataUpdate['e_book'] = $namaEbook;
    }

    $modelBuku->updateDataBuku($dataUpdate, ['id_buku' => $idBuku]);
    session()->setFlashdata('success', 'Data Buku berhasil diperbarui!');
    return redirect()->to('/admin/master-data-buku');
}

public function hapus_buku($id)
{
    $modelBuku = new M_Buku;
    // Soft delete, tapi hapus file juga
    $buku = $modelBuku->getDataBuku(['id_buku' => $id])->getRowArray();
    if ($buku) {
        if ($buku['cover_buku'] && file_exists('Assets/CoverBuku/' . $buku['cover_buku'])) {
            unlink('Assets/CoverBuku/' . $buku['cover_buku']);
        }
        if ($buku['e_book'] && file_exists('Assets/E-Book/' . $buku['e_book'])) {
            unlink('Assets/E-Book/' . $buku['e_book']);
        }
        $modelBuku->updateDataBuku(['is_delete_buku' => '1'], ['id_buku' => $id]);
    }
    session()->setFlashdata('success', 'Data Buku berhasil dihapus!');
    return redirect()->to('/admin/master-data-buku');
}

    public function peminjaman_step1()
{
    $data = ['title' => 'Transaksi Peminjaman - Step 1'];
    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar');
    echo view('Backend/Transaksi/peminjaman-step1');
    echo view('Backend/Template/footer');
}

public function proses_peminjaman_step1()
{
    $idAnggota = $this->request->getPost('id_anggota');
    $modelAnggota = new M_Anggota;
    $anggota = $modelAnggota->getDataAnggota(['id_anggota' => $idAnggota])->getRowArray();

    if (!$anggota) {
        session()->setFlashdata('error', 'ID Anggota tidak ditemukan!');
        return redirect()->to('/admin/peminjaman-step1');
    }

    // Cek apakah ada peminjaman berjalan
    $modelPeminjaman = new M_Peminjaman;
    $cek = $modelPeminjaman->getDataPeminjaman([
        'id_anggota' => $idAnggota,
        'status_transaksi' => 'Berjalan'
    ])->getRowArray();

    if ($cek) {
        session()->setFlashdata('error', 'Anggota masih memiliki peminjaman yang belum selesai!');
        return redirect()->to('/admin/peminjaman-step1');
    }

    // Simpan id anggota di session
    session()->set('idAgt', $idAnggota);
    return redirect()->to('/admin/peminjaman-step2');
}
    public function peminjaman_step2()
{
    if (!session()->has('idAgt')) {
        return redirect()->to('/admin/peminjaman-step1');
    }

    $modelPeminjaman = new M_Peminjaman;
    $modelBuku = new M_Buku;

    $data = [
        'title' => 'Transaksi Peminjaman - Step 2',
        'dataTemp' => $modelPeminjaman->getDataTemp(['id_anggota' => session()->get('idAgt')])->getResultArray(),
        'dataBuku' => $modelBuku->getDataBuku()->getResultArray(),
        'jumlahTemp' => count($modelPeminjaman->getDataTemp(['id_anggota' => session()->get('idAgt')])->getResultArray())
    ];

    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar');
    echo view('Backend/Transaksi/peminjaman-step2', $data);
    echo view('Backend/Template/footer');
}

    public function simpan_temp_pinjam($idBukuHash)
{
    $idBuku = ''; // decode
    $modelBuku = new M_Buku;
    $allBuku = $modelBuku->getDataBuku()->getResultArray();
    foreach ($allBuku as $buku) {
        if (sha1($buku['id_buku']) === $idBukuHash) {
            $idBuku = $buku['id_buku'];
            break;
        }
    }
    if (!$idBuku) {
        session()->setFlashdata('error', 'Buku tidak valid.');
        return redirect()->to('/admin/peminjaman-step2');
    }

    // Cek stok
    $buku = $modelBuku->getDataBuku(['id_buku' => $idBuku])->getRowArray();
    if ($buku['jumlah_eksemplar'] <= 0) {
        session()->setFlashdata('error', 'Stok buku habis.');
        return redirect()->to('/admin/peminjaman-step2');
    }

    // Cek apakah sudah ada di keranjang
    $modelPeminjaman = new M_Peminjaman;
    $cek = $modelPeminjaman->getDataTemp([
        'id_anggota' => session()->get('idAgt'),
        'id_buku' => $idBuku
    ])->getRowArray();
    if ($cek) {
        session()->setFlashdata('error', 'Buku sudah ada di keranjang.');
        return redirect()->to('/admin/peminjaman-step2');
    }

    // Simpan ke keranjang + kurangi stok
    $modelPeminjaman->saveDataTemp([
        'id_anggota' => session()->get('idAgt'),
        'id_buku' => $idBuku
    ]);
    $modelBuku->updateDataBuku(['jumlah_eksemplar' => $buku['jumlah_eksemplar'] - 1], ['id_buku' => $idBuku]);

    return redirect()->to('/admin/peminjaman-step2');
}
    public function hapus_temp($idBukuHash)
{
    $idBuku = '';
    $modelBuku = new M_Buku;
    $allBuku = $modelBuku->getDataBuku()->getResultArray();
    foreach ($allBuku as $buku) {
        if (sha1($buku['id_buku']) === $idBukuHash) {
            $idBuku = $buku['id_buku'];
            break;
        }
    }
    if (!$idBuku) {
        session()->setFlashdata('error', 'Data tidak valid.');
        return redirect()->to('/admin/peminjaman-step2');
    }

    $modelPeminjaman = new M_Peminjaman;
    // Kembalikan stok
    $buku = $modelBuku->getDataBuku(['id_buku' => $idBuku])->getRowArray();
    $modelBuku->updateDataBuku(['jumlah_eksemplar' => $buku['jumlah_eksemplar'] + 1], ['id_buku' => $idBuku]);

    $modelPeminjaman->hapusDataTemp(['id_anggota' => session()->get('idAgt'), 'id_buku' => $idBuku]);
    return redirect()->to('/admin/peminjaman-step2');
}

    public function simpan_transaksi_peminjaman()
{
    $modelPeminjaman = new M_Peminjaman;
    $modelBuku = new M_Buku;

    $idAnggota = session()->get('idAgt');
    $dataTemp = $modelPeminjaman->getDataTemp(['id_anggota' => $idAnggota])->getResultArray();

    if (count($dataTemp) == 0) {
        session()->setFlashdata('error', 'Keranjang masih kosong!');
        return redirect()->to('/admin/peminjaman-step2');
    }

    // Generate nomor peminjaman
    $last = $modelPeminjaman->getDataPeminjaman()->getRowArray();
    $noBaru = 'PJM' . date('ymd') . str_pad(
        ($last ? (int)substr($last['no_peminjaman'], -4) + 1 : 1),
        4,
        '0',
        STR_PAD_LEFT
    );

    $jumlahPinjam = count($dataTemp);
    $tglKembali = date('Y-m-d', strtotime('+7 days'));

    // ============ QR Code dengan chillerlan ============
    $qrCode = new QRCode;
    $filePath = FCPATH . 'Assets/qr_code/' . $noBaru . '.png';
    $qrCode->render($noBaru, $filePath);
    $qrName = $noBaru . '.png';
// =================================================
    $modelPeminjaman->saveDataPeminjaman([
        'no_peminjaman' => $noBaru,
        'id_anggota' => $idAnggota,
        'tgl_pinjam' => date('Y-m-d'),
        'total_pinjam' => $jumlahPinjam,
        'id_admin' => session()->get('ses_id'), // sesuaikan dengan session login
        'status_transaksi' => 'Berjalan',
        'status_ambil_buku' => 'Sudah Diambil',
        'qr_code' => $qrName
    ]);

    // Simpan detail dan hapus keranjang
    foreach ($dataTemp as $item) {
        $modelPeminjaman->saveDataDetail([
            'no_peminjaman' => $noBaru,
            'id_buku' => $item['id_buku'],
            'status_pinjam' => 'Sedang Dipinjam',
            'perpanjangan' => 2,
            'tgl_kembali' => $tglKembali
        ]);
    }

    $modelPeminjaman->hapusDataTemp(['id_anggota' => $idAnggota]);
    session()->remove('idAgt');
    session()->setFlashdata('success', 'Transaksi peminjaman berhasil!');
    return redirect()->to('/admin/data-transaksi-peminjaman');
}
    public function data_transaksi_peminjaman()
{
    $modelPeminjaman = new M_Peminjaman;
    $data = [
        'title' => 'Data Transaksi Peminjaman',
        'dataPeminjaman' => $modelPeminjaman->getDataPeminjamanJoin()->getResultArray()
    ];
    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar');
    echo view('Backend/Transaksi/data-transaksi-peminjaman', $data);
    echo view('Backend/Template/footer');
}
    public function detail_transaksi_peminjaman($noPeminjaman)
{
    $modelPeminjaman = new M_Peminjaman;
    $header = $modelPeminjaman->getDataPeminjamanJoin(['no_peminjaman' => $noPeminjaman])->getRowArray();
    $detail = $modelPeminjaman->getDataDetail(['no_peminjaman' => $noPeminjaman])->getResultArray();

    $data = [
        'title' => 'Detail Transaksi',
        'header' => $header,
        'detail' => $detail
    ];
    echo view('Backend/Template/header', $data);
    echo view('Backend/Template/sidebar');
    echo view('Backend/Transaksi/detail-transaksi-peminjaman', $data);
    echo view('Backend/Template/footer');
}
    public function hapus_transaksi_peminjaman($noPeminjaman)
{
    $modelPeminjaman = new M_Peminjaman;
    $modelBuku = new M_Buku;

    // Ambil header transaksi
    $transaksi = $modelPeminjaman->getDataPeminjaman(['no_peminjaman' => $noPeminjaman])->getRowArray();

    if (!$transaksi) {
        session()->setFlashdata('error', 'Transaksi tidak ditemukan!');
        return redirect()->to('/admin/data-transaksi-peminjaman');
    }

    // Ubah status menjadi Batal
    $modelPeminjaman->updateDataPeminjaman(
        ['status_transaksi' => 'Batal'],
        ['no_peminjaman' => $noPeminjaman]
    );

    // Kembalikan stok buku
    $detail = $modelPeminjaman->getDataDetail(['no_peminjaman' => $noPeminjaman])->getResultArray();
    foreach ($detail as $d) {
        $buku = $modelBuku->getDataBuku(['id_buku' => $d['id_buku']])->getRowArray();
        if ($buku) {
            $modelBuku->updateDataBuku(
                ['jumlah_eksemplar' => $buku['jumlah_eksemplar'] + 1],
                ['id_buku' => $d['id_buku']]
            );
        }
        // Ubah status detail menjadi Sudah Dikembalikan (opsional)
        $modelPeminjaman->updateDataDetail(
            ['status_pinjam' => 'Sudah Dikembalikan'],
            ['id_detail' => $d['id_detail']]
        );
    }

    // Hapus QR Code jika ada
    if ($transaksi['qr_code'] && file_exists(FCPATH . 'Assets/qr_code/' . $transaksi['qr_code'])) {
        unlink(FCPATH . 'Assets/qr_code/' . $transaksi['qr_code']);
    }

    session()->setFlashdata('success', 'Transaksi berhasil dibatalkan.');
    return redirect()->to('/admin/data-transaksi-peminjaman');
}
    public function master_data_anggota()
    {
        $modelAnggota = new M_Anggota;
        $dataAnggota = $modelAnggota->getDataAnggota()->getResultArray();

        $data = [
            'title' => 'Master Data Anggota',
            'data_anggota' => $dataAnggota
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterAnggota/master-data-anggota', $data);
        echo view('Backend/Template/footer');
    }

    public function input_anggota()
    {
        $data = [
            'title' => 'Input Anggota'
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterAnggota/input-anggota');
        echo view('Backend/Template/footer');
    }

    public function simpan_anggota()
    {
        $modelAnggota = new M_Anggota;

        // Generate ID Anggota
        $query = $modelAnggota->autoNumber()->getRowArray();
        if ($query) {
            $lastId = $query['id_anggota'];
            $newId = substr($lastId, 3);
            $newId = (int)$newId + 1;
            $newId = 'AGT' . str_pad($newId, 3, '0', STR_PAD_LEFT);
        } else {
            $newId = 'AGT001';
        }

        $dataSimpan = [
            'id_anggota' => $newId,
            'nama_anggota' => $this->request->getPost('nama_anggota'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'no_tlp' => $this->request->getPost('no_tlp'),
            'alamat' => $this->request->getPost('alamat'),
            'email' => $this->request->getPost('email'),
            'password_anggota' => password_hash($this->request->getPost('password_anggota'), PASSWORD_BCRYPT),
            'id_delete_anggota' => '0',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $modelAnggota->insertDataAnggota($dataSimpan);
        session()->setFlashdata('success', 'Data Anggota berhasil ditambahkan!');
        return redirect()->to('/admin/master-data-anggota');
    }

    public function edit_anggota($id)
    {
        // id dari route adalah sha1, jadi kita decode dulu
        $modelAnggota = new M_Anggota;
        $dataAnggota = $modelAnggota->getDataAnggota(['id_anggota' => $id])->getRowArray();

        if (!$dataAnggota) {
            session()->setFlashdata('error', 'Data Anggota tidak ditemukan!');
            return redirect()->to('/admin/master-data-anggota');
        }

        $data = [
            'title' => 'Edit Anggota',
            'data_anggota' => $dataAnggota
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterAnggota/edit-anggota', $data);
        echo view('Backend/Template/footer');
    }

    public function update_anggota()
    {
        $modelAnggota = new M_Anggota;
        $idAnggota = $this->request->getPost('id_anggota');

        $dataUpdate = [
            'nama_anggota' => $this->request->getPost('nama_anggota'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'no_tlp' => $this->request->getPost('no_tlp'),
            'alamat' => $this->request->getPost('alamat'),
            'email' => $this->request->getPost('email'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Password hanya diupdate jika diisi
        $password = $this->request->getPost('password_anggota');
        if (!empty($password)) {
            $dataUpdate['password_anggota'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $modelAnggota->updateDataAnggota($dataUpdate, ['id_anggota' => $idAnggota]);
        session()->setFlashdata('success', 'Data Anggota berhasil diperbarui!');
        return redirect()->to('/admin/master-data-anggota');
    }

    public function hapus_anggota($id)
    {
        $modelAnggota = new M_Anggota;
        $modelAnggota->updateDataAnggota(['id_delete_anggota' => '1'], ['id_anggota' => $id]);
        session()->setFlashdata('success', 'Data Anggota berhasil dihapus!');
        return redirect()->to('/admin/master-data-anggota');
    }

    public function master_data_rak()
    {
        $modelRak = new M_Rak;
        $dataRak = $modelRak->getDataRak()->getResultArray();

        $data = [
            'title' => 'Master Data Rak',
            'data_rak' => $dataRak
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterRak/master-data-rak', $data);
        echo view('Backend/Template/footer');
    }

    public function input_rak()
    {
        $data = ['title' => 'Input Rak'];
        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterRak/input-rak');
        echo view('Backend/Template/footer');
    }

    public function simpan_rak()
    {
        $modelRak = new M_Rak;

        $query = $modelRak->autoNumber()->getRowArray();
        if ($query) {
            $lastId = $query['id_rak'];
            $lastNum = (int) substr($lastId, 3);
            $newId = 'RAK' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newId = 'RAK001';
        }

        $dataSimpan = [
            'id_rak' => $newId,
            'nama_rak' => $this->request->getPost('nama_rak'),
            'is_delete_rak' => '0',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $modelRak->insertDataRak($dataSimpan);
        session()->setFlashdata('success', 'Data Rak berhasil ditambahkan!');
        return redirect()->to('/admin/master-data-rak');
    }

    public function edit_rak($id)
    {
        $modelRak = new M_Rak;
        $dataRak = $modelRak->getDataRak(['id_rak' => $id])->getRowArray();

        if (!$dataRak) {
            session()->setFlashdata('error', 'Data Rak tidak ditemukan!');
            return redirect()->to('/admin/master-data-rak');
        }

        $data = [
            'title' => 'Edit Rak',
            'data_rak' => $dataRak
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterRak/edit-rak', $data);
        echo view('Backend/Template/footer');
    }

    public function update_rak()
    {
        $modelRak = new M_Rak;
        $idRak = $this->request->getPost('id_rak');

        $dataUpdate = [
            'nama_rak' => $this->request->getPost('nama_rak'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $modelRak->updateDataRak($dataUpdate, ['id_rak' => $idRak]);
        session()->setFlashdata('success', 'Data Rak berhasil diperbarui!');
        return redirect()->to('/admin/master-data-rak');
    }

    public function hapus_rak($id)
    {
        $modelRak = new M_Rak;
        $modelRak->updateDataRak(['is_delete_rak' => '1'], ['id_rak' => $id]);
        session()->setFlashdata('success', 'Data Rak berhasil dihapus!');
        return redirect()->to('/admin/master-data-rak');
    }

    public function master_data_kategori()
    {
        $modelKategori = new M_Kategori;
        $dataKategori = $modelKategori->getDataKategori()->getResultArray();

        $data = [
            'title' => 'Master Data Kategori',
            'data_kategori' => $dataKategori
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterKategori/master-data-kategori', $data);
        echo view('Backend/Template/footer');
    }

    public function input_kategori()
    {
        $data = ['title' => 'Input Kategori'];
        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterKategori/input-kategori');
        echo view('Backend/Template/footer');
    }

    public function simpan_kategori()
    {
        $modelKategori = new M_Kategori;

        $query = $modelKategori->autoNumber()->getRowArray();
        if ($query) {
            $lastId = $query['id_kategori'];
            // id_kategori di SQL adalah varchar(6), mungkin formatnya KAT001
            $lastNum = (int) substr($lastId, 3);
            $newId = 'KAT' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newId = 'KAT001';
        }

        $dataSimpan = [
            'id_kategori' => $newId,
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'is_delete_kategori' => '0',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $modelKategori->insertDataKategori($dataSimpan);
        session()->setFlashdata('success', 'Data Kategori berhasil ditambahkan!');
        return redirect()->to('/admin/master-data-kategori');
    }

    public function edit_kategori($id)
    {
        $modelKategori = new M_Kategori;
        $dataKategori = $modelKategori->getDataKategori(['id_kategori' => $id])->getRowArray();

        if (!$dataKategori) {
            session()->setFlashdata('error', 'Data Kategori tidak ditemukan!');
            return redirect()->to('/admin/master-data-kategori');
        }

        $data = [
            'title' => 'Edit Kategori',
            'data_kategori' => $dataKategori
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterKategori/edit-kategori', $data);
        echo view('Backend/Template/footer');
    }

    public function update_kategori()
    {
        $modelKategori = new M_Kategori;
        $idKategori = $this->request->getPost('id_kategori');

        $dataUpdate = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $modelKategori->updateDataKategori($dataUpdate, ['id_kategori' => $idKategori]);
        session()->setFlashdata('success', 'Data Kategori berhasil diperbarui!');
        return redirect()->to('/admin/master-data-kategori');
    }

    public function hapus_kategori($id)
    {
        $modelKategori = new M_Kategori;
        $modelKategori->updateDataKategori(['is_delete_kategori' => '1'], ['id_kategori' => $id]);
        session()->setFlashdata('success', 'Data Kategori berhasil dihapus!');
        return redirect()->to('/admin/master-data-kategori');
    }
    }