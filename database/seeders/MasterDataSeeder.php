<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\EducationLevel;
use App\Models\EventType;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $eventTypes = ['Lomba', 'Beasiswa', 'Seminar'];
        foreach ($eventTypes as $type) {
            EventType::firstOrCreate(
                ['slug' => Str::slug($type)],
                ['name' => $type]
            );
        }

        $categories = [
            'Teknologi & IT',
            'Bisnis & Kewirausahaan',
            'Karya Tulis & Riset',
            'Desain & Seni Kreatif',
            'Sains & Matematika',
            'Pendidikan & Pengembangan Diri',
            'Bahasa & Sastra',
            'Sosial & Kepemimpinan',
        ];
        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => Str::slug($category)],
                ['name' => $category]
            );
        }

        $levels = [
            'TK',
            'SD/Sederajat',
            'SMP/Sederajat',
            'SMA/SMK',
            'Mahasiswa',
            'Umum',
        ];
        foreach ($levels as $level) {
            EducationLevel::firstOrCreate(
                ['slug' => Str::slug($level)],
                ['name' => $level]
            );
        }

        $tags = [
            'Nasional',
            'Internasional',
            'Online',
            'Offline',
            'Fully Funded',
            'Uang Tunai',
            'E-Sertifikat',
            'Gratis Pendaftaran',
            'UI/UX',
            'Web Development',
        ];
        foreach ($tags as $tag) {
            Tag::firstOrCreate(
                ['slug' => Str::slug($tag)],
                ['name' => $tag]
            );
        }
    }
}