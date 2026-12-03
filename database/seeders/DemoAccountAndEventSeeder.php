<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\EducationLevel;
use App\Models\Event;
use App\Models\EventType;
use App\Models\Organizer;
use App\Models\Tag;
use App\Models\Visitor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoAccountAndEventSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::firstOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('Admin12345!')]
        );

        $organizer = Organizer::firstOrCreate(
            ['official_email' => 'panitia@amikom.ac.id'],
            [
                'organization_name' => 'Himpunan Mahasiswa Sistem Informasi Amikom',
                'password' => Hash::make('Penyelenggara123!'),
                'phone' => '081234567890',
                'description' => 'Organisasi kemahasiswaan yang menyelenggarakan kompetisi teknologi, seminar nasional, dan program pengembangan talenta digital.',
                'social_media' => [
                    'instagram' => 'https://instagram.com/ruangjuara.id',
                    'website' => 'https://amikom.ac.id',
                ],
            ]
        );

        Visitor::firstOrCreate(
            ['email' => 'peserta@gmail.com'],
            [
                'full_name' => 'Fadlan Satrio Wicaksono',
                'password' => Hash::make('Peserta123!'),
            ]
        );

        $lombaType = EventType::where('slug', 'lomba')->first();
        $beasiswaType = EventType::where('slug', 'beasiswa')->first();
        $seminarType = EventType::where('slug', 'seminar')->first();

        $itCategory = Category::where('slug', 'teknologi-it')->first();
        $eduCategory = Category::where('slug', 'pendidikan-pengembangan-diri')->first();
        $bizCategory = Category::where('slug', 'bisnis-kewirausahaan')->first();

        $smaLevel = EducationLevel::where('slug', 'smasmk')->first();
        $mhsLevel = EducationLevel::where('slug', 'mahasiswa')->first();
        $umumLevel = EducationLevel::where('slug', 'umum')->first();

        $nasionalTag = Tag::where('slug', 'nasional')->first();
        $onlineTag = Tag::where('slug', 'online')->first();
        $sertifikatTag = Tag::where('slug', 'e-sertifikat')->first();

        // 1. Contoh Lomba
        $event1Title = 'National Web Design & UI/UX Competition 2026';
        $event1 = Event::firstOrCreate(
            ['slug' => Str::slug($event1Title)],
            [
                'organizer_id' => $organizer->id,
                'admin_id' => $admin->id,
                'category_id' => $itCategory->id,
                'event_type_id' => $lombaType->id,
                'title' => $event1Title,
                'description' => "Kompetisi perancangan antarmuka dan pengembangan aplikasi web tingkat nasional bagi pelajar SMA/SMK dan mahasiswa di seluruh Indonesia.\n\nPeserta ditantang merancang solusi digital inovatif yang berdampak bagi ekosistem pendidikan dan UMKM.",
                'poster' => 'posters/default-lomba.jpg',
                'fee_type' => 'berbayar',
                'registration_fee' => 50000,
                'total_prize' => 'Total Hadiah Rp15.000.000 + E-Sertifikat Nasional',
                'deadline' => now()->addDays(14),
                'registration_link' => 'https://forms.gle/contoh-pendaftaran-lomba',
                'guidebook_link' => 'https://drive.google.com/contoh-guidebook-lomba',
                'requirements' => "1. Siswa aktif SMA/SMK/MA atau Mahasiswa aktif D3/D4/S1.\n2. Satu tim terdiri dari 1-3 orang dari instansi yang sama.\n3. Karya orisinal dan belum pernah menjuarai lomba sejenis.",
                'contact' => '0812-3456-7890 (Panitia IT Competition)',
                'publication_status' => 'published',
                'is_featured' => true,
            ]
        );
        $event1->educationLevels()->sync([$smaLevel->id, $mhsLevel->id]);
        $event1->tags()->sync([$nasionalTag->id, $onlineTag->id, $sertifikatTag->id]);
        if ($event1->timelines()->count() === 0) {
            $event1->timelines()->createMany([
                [
                    'title' => 'Pendaftaran & Pengumpulan Proposal',
                    'description' => 'Registrasi tim dan unggah dokumen konsep desain.',
                    'start_date' => now()->subDays(3),
                    'end_date' => now()->addDays(14),
                ],
                [
                    'title' => 'Babak Final & Presentasi',
                    'description' => 'Presentasi prototipe di hadapan dewan juri secara daring.',
                    'start_date' => now()->addDays(21),
                    'end_date' => now()->addDays(22),
                ],
            ]);
        }

        // 2. Contoh Beasiswa
        $event2Title = 'Beasiswa Talenta Digital Indonesia 2026';
        $event2 = Event::firstOrCreate(
            ['slug' => Str::slug($event2Title)],
            [
                'organizer_id' => $organizer->id,
                'admin_id' => $admin->id,
                'category_id' => $eduCategory->id,
                'event_type_id' => $beasiswaType->id,
                'title' => $event2Title,
                'description' => 'Program bantuan biaya pendidikan dan pendampingan karier intensif selama 2 semester bagi mahasiswa berprestasi di bidang teknologi dan bisnis digital.',
                'poster' => 'posters/default-beasiswa.jpg',
                'fee_type' => 'gratis',
                'registration_fee' => 0,
                'total_prize' => 'Bantuan UKT hingga Rp6.000.000/semester + Mentoring Karier',
                'deadline' => now()->addDays(20),
                'registration_link' => 'https://forms.gle/contoh-pendaftaran-beasiswa',
                'guidebook_link' => 'https://drive.google.com/contoh-guidebook-beasiswa',
                'requirements' => "1. Warga Negara Indonesia (WNI).\n2. Mahasiswa aktif semester 2 hingga 6.\n3. IPK minimal 3.25 dari skala 4.00.",
                'contact' => 'beasiswa@amikom.ac.id',
                'publication_status' => 'published',
                'is_featured' => true,
            ]
        );
        $event2->educationLevels()->sync([$mhsLevel->id]);
        $event2->tags()->sync([$nasionalTag->id, $sertifikatTag->id]);

        // 3. Contoh Seminar
        $event3Title = 'Seminar Nasional: Membangun Startup Digital di Era AI';
        $event3 = Event::firstOrCreate(
            ['slug' => Str::slug($event3Title)],
            [
                'organizer_id' => $organizer->id,
                'admin_id' => $admin->id,
                'category_id' => $bizCategory->id,
                'event_type_id' => $seminarType->id,
                'title' => $event3Title,
                'description' => 'Seminar interaktif bersama praktisi industri dan founder startup membahas strategi validasi produk, pemanfaatan AI, serta peluang pendanaan awal.',
                'poster' => 'posters/default-seminar.jpg',
                'fee_type' => 'gratis',
                'registration_fee' => 0,
                'total_prize' => 'E-Sertifikat Nasional + Materi Eksklusif + Doorprize',
                'deadline' => now()->addDays(7),
                'registration_link' => 'https://forms.gle/contoh-pendaftaran-seminar',
                'guidebook_link' => null,
                'requirements' => "1. Terbuka untuk pelajar, mahasiswa, dan masyarakat umum.\n2. Wajib mengikuti sesi hingga selesai untuk klaim e-sertifikat.",
                'contact' => '0812-9876-5432 (Narahubung Seminar)',
                'publication_status' => 'published',
                'is_featured' => false,
            ]
        );
        $event3->educationLevels()->sync([$smaLevel->id, $mhsLevel->id, $umumLevel->id]);
        $event3->tags()->sync([$nasionalTag->id, $onlineTag->id, $sertifikatTag->id]);
    }
}