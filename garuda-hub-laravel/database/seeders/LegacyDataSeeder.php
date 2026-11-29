<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LegacyDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $time = ['created_at' => $now, 'updated_at' => $now];

        $adm = '$2y$12$Whu4zQHp93BcHk.eOQI3kO3gQ0ByvWBQ4cGOLQlljMHGhnEfgi5ue';
        $cli = '$2y$12$AW89bpkcNUdJpelLaz3CSuFoq24tXbzQFb7JHtT2gwK4HKOjKOIAS';
        $dev = '$2y$12$72QTYKig6d0/wW8itXUS5OCiccRGDcgsbo4Wlcaa6nxKrJls3pER.';

        // [id, name, email, password, role]
        $users = [
            [1, 'Admin Garuda',    'admin@example.com',  $adm, 'admin'],
            [2, 'Budi Santoso',    'budi@example.com',   $cli, 'client'],
            [3, 'Siti Rahayu',     'siti@example.com',   $cli, 'client'],
            [4, 'Agus Wijaya',     'agus@example.com',   $cli, 'client'],
            [5, 'Dewi Lestari',    'dewi@example.com',   $dev, 'developer'],
            [6, 'Eko Prasetyo',    'eko@example.com',    $dev, 'developer'],
            [7, 'Fitri Handayani', 'fitri@example.com',  $dev, 'developer'],
            [8, 'Gilang Ramadhan', 'gilang@example.com', $dev, 'developer'],
        ];

        // [id, client_id, title, description, category, budget_min, budget_max, deadline, status]
        $projects = [
            [1, 2, 'Website Toko Batik Online', 'Membutuhkan toko online dengan katalog produk, keranjang, dan halaman kontak. Desain responsif.', 'Web', 5000000, 10000000, '2027-12-31', 'open'],
            [2, 2, 'Aplikasi Kasir Android', 'Aplikasi kasir sederhana untuk warung: catat transaksi, laporan harian, cetak struk via Bluetooth.', 'Mobile', 8000000, 15000000, '2027-11-30', 'open'],
            [3, 3, 'Redesain Logo dan UI Kit', 'Redesain identitas visual startup kuliner beserta UI kit untuk aplikasi pemesanan.', 'Desain', 2000000, 4000000, '2026-09-01', 'closed'],
            [4, 3, 'Dashboard Analitik Penjualan', 'Dashboard grafik penjualan bulanan dari file CSV, dengan filter per cabang dan ekspor laporan.', 'Data', 6000000, 12000000, '2027-10-15', 'open'],
            [5, 4, 'Chatbot Layanan Pelanggan', 'Chatbot FAQ untuk situs sekolah, dapat dijawab dalam bahasa Indonesia.', 'AI', 4000000, 8000000, '2026-08-20', 'open'],
            [6, 4, 'Sistem Absensi Sekolah', 'Sistem absensi siswa berbasis web dengan rekap per kelas dan laporan bulanan untuk wali kelas.', 'Web', 7000000, 14000000, '2026-07-10', 'closed'],
            [7, 2, 'Migrasi Database ke MySQL', 'Memindahkan data inventaris dari spreadsheet ke MySQL dan membuat skrip impor.', 'Data', 3000000, 6000000, '2026-06-30', 'closed'],
            [8, 3, 'Landing Page Event Kampus', 'Satu halaman informasi acara seminar teknologi dengan formulir pendaftaran sederhana.', 'Web', 1500000, 3000000, '2027-09-01', 'open'],
        ];

        // [id, project_id, developer_id, price, duration_days, proposal]
        $bids = [
            [1, 1, 5, 8500000, 30, 'Saya akan membangun dengan PHP dan MySQL, lengkap dengan panel admin produk.'],
            [2, 1, 6, 7000000, 40, 'Pengalaman 3 tahun membuat toko online. Termasuk pelatihan penggunaan.'],
            [3, 1, 7, 9500000, 25, 'Desain premium bernuansa batik, dukungan perawatan 3 bulan.'],
            [4, 2, 5, 12000000, 45, 'Aplikasi native Kotlin, dukungan printer Bluetooth termasuk.'],
            [5, 2, 8, 10000000, 50, 'Memakai Flutter agar bisa juga dipakai di iOS nanti.'],
            [6, 3, 6, 3000000, 14, 'Tiga konsep logo dan UI kit lengkap di Figma.'],
            [7, 3, 7, 3500000, 10, 'Revisi tak terbatas selama 2 minggu.'],
            [8, 4, 8, 9000000, 35, 'Dashboard dengan Chart dan ekspor PDF.'],
            [9, 4, 5, 11000000, 30, 'Termasuk modul impor CSV otomatis.'],
            [10, 4, 6, 7500000, 45, 'Fokus pada grafik interaktif dan filter cabang.'],
            [11, 5, 7, 6000000, 30, 'Chatbot berbasis aturan dengan basis pengetahuan FAQ sekolah.'],
            [12, 6, 8, 11000000, 40, 'Sistem lengkap dengan rekap otomatis dan ekspor Excel.'],
            [13, 6, 5, 13000000, 35, 'Termasuk aplikasi pemindai kode QR untuk absensi.'],
            [14, 7, 6, 4500000, 15, 'Skrip impor dengan validasi data dan laporan galat.'],
            [15, 7, 7, 5000000, 12, 'Termasuk dokumentasi skema dan pelatihan singkat.'],
        ];

        DB::table('users')->insert(array_map(fn ($r) => $time + [
            'id' => $r[0], 'name' => $r[1], 'email' => $r[2], 'password' => $r[3], 'role' => $r[4],
        ], $users));

        DB::table('projects')->insert(array_map(fn ($r) => $time + [
            'id' => $r[0], 'client_id' => $r[1], 'title' => $r[2], 'description' => $r[3],
            'category' => $r[4], 'budget_min' => $r[5], 'budget_max' => $r[6],
            'bidding_deadline' => $r[7], 'status' => $r[8],
        ], $projects));

        DB::table('bids')->insert(array_map(fn ($r) => $time + [
            'id' => $r[0], 'project_id' => $r[1], 'developer_id' => $r[2],
            'price' => $r[3], 'duration_days' => $r[4], 'proposal' => $r[5],
        ], $bids));

        // Pemenang (dulu is_winner = 1): proyek 3 -> bid 6, proyek 6 -> bid 12, proyek 7 -> bid 14
        foreach ([3 => 6, 6 => 12, 7 => 14] as $projectId => $bidId) {
            DB::table('projects')->where('id', $projectId)->update(['winner_bid_id' => $bidId]);
        }
    }
}