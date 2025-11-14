<?php 
namespace App\Controllers;

// Panggil semua Model yang akan kita gunakan
use App\Models\ProfilModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\KeahlianModel;
use App\Models\PrestasiModel; // <-- PERBAIKAN: TAMBAHKAN BARIS INI

class Home extends BaseController
{
    public function index()
    {
        $profilModel   = new ProfilModel();
        $keahlianModel = new KeahlianModel(); // <-- TAMBAHKAN INI

        $data = [
            'profil'        => $profilModel->find(1),
            'keahlian_utama' => $keahlianModel->where('is_utama', 1)->findAll(3), // <-- TAMBAHKAN INI (ambil 3)
            'activePage'    => 'home' // Variabel untuk header
        ];

        return view('v_home', $data);
    }

    public function about()
    {
        $profilModel = new ProfilModel();

        $data = [
            'profil'     => $profilModel->find(1),
            'activePage' => 'about' // Variabel untuk header
        ];

        return view('v_about', $data);
    }

    public function resume()
    {
        // Panggil semua model yang dibutuhkan
        $pendidikanModel = new PendidikanModel();
        $pengalamanModel = new PengalamanModel();
        $keahlianModel   = new KeahlianModel();
        $prestasiModel   = new PrestasiModel(); // Baris ini sekarang akan Bekerja
        $profilModel     = new ProfilModel();

        $data = [
            'pendidikan' => $pendidikanModel->orderBy('tahun_selesai', 'DESC')->findAll(),
            'pengalaman' => $pengalamanModel->orderBy('tanggal_selesai', 'DESC')->findAll(),
            'keahlian'   => $keahlianModel->findAll(),
            'prestasi'   => $prestasiModel->orderBy('tahun', 'DESC')->findAll(),
            'profil'     => $profilModel->find(1), // Pastikan $profil ada untuk header/footer
            'activePage' => 'resume' // Variabel untuk header
        ];

        return view('v_resume', $data);
    }

    public function contact()
    {
        $profilModel = new ProfilModel();

        $data = [
            'profil'     => $profilModel->find(1),
            'activePage' => 'contact' // Variabel untuk header
        ];

        return view('v_contact', $data);
    }
}