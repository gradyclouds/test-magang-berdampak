<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course; // Jangan lupa import Model ini

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'course_code' => 'CS101',
                'name' => 'Algoritma & Pemrograman',
                'sks' => 3,
                'lecturer' => 'Dr. Budi Santoso, M.Kom.',
                'description' => 'Mempelajari dasar-dasar logika pemrograman, flowchart, dan bahasa C++.',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'CS102',
                'name' => 'Struktur Data',
                'sks' => 4,
                'lecturer' => 'Siti Aminah, S.T., M.T.',
                'description' => 'Pembahasan mendalam tentang array, linked list, stack, queue, dan tree.',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'CS201',
                'name' => 'Basis Data',
                'sks' => 3,
                'lecturer' => 'Rahmat Hidayat, M.Cs.',
                'description' => 'Konsep RDBMS, normalisasi, dan perancangan ERD serta SQL dasar.',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'WEB301',
                'name' => 'Pemrograman Web Lanjut',
                'sks' => 4,
                'lecturer' => 'Fajar Nugraha, S.Kom., M.Kom.',
                'description' => 'Membangun aplikasi web dinamis menggunakan Framework Laravel dan React.',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'AI401',
                'name' => 'Kecerdasan Buatan',
                'sks' => 3,
                'lecturer' => 'Prof. Dr. Eko Prasetyo',
                'description' => 'Pengantar AI, Machine Learning, dan Jaringan Syaraf Tiruan.',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'NET202',
                'name' => 'Jaringan Komputer',
                'sks' => 3,
                'lecturer' => 'Andi Wijaya, S.T., M.Eng.',
                'description' => 'Konsep layer OSI, TCP/IP, routing, dan switching.',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'SYS303',
                'name' => 'Sistem Operasi',
                'sks' => 3,
                'lecturer' => 'Dian Kartika, M.T.',
                'description' => 'Manajemen memori, proses, thread, dan sistem file pada Linux.',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'UIUX402',
                'name' => 'Desain Antarmuka (UI/UX)',
                'sks' => 2,
                'lecturer' => 'Galih Pratama, S.Sn., M.Ds.',
                'description' => 'Prinsip desain user interface dan user experience research.',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'SEC405',
                'name' => 'Keamanan Siber',
                'sks' => 3,
                'lecturer' => 'Bayu Setiawan, M.Kom.',
                'description' => 'Teknik pengamanan sistem, kriptografi, dan ethical hacking.',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'MATH105',
                'name' => 'Matematika Diskrit',
                'sks' => 3,
                'lecturer' => 'Dr. Lestari, M.Si.',
                'description' => 'Logika matematika, himpunan, relasi, fungsi, dan teori graf.',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'SOFT305',
                'name' => 'Rekayasa Perangkat Lunak',
                'sks' => 4,
                'lecturer' => 'Ir. Bambang S., M.Kom.',
                'description' => 'Metodologi pengembangan software, SDLC, Agile, dan Scrum.',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'MOB404',
                'name' => 'Pemrograman Mobile',
                'sks' => 4,
                'lecturer' => 'Citra Dewi, S.Kom., M.T.',
                'description' => 'Membuat aplikasi Android/iOS menggunakan Flutter.',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'ENT501',
                'name' => 'Technopreneurship',
                'sks' => 2,
                'lecturer' => 'Hendra Gunawan, S.E., M.M.',
                'description' => 'Membangun startup teknologi dan model bisnis digital.',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'IOT406',
                'name' => 'Internet of Things',
                'sks' => 3,
                'lecturer' => 'Dani Firmansyah, M.T.',
                'description' => 'Integrasi sensor, mikrokontroler, dan cloud computing.',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'CLOUD407',
                'name' => 'Cloud Computing',
                'sks' => 3,
                'lecturer' => 'Eka Saputra, M.Kom.',
                'description' => 'Layanan AWS, Azure, Google Cloud dan deployment aplikasi.',
                'category' => 'Peminatan',
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}