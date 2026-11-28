<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Project;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $profile = Profile::create([
            'name'    => 'Nama Lengkap Kamu',
            'title'   => 'Mahasiswa Teknik Informatika',
            'tagline' => 'Web Developer yang antusias belajar teknologi baru',
            'about'   => 'Tulis deskripsi singkat tentang dirimu di sini...',
            'photo'   => 'foto.jpg',
            'email'   => 'emailkamu@gmail.com',
            'phone'   => '08123456789',
            'address' => 'Bandung, Jawa Barat',
            'cv_url'  => null,
        ]);

        $profile->educations()->createMany([
            [
                'institution' => 'Universitas Contoh',
                'level' => 'S1',
                'major' => 'Teknik Informatika',
                'start_year' => 2023,
                'end_year' => null,
                'gpa' => '3.80',
                'description' => 'Fokus pada pengembangan web.'
            ],
            [
                'institution' => 'SMA Negeri 1 Bandung',
                'level' => 'SMA',
                'major' => 'IPA',
                'start_year' => 2020,
                'end_year' => 2023,
                'gpa' => null,
                'description' => null
            ],
        ]);

        $profile->experiences()->createMany([
            [
                'type' => 'organisasi',
                'organization' => 'Himpunan Mahasiswa Informatika',
                'position' => 'Staf Divisi Media',
                'start_year' => 2024,
                'end_year' => null,
                'description' => 'Mengelola konten dan website himpunan.'
            ],
            [
                'type' => 'kepanitiaan',
                'organization' => 'Seminar Teknologi 2025',
                'position' => 'Koordinator Acara',
                'start_year' => 2025,
                'end_year' => 2025,
                'description' => 'Mengoordinasi 20 panitia.'
            ],
        ]);

        $skills = collect([
            ['name' => 'PHP',          'category' => 'Technical',  'level' => 80],
            ['name' => 'Laravel',      'category' => 'Technical',  'level' => 75],
            ['name' => 'MySQL',        'category' => 'Technical',  'level' => 70],
            ['name' => 'HTML & CSS',   'category' => 'Technical',  'level' => 85],
            ['name' => 'Komunikasi',   'category' => 'Soft Skill', 'level' => 80],
            ['name' => 'Kerja Tim',    'category' => 'Soft Skill', 'level' => 85],
        ])->map(fn($s) => $profile->skills()->create($s));

        $profile->achievements()->createMany([
            ['title' => 'Juara 2 Lomba Web Design', 'issuer' => 'Universitas Contoh', 'year' => 2025, 'description' => 'Tingkat fakultas.'],
            ['title' => 'Sertifikat Dasar Laravel',  'issuer' => 'Dicoding',            'year' => 2025, 'description' => null],
        ]);

        $project = $profile->projects()->create([
            'title' => 'Sistem Informasi Perpustakaan',
            'description' => 'Aplikasi peminjaman buku berbasis web.',
            'project_url' => 'https://github.com/username/proyek',
        ]);
        $project->skills()->attach($skills->whereIn('name', ['PHP', 'Laravel', 'MySQL'])->pluck('id'));

        $profile->socialLinks()->createMany([
            ['platform' => 'GitHub',    'url' => 'https://github.com/username',        'icon' => 'bi-github'],
            ['platform' => 'LinkedIn',  'url' => 'https://linkedin.com/in/username',   'icon' => 'bi-linkedin'],
            ['platform' => 'Instagram', 'url' => 'https://instagram.com/username',     'icon' => 'bi-instagram'],
        ]);
    }
}
