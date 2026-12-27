<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        $clubs = [
            [
                'name' => 'UKM Robotika Poliban',
                'category' => 'Penalaran',
                'icon' => 'smart_toy',
                'schedule' => 'Sabtu, 09.00 - 14.00 WITA',
                'contact' => 'robotika@poliban.ac.id | IG: @robotikapoliban',
                'short_description' => 'Wadah riset dan pengembangan robotika, otomasi industri, dan sistem kendali untuk kompetisi nasional.',
                'description' => 'UKM Robotika Poliban membina mahasiswa dalam perancangan mekanik, elektronika, dan pemrograman robot cerdas. Anggota aktif mengikuti pelatihan rutin, riset internal, serta persiapan Kontes Robot Indonesia (KRI) dan ajang inovasi teknologi lainnya.',
            ],
            [
                'name' => 'Paduan Suara Mahasiswa',
                'category' => 'Seni & Budaya',
                'icon' => 'music_note',
                'schedule' => 'Rabu & Jumat, 16.00 - 18.00 WITA',
                'contact' => 'psm@poliban.ac.id | IG: @psmpoliban',
                'short_description' => 'Mengasah olah vokal, harmoni paduan suara, dan tampil pada upacara resmi serta festival seni kampus.',
                'description' => 'Paduan Suara Mahasiswa (PSM) Poliban menjadi wadah pengembangan bakat vokal dan seni musik. Selain mengisi acara wisuda dan dies natalis, PSM rutin mengikuti pelatihan vokal, pembinaan dirigen, dan kompetisi paduan suara tingkat regional hingga nasional.',
            ],
            [
                'name' => 'Mapala Poliban',
                'category' => 'Minat Khusus',
                'icon' => 'landscape',
                'schedule' => 'Kamis, 16.30 - 18.30 WITA',
                'contact' => 'mapala@poliban.ac.id | WA: 0812-5000-1122',
                'short_description' => 'Komunitas pecinta alam yang aktif dalam ekspedisi, konservasi lingkungan, dan pelatihan SAR kampus.',
                'description' => 'Mapala Poliban berfokus pada pendidikan dasar kepecintaalaman, navigasi darat, panjat tebing, konservasi lingkungan, serta kesiapsiagaan tanggap bencana. Kegiatan dilaksanakan dengan prinsip keselamatan, kekeluargaan, dan kepedulian terhadap alam Kalimantan.',
            ],
            [
                'name' => 'UKM Futsal Poliban',
                'category' => 'Olahraga',
                'icon' => 'sports_soccer',
                'schedule' => 'Selasa & Sabtu, 19.00 - 21.00 WITA',
                'contact' => 'futsal@poliban.ac.id | IG: @futsalpoliban',
                'short_description' => 'Pembinaan tim futsal putra dan putri untuk kompetisi antar kampus dan Porseni politeknik.',
                'description' => 'UKM Futsal Poliban menyelenggarakan latihan teknik, fisik, dan taktik secara terjadwal. Unit ini menjadi wadah pembinaan atlet futsal kampus sekaligus sarana sportivitas melalui sparing, liga internal, dan kejuaraan antar politeknik se-Indonesia.',
            ],
            [
                'name' => 'UKM Kewirausahaan',
                'category' => 'Penalaran',
                'icon' => 'storefront',
                'schedule' => 'Rabu, 15.30 - 17.30 WITA',
                'contact' => 'kewirausahaan@poliban.ac.id | IG: @ukmkewirausahaanpoliban',
                'short_description' => 'Inkubator bisnis mahasiswa untuk belajar model usaha, pemasaran digital, dan pengembangan produk.',
                'description' => 'UKM Kewirausahaan mendorong mahasiswa membangun jiwa wirausaha melalui mentoring bisnis, kelas pemasaran digital, bazar produk, dan pendampingan proposal Program Pembinaan Mahasiswa Wirausaha (P2MW). Anggota dibimbing dari validasi ide hingga pengelolaan usaha sederhana.',
            ],
            [
                'name' => 'UKM Fotografi & Sinema',
                'category' => 'Seni & Budaya',
                'icon' => 'photo_camera',
                'schedule' => 'Jumat, 15.00 - 17.30 WITA',
                'contact' => 'fotosinema@poliban.ac.id | IG: @fotosinemapoliban',
                'short_description' => 'Komunitas visual kreatif yang mendalami fotografi jurnalistik, produksi film pendek, dan dokumentasi kampus.',
                'description' => 'UKM Fotografi & Sinema Poliban mengembangkan keterampilan visual mahasiswa melalui workshop kamera, editing foto-video, produksi film pendek, dan proyek dokumentasi kegiatan kampus. Karya anggota rutin dipamerkan dalam pameran internal maupun kolaborasi antarkomunitas.',
            ],
            [
                'name' => 'Lembaga Dakwah Kampus Nurul Ilmi',
                'category' => 'Kerohanian',
                'icon' => 'mosque',
                'schedule' => 'Senin & Kamis, 16.00 - 18.00 WITA',
                'contact' => 'ldk@poliban.ac.id | IG: @ldkpoliban',
                'short_description' => 'Membina akhlak, pemahaman keislaman, dan kepemimpinan mahasiswa melalui kajian serta kegiatan sosial.',
                'description' => 'LDK Nurul Ilmi Poliban menjadi ruang pembinaan rohani dan karakter mahasiswa Muslim. Program rutin meliputi mentoring, kajian pekanan, peringatan hari besar Islam, bakti sosial, serta pelatihan kepemimpinan yang berlandaskan nilai-nilai keislaman dan etika kampus.',
            ],
            [
                'name' => 'UKM English Conversation Club',
                'category' => 'Minat Khusus',
                'icon' => 'translate',
                'schedule' => 'Selasa, 16.00 - 17.30 WITA',
                'contact' => 'ecc@poliban.ac.id | IG: @eccpoliban',
                'short_description' => 'Melatih kepercayaan diri dan kemampuan komunikasi bahasa Inggris melalui praktik percakapan rutin.',
                'description' => 'English Conversation Club (ECC) membantu mahasiswa meningkatkan kemampuan speaking, listening, dan public communication dalam bahasa Inggris. Kegiatan mencakup conversation practice, debate session, storytelling, dan persiapan presentasi akademik maupun profesional.',
            ],
        ];

        foreach ($clubs as $club) {
            Club::create($club);
        }
    }
}
