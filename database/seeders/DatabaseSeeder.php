<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Candidate;
use App\Models\Setting;
use App\Models\Voter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::firstOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('Admin123!')]
        );

        Setting::firstOrCreate(
            [],
            ['status_pemilihan' => 'ditutup']
        );

        $candidates = [
            [
                'nomor_urut' => 1,
                'nama' => 'Raka Pratama Putra',
                'kelas' => 'XII IPA 1',
                'foto' => 'kandidat/kandidat-1.jpg',
                'visi' => 'Mewujudkan OSIS yang aktif, kolaboratif, berintegritas, dan menjadi ruang aspirasi seluruh siswa.',
                'misi' => "1. Menghadirkan forum aspirasi siswa bulanan berbasis digital.\n2. Mendorong kolaborasi antar ekstrakurikuler di bidang akademik, seni, dan olahraga.\n3. Mengadakan program literasi teknologi dan kepemimpinan pelajar.",
            ],
            [
                'nomor_urut' => 2,
                'nama' => 'Nadia Aulia Rahma',
                'kelas' => 'XI IPS 2',
                'foto' => 'kandidat/kandidat-2.jpg',
                'visi' => 'Membangun lingkungan sekolah yang inklusif, kreatif, peduli sosial, dan berprestasi.',
                'misi' => "1. Mengoptimalkan kegiatan sosial, peduli lingkungan, dan budaya sekolah sehat.\n2. Menyelenggarakan festival kreativitas siswa dan pekan olahraga sekolah.\n3. Meningkatkan transparansi program kerja serta anggaran kegiatan OSIS.",
            ],
            [
                'nomor_urut' => 3,
                'nama' => 'Bagas Mahendra Wijaya',
                'kelas' => 'XI RPL 1',
                'foto' => 'kandidat/kandidat-3.jpg',
                'visi' => 'Menjadikan OSIS sebagai motor inovasi digital, kedisiplinan, dan prestasi siswa di era modern.',
                'misi' => "1. Mendigitalisasi sistem informasi kegiatan OSIS dan pendaftaran lomba sekolah.\n2. Memperkuat budaya disiplin, solidaritas angkatan, dan anti-perundungan.\n3. Membuka ruang mentoring prestasi akademik maupun non-akademik.",
            ],
        ];

        foreach ($candidates as $candidate) {
            Candidate::firstOrCreate(
                ['nomor_urut' => $candidate['nomor_urut']],
                $candidate
            );
        }

        $voters = [
            ['nama' => 'Alya Putri Permata', 'kelas' => 'X IPA 1', 'token' => 'EV26ALYA', 'rfid_uid' => '0010200101', 'status_memilih' => false],
            ['nama' => 'Bima Sakti Nugroho', 'kelas' => 'X IPA 2', 'token' => 'EV26BIMA', 'rfid_uid' => '0010200102', 'status_memilih' => false],
            ['nama' => 'Citra Dewi Lestari', 'kelas' => 'X IPS 1', 'token' => 'EV26CITR', 'rfid_uid' => '0010200103', 'status_memilih' => false],
            ['nama' => 'Dimas Anggara Putra', 'kelas' => 'XI IPA 1', 'token' => 'EV26DIMA', 'rfid_uid' => '0010200104', 'status_memilih' => false],
            ['nama' => 'Eka Wahyu Saputra', 'kelas' => 'XI IPA 2', 'token' => 'EV26EKAW', 'rfid_uid' => '0010200105', 'status_memilih' => false],
            ['nama' => 'Farah Nabila Azzahra', 'kelas' => 'XI IPS 1', 'token' => 'EV26FARA', 'rfid_uid' => null, 'status_memilih' => false],
            ['nama' => 'Gilang Ramadhan', 'kelas' => 'XI RPL 2', 'token' => 'EV26GILA', 'rfid_uid' => null, 'status_memilih' => false],
            ['nama' => 'Hana Salsabila', 'kelas' => 'XII IPA 2', 'token' => 'EV26HANA', 'rfid_uid' => null, 'status_memilih' => false],
            ['nama' => 'Ilham Fauzi Hakim', 'kelas' => 'XII IPS 1', 'token' => 'EV26ILHA', 'rfid_uid' => null, 'status_memilih' => false],
            ['nama' => 'Jessica Angelina Putri', 'kelas' => 'XII RPL 1', 'token' => 'EV26JESS', 'rfid_uid' => null, 'status_memilih' => false],
        ];

        foreach ($voters as $voter) {
            Voter::firstOrCreate(
                ['token' => $voter['token']],
                $voter
            );
        }
    }
}
