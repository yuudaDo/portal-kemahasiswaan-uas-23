<?php

namespace Database\Seeders;

use App\Models\UkmProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UkmProgramSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@poliban.ac.id'],
            [
                'name' => 'Admin Kemahasiswaan Poliban',
                'password' => Hash::make('poliban2026'),
            ]
        );

        if (UkmProgram::count() === 0) {
            $programs = [
                [
                    'nama_ukm' => 'UKM Robotika Poliban',
                    'kategori' => 'Penalaran',
                    'jadwal_latihan' => 'Sabtu, 09.00 - 14.00 WITA',
                    'lokasi_latihan' => 'Laboratorium Mekatronika Gedung Teknik Elektro',
                    'program_unggulan' => 'Klinik Riset Kontes Robot Indonesia (KRI) & Otomasi IoT',
                    'prestasi_terbaik' => 'Finalis Kontes Robot SAR Nasional & Juara 1 Inovasi Teknologi Regional Kalimantan 2025',
                    'status_rekrutmen' => 'Buka',
                    'kontak_pic' => 'IG: @robotikapoliban | WA: 0812-5100-2026',
                ],
                [
                    'nama_ukm' => 'Paduan Suara Mahasiswa (PSM) Poliban',
                    'kategori' => 'Seni & Budaya',
                    'jadwal_latihan' => 'Rabu & Jumat, 16.00 - 18.00 WITA',
                    'lokasi_latihan' => 'Aula Mahasiswa Lantai 2 Poliban',
                    'program_unggulan' => 'Pelatihan Olah Vokal Harmoni & Aransemen Musik Daerah Banua',
                    'prestasi_terbaik' => 'Penghargaan Vokalis Terbaik Festival Seni Borneo 2025',
                    'status_rekrutmen' => 'Buka',
                    'kontak_pic' => 'IG: @psmpoliban | psm@poliban.ac.id',
                ],
                [
                    'nama_ukm' => 'UKM Futsal Poliban',
                    'kategori' => 'Olahraga',
                    'jadwal_latihan' => 'Selasa & Sabtu, 19.00 - 21.00 WITA',
                    'lokasi_latihan' => 'Gelanggang Olahraga Poliban',
                    'program_unggulan' => 'Pemusatan Latihan Tim Putra/Putri Menuju Porseni Politeknik',
                    'prestasi_terbaik' => 'Semifinalis Turnamen Futsal Antar Perguruan Tinggi se-Kalimantan Selatan',
                    'status_rekrutmen' => 'Buka',
                    'kontak_pic' => 'IG: @futsalpoliban | WA: 0813-4800-3311',
                ],
                [
                    'nama_ukm' => 'Mapala Poliban',
                    'kategori' => 'Minat Khusus',
                    'jadwal_latihan' => 'Kamis, 16.30 - 18.30 WITA',
                    'lokasi_latihan' => 'Sekretariat Mapala & Area Wall Climbing Kampus',
                    'program_unggulan' => 'Pendidikan Dasar Kepecintaalaman, Navigasi Darat & Tim SAR Kampus',
                    'prestasi_terbaik' => 'Ekspedisi Konservasi Pegunungan Meratus & Relawan Tanggap Bencana Kalsel',
                    'status_rekrutmen' => 'Tutup',
                    'kontak_pic' => 'WA: 0812-5000-1122 | mapala@poliban.ac.id',
                ],
            ];

            foreach ($programs as $program) {
                UkmProgram::create($program);
            }
        }
    }
}
