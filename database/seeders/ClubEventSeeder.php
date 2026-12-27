<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\ClubEvent;
use Illuminate\Database\Seeder;

class ClubEventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'club' => 'UKM Robotika Poliban',
                'title' => 'Poliban Robotics Innovation Expo 2026',
                'status' => 'Akan Datang',
                'day' => '28',
                'month' => 'MEI',
                'time' => '08.30 - 16.00 WITA',
                'location' => 'Aula Mahasiswa Poliban',
                'event_date' => '2026-05-28',
            ],
            [
                'club' => 'UKM Futsal Poliban',
                'title' => 'Turnamen Futsal Antar Jurusan (Poliban Cup)',
                'status' => 'Berlangsung',
                'day' => '25',
                'month' => 'MEI',
                'time' => '14.00 - 21.00 WITA',
                'location' => 'Gelanggang Olahraga Poliban',
                'event_date' => '2026-05-25',
            ],
            [
                'club' => 'UKM Kewirausahaan',
                'title' => 'Bazar Kreatif & Klinik Proposal P2MW',
                'status' => 'Akan Datang',
                'day' => '04',
                'month' => 'JUN',
                'time' => '09.00 - 15.00 WITA',
                'location' => 'Plaza Gedung Utama',
                'event_date' => '2026-06-04',
            ],
            [
                'club' => 'Paduan Suara Mahasiswa',
                'title' => 'Audisi Anggota Baru & Konser Mini Kampus',
                'status' => 'Selesai',
                'day' => '12',
                'month' => 'MEI',
                'time' => '15.30 - 18.00 WITA',
                'location' => 'Aula Mahasiswa Poliban',
                'event_date' => '2026-05-12',
            ],
            [
                'club' => 'Mapala Poliban',
                'title' => 'Pelatihan Dasar Navigasi Darat dan Konservasi',
                'status' => 'Akan Datang',
                'day' => '30',
                'month' => 'MEI',
                'time' => '08.00 - 15.00 WITA',
                'location' => 'Sekretariat Mapala & Lapangan Kampus',
                'event_date' => '2026-05-30',
            ],
            [
                'club' => 'Lembaga Dakwah Kampus Nurul Ilmi',
                'title' => 'Kajian Kepemimpinan Muda dan Bakti Sosial',
                'status' => 'Selesai',
                'day' => '22',
                'month' => 'MEI',
                'time' => '09.00 - 11.30 WITA',
                'location' => 'Masjid Kampus Poliban',
                'event_date' => '2026-05-22',
            ],
        ];

        foreach ($events as $event) {
            $club = Club::where('name', $event['club'])->firstOrFail();
            ClubEvent::create([
                'club_id' => $club->id,
                'title' => $event['title'],
                'status' => $event['status'],
                'day' => $event['day'],
                'month' => $event['month'],
                'time' => $event['time'],
                'location' => $event['location'],
                'event_date' => $event['event_date'],
            ]);
        }
    }
}
