<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Note;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Skill;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Profile Setting
        ProfileSetting::updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'Ainur Ridlo, S.Kom.',
                'title' => 'Web Developer & Educator',
                'tagline' => 'Code Teach Build Better',
                'hero_bio' => 'Saya membangun aplikasi web yang sederhana, fungsional, dan mudah digunakan. Selain itu, saya juga berbagi ilmu dan pengalaman di bidang pendidikan.',
                'about_description' => "Saya adalah seorang Web Developer dan pendidik yang memiliki ketertarikan pada pengembangan aplikasi berbasis web, khususnya menggunakan Laravel, PHP, MySQL, Bootstrap, Tailwind CSS, dan JavaScript.\n\nSelain mengembangkan aplikasi, saya juga memiliki pengalaman di bidang pendidikan dan pengelolaan sistem informasi di lingkungan pendidikan dan pesantren.",
                'about_highlight' => 'Membangun teknologi untuk pendidikan dan masa depan yang lebih baik.',
                'avatar_path' => 'assets/images/hero-person-clean.png',
                'resume_path' => null,
                'email' => 'ainurridlo99@gmail.com',
                'phone' => '+62 821-2345-6789',
                'github_url' => 'https://github.com/Ridlo218',
                'linkedin_url' => 'https://linkedin.com/in/ainurridlo',
                'youtube_url' => 'https://youtube.com/@ainurridlo',
                'footer_quote' => 'Terus belajar, terus berkarya, untuk memberikan manfaat yang lebih luas.',
            ]
        );

        // 2. Skills (Tech Stack & Skill Bar)
        $skillsData = [
            // Tech Stack (Grid Icons) & Skill Bars
            [
                'name' => 'Laravel',
                'icon_path' => 'assets/images/tech/laravel.svg',
                'proficiency_percentage' => 85,
                'is_tech_stack' => true,
                'is_skill_bar' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'PHP',
                'icon_path' => 'assets/images/tech/php.svg',
                'proficiency_percentage' => 80,
                'is_tech_stack' => true,
                'is_skill_bar' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'JavaScript',
                'icon_path' => 'assets/images/tech/javascript.svg',
                'proficiency_percentage' => 75,
                'is_tech_stack' => true,
                'is_skill_bar' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'MySQL',
                'icon_path' => 'assets/images/tech/mysql.svg',
                'proficiency_percentage' => 80,
                'is_tech_stack' => true,
                'is_skill_bar' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Bootstrap',
                'icon_path' => 'assets/images/tech/bootstrap.svg',
                'proficiency_percentage' => 85,
                'is_tech_stack' => true,
                'is_skill_bar' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Tailwind CSS',
                'icon_path' => 'assets/images/tech/tailwindcss.svg',
                'proficiency_percentage' => 85,
                'is_tech_stack' => true,
                'is_skill_bar' => false,
                'sort_order' => 6,
            ],
            [
                'name' => 'Git',
                'icon_path' => 'assets/images/tech/git.svg',
                'proficiency_percentage' => 80,
                'is_tech_stack' => true,
                'is_skill_bar' => false,
                'sort_order' => 7,
            ],
            [
                'name' => 'VS Code',
                'icon_path' => 'assets/images/tech/vscode.svg',
                'proficiency_percentage' => 90,
                'is_tech_stack' => true,
                'is_skill_bar' => true,
                'sort_order' => 8,
            ],
            // Additional combined/specific Skill Bar items matching visual design
            [
                'name' => 'Bootstrap / Tailwind',
                'icon_path' => null,
                'proficiency_percentage' => 85,
                'is_tech_stack' => false,
                'is_skill_bar' => true,
                'sort_order' => 9,
            ],
            [
                'name' => 'Git & GitHub',
                'icon_path' => null,
                'proficiency_percentage' => 80,
                'is_tech_stack' => false,
                'is_skill_bar' => true,
                'sort_order' => 10,
            ],
            [
                'name' => 'Linux / Hosting',
                'icon_path' => null,
                'proficiency_percentage' => 70,
                'is_tech_stack' => false,
                'is_skill_bar' => true,
                'sort_order' => 11,
            ],
        ];

        $skills = [];
        foreach ($skillsData as $data) {
            $skills[$data['name']] = Skill::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }

        // 3. Projects & Project Images
        $projectsData = [
            [
                'title' => 'Sistem Informasi KKN STAINAA',
                'slug' => 'sistem-informasi-kkn-stainaa',
                'excerpt' => 'Sistem informasi untuk mengelola kegiatan Kuliah Kerja Nyata.',
                'content' => 'Sistem Informasi KKN STAINAA dirancang untuk mempermudah pengelolaan pendaftaran KKN, pembagian kelompok mahasiswa, penempatan desa binaan, monitoring logbook kegiatan harian, serta evaluasi akhir dari Dosen Pembimbing Lapangan (DPL).',
                'client_name' => 'STAI Nurul Abror Al-Robbaniyin',
                'project_date' => '2024-07-01',
                'thumbnail_path' => 'assets/images/project-kkn.jpg',
                'demo_url' => 'https://kkn.stainaa.ac.id',
                'github_url' => 'https://github.com/Ridlo218/kkn-stainaa',
                'is_featured' => true,
                'sort_order' => 1,
                'technologies' => ['Laravel', 'MySQL', 'Bootstrap'],
            ],
            [
                'title' => 'SPMB Sianta',
                'slug' => 'spmb-sianta',
                'excerpt' => 'Sistem penerimaan mahasiswa baru dengan fitur manajemen siswa, guru, jurusan, dan rombel.',
                'content' => 'SPMB Sianta adalah platform seleksi mahasiswa baru terintegrasi mulai dari pendaftaran online, verifikasi berkas, ujian seleksi berbasis CBT, hingga plotting pembagian kelas rombel dan program studi.',
                'client_name' => 'STAI Nurul Abror Al-Robbaniyin',
                'project_date' => '2024-05-15',
                'thumbnail_path' => 'assets/images/project-spmb.jpg',
                'demo_url' => 'https://spmb.sianta.id',
                'github_url' => 'https://github.com/Ridlo218/spmb-sianta',
                'is_featured' => true,
                'sort_order' => 2,
                'technologies' => ['Laravel', 'MySQL', 'Tailwind CSS'],
            ],
            [
                'title' => 'Minimarket Laravel 12',
                'slug' => 'minimarket-laravel-12',
                'excerpt' => 'Aplikasi minimarket dengan fitur stok, penjualan dan laporan.',
                'content' => 'Aplikasi kasir Point of Sale (POS) dan manajemen inventaris modern berbasis Laravel 12 dengan scanner barcode, stok real-time, pencetakan struk termal otomatis, serta laporan analitik laba rugi transaksi bulanan.',
                'client_name' => 'Retail Client',
                'project_date' => '2025-01-10',
                'thumbnail_path' => 'assets/images/project-minimarket.svg',
                'demo_url' => 'https://minimarket-pos.demo',
                'github_url' => 'https://github.com/Ridlo218/minimarket-laravel-12',
                'is_featured' => true,
                'sort_order' => 3,
                'technologies' => ['Laravel', 'Bootstrap', 'JavaScript'],
            ],
            [
                'title' => 'Website Pesantren',
                'slug' => 'website-pesantren',
                'excerpt' => 'Website resmi pondok pesantren dengan struktur lengkap.',
                'content' => 'Website profil resmi Pondok Pesantren Nurul Abror Al-Robbaniyin lengkap dengan profil pondok, kurikulum salaf dan tahfidz, pendaftaran santri baru online, serta sistem dokumentasi kajian kitab kuning.',
                'client_name' => 'Pondok Pesantren Nurul Abror Al-Robbaniyin',
                'project_date' => '2024-11-20',
                'thumbnail_path' => 'assets/images/project-pesantren.svg',
                'demo_url' => 'https://nurulabror.sch.id',
                'github_url' => 'https://github.com/Ridlo218/web-pesantren',
                'is_featured' => true,
                'sort_order' => 4,
                'technologies' => ['Laravel', 'Tailwind CSS'],
            ],
        ];

        foreach ($projectsData as $pData) {
            $techNames = $pData['technologies'];
            unset($pData['technologies']);

            $project = Project::updateOrCreate(
                ['slug' => $pData['slug']],
                $pData
            );

            // Sync Pivot technologies
            $techIds = [];
            foreach ($techNames as $techName) {
                if (isset($skills[$techName])) {
                    $techIds[] = $skills[$techName]->id;
                }
            }
            $project->technologies()->sync($techIds);

            // Optional project image gallery
            ProjectImage::updateOrCreate(
                ['project_id' => $project->id, 'image_path' => $project->thumbnail_path],
                [
                    'caption' => 'Screenshot Utama ' . $project->title,
                    'sort_order' => 1,
                ]
            );
        }

        // 4. Experiences
        $experiencesData = [
            [
                'company' => 'Freelance & Lembaga',
                'position' => 'Web Developer / Programmer',
                'period' => '2022 – Sekarang',
                'description' => 'Pengembangan aplikasi berbasis web.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'company' => 'Pondok Pesantren Nurul Abror Al-Robbaniyin',
                'position' => 'Sekretaris Pondok Pesantren',
                'period' => '2022 – 2025',
                'description' => 'Nurul Abror Al-Robbaniyin',
                'sort_order' => 2,
                'is_active' => false,
            ],
            [
                'company' => 'Pondok Pesantren Nurul Abror Al-Robbaniyin',
                'position' => 'Tenaga Pengajar Divisi Tahfidzul Qur\'an',
                'period' => '2022 – 2025',
                'description' => 'Divisi Tahfidzul Qur\'an',
                'sort_order' => 3,
                'is_active' => false,
            ],
        ];

        foreach ($experiencesData as $exp) {
            Experience::updateOrCreate(
                ['position' => $exp['position'], 'period' => $exp['period']],
                $exp
            );
        }

        // 5. Educations
        Education::updateOrCreate(
            ['degree' => 'S1 – Ilmu Komputer', 'institution' => 'STAI Nurul Abror Al-Robbaniyin'],
            [
                'institution' => 'STAI Nurul Abror Al-Robbaniyin',
                'degree' => 'S1 – Ilmu Komputer',
                'period' => '2017 – 2021',
                'sort_order' => 1,
            ]
        );

        // 6. Certifications
        $certificationsData = [
            ['title' => 'Laravel Developer', 'issuer' => 'Global IT Certification', 'sort_order' => 1],
            ['title' => 'Web Programming', 'issuer' => 'Badan Nasional Sertifikasi Profesi', 'sort_order' => 2],
            ['title' => 'UI/UX Design (Basic)', 'issuer' => 'Design Academy Indonesia', 'sort_order' => 3],
            ['title' => 'Digital Marketing (Basic)', 'issuer' => 'Digital Marketing Institute', 'sort_order' => 4],
        ];

        foreach ($certificationsData as $cert) {
            Certification::updateOrCreate(
                ['title' => $cert['title']],
                $cert
            );
        }

        // 7. Categories & Tags
        $catWeb = Category::updateOrCreate(
            ['slug' => 'web-development'],
            ['name' => 'Web Development']
        );
        $catTutorial = Category::updateOrCreate(
            ['slug' => 'tutorial'],
            ['name' => 'Tutorial']
        );

        $tagLaravel = Tag::updateOrCreate(['slug' => 'laravel'], ['name' => 'Laravel']);
        $tagTailwind = Tag::updateOrCreate(['slug' => 'tailwind-css'], ['name' => 'Tailwind CSS']);
        $tagApi = Tag::updateOrCreate(['slug' => 'rest-api'], ['name' => 'REST API']);
        $tagHosting = Tag::updateOrCreate(['slug' => 'hosting'], ['name' => 'Hosting']);

        // 8. Notes
        $notesData = [
            [
                'category_id' => $catWeb->id,
                'title' => 'Cara Deploy Laravel ke Hosting dengan Mudah',
                'slug' => 'cara-deploy-laravel-ke-hosting-dengan-mudah',
                'summary' => 'Catatan dan panduan praktis mempublikasikan project Laravel ke server hosting dengan aman dan mudah.',
                'content' => "Deploying aplikasi Laravel ke hosting melibatkan beberapa tahapan penting:\n1. Persiapan repository dan environment (.env)\n2. Konfigurasi Document Root ke folder public\n3. Pengaturan database dan migrasi via SSH/Artisan\n4. Optimasi cache route dan config untuk performa maksimal.",
                'thumbnail_path' => 'assets/images/note-deploy.svg',
                'views_count' => 142,
                'published_at' => '2025-05-12 09:00:00',
                'is_published' => true,
                'tags' => [$tagLaravel->id, $tagHosting->id],
            ],
            [
                'category_id' => $catWeb->id,
                'title' => 'Menggunakan Tailwind CSS di Laravel 12',
                'slug' => 'menggunakan-tailwind-css-di-laravel-12',
                'summary' => 'Tutorial integrasi Tailwind CSS v4 terbaru dengan engine Vite di Laravel 12.',
                'content' => "Tailwind CSS v4 membawa perubahan arsitektur yang sangat efisien. Dengan paket @tailwindcss/vite resmi, integrasi di Laravel 12 menjadi sangat mudah dan cepat tanpa perlu file konfigurasi yang rumit.",
                'thumbnail_path' => 'assets/images/note-tailwind.svg',
                'views_count' => 289,
                'published_at' => '2025-05-03 11:30:00',
                'is_published' => true,
                'tags' => [$tagLaravel->id, $tagTailwind->id],
            ],
            [
                'category_id' => $catWeb->id,
                'title' => 'Membuat REST API Menggunakan Laravel',
                'slug' => 'membuat-rest-api-menggunakan-laravel',
                'summary' => 'Praktik terbaik merancang REST API dengan resource response standar di Laravel.',
                'content' => "Membangun RESTful API yang scalable membutuhkan struktur endpoint yang konsisten, validasi Form Request yang ketat, dan penggunaan API Resources untuk standardisasi payload JSON.",
                'thumbnail_path' => 'assets/images/note-api.svg',
                'views_count' => 310,
                'published_at' => '2025-04-20 14:15:00',
                'is_published' => true,
                'tags' => [$tagLaravel->id, $tagApi->id],
            ],
        ];

        foreach ($notesData as $nData) {
            $tagIds = $nData['tags'];
            unset($nData['tags']);

            $note = Note::updateOrCreate(
                ['slug' => $nData['slug']],
                $nData
            );

            $note->tags()->sync($tagIds);
        }
    }
}
