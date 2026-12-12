<?php
namespace Database\Seeders;
use App\Models\{Agenda, User};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name'=>'Laisshalwa Azzahra','username'=>'admin','password'=>'admin123']);
        $d = [
            ['Seminar Nasional Teknologi Informasi','2026-12-20','Aula Gedung A, Universitas Pamulang','Fakultas Ilmu Komputer','Seminar tentang tren teknologi informasi terkini.'],
            ['Workshop Laravel untuk Pemula','2026-12-27','Lab Komputer 3, Kampus Viktor','Himpunan Mahasiswa SI','Belajar membangun aplikasi web dengan Laravel.'],
            ['Bakti Sosial Mahasiswa','2027-01-10','Desa Setu, Tangerang Selatan','BEM Fakultas','Kegiatan pengabdian masyarakat.'],
            ['Pameran Karya Mahasiswa','2027-01-18','Lobby Gedung Rektorat','Prodi Sistem Informasi','Pameran proyek akhir mahasiswa.'],
        ];
        foreach ($d as $x) Agenda::create(['nama_kegiatan'=>$x[0],'tanggal_kegiatan'=>$x[1],'lokasi'=>$x[2],'penyelenggara'=>$x[3],'deskripsi'=>$x[4]]);
    }
}
