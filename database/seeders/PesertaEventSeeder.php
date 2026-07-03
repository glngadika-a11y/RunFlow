<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\PesertaEvent;
use Illuminate\Database\Seeder;

class PesertaEventSeeder extends Seeder
{
    public function run(): void
    {
        $event = Event::where('nama_event', 'Mandiri Jogja Marathon 2026')->first();

        $peserta = [
            ['id_pendaftaran' => 'REG-001', 'nama_peserta' => 'Aditya Pratama', 'gender' => 'L', 'usia' => 24, 'kategori' => '42K', 'ukuran_jersey' => 'M', 'waktu_daftar' => '2026-06-01 10:00:00'],
            ['id_pendaftaran' => 'REG-002', 'nama_peserta' => 'Sarah Wijaya', 'gender' => 'P', 'usia' => 27, 'kategori' => '21K', 'ukuran_jersey' => 'S', 'waktu_daftar' => '2026-06-01 10:15:00'],
            ['id_pendaftaran' => 'REG-003', 'nama_peserta' => 'Reza Rahadian', 'gender' => 'L', 'usia' => 35, 'kategori' => '42K', 'ukuran_jersey' => 'L', 'waktu_daftar' => '2026-06-02 09:00:00'],
            ['id_pendaftaran' => 'REG-004', 'nama_peserta' => 'Citra Kirana', 'gender' => 'P', 'usia' => 22, 'kategori' => '10K', 'ukuran_jersey' => 'M', 'waktu_daftar' => '2026-06-02 11:30:00'],
            ['id_pendaftaran' => 'REG-005', 'nama_peserta' => 'Bima Sakti', 'gender' => 'L', 'usia' => 29, 'kategori' => '42K', 'ukuran_jersey' => 'XL', 'waktu_daftar' => '2026-06-03 08:00:00'],
            ['id_pendaftaran' => 'REG-006', 'nama_peserta' => 'Dewi Rahayu', 'gender' => 'P', 'usia' => 31, 'kategori' => '21K', 'ukuran_jersey' => 'M', 'waktu_daftar' => '2026-06-03 09:45:00'],
            ['id_pendaftaran' => 'REG-007', 'nama_peserta' => 'Fajar Nugroho', 'gender' => 'L', 'usia' => 26, 'kategori' => '10K', 'ukuran_jersey' => 'L', 'waktu_daftar' => '2026-06-04 14:00:00'],
            ['id_pendaftaran' => 'REG-008', 'nama_peserta' => 'Putri Handayani', 'gender' => 'P', 'usia' => 23, 'kategori' => '5K', 'ukuran_jersey' => 'S', 'waktu_daftar' => '2026-06-05 10:00:00'],
        ];

        foreach ($peserta as $data) {
            PesertaEvent::create([
                'id_event' => $event->id,
                'id_pendaftaran' => $data['id_pendaftaran'],
                'nama_peserta' => $data['nama_peserta'],
                'gender' => $data['gender'],
                'usia' => $data['usia'],
                'kategori' => $data['kategori'],
                'ukuran_jersey' => $data['ukuran_jersey'],
                'waktu_daftar' => $data['waktu_daftar'],
            ]);
        }
    }
}
