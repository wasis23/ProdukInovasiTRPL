<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Setting;
use App\Models\SliderImage;
use App\Models\StudentProject;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@trpl.id'],
            [
                'name' => 'Admin TRPL',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Create Categories
        $categories = [
            [
                'name' => 'Website',
                'slug' => 'website'
            ],
            [
                'name' => 'IoT (Internet of Things)',
                'slug' => 'iot'
            ],
            [
                'name' => 'Games',
                'slug' => 'games'
            ]
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name']]
            );
        }

        // 3. Ensure public products directory exists
        Storage::disk('public')->makeDirectory('products');

        // Helper to generate placeholder image
        $generatePlaceholder = function ($filename, $text, $bgColor) {
            $path = Storage::disk('public')->path('products/' . $filename);
            if (file_exists($path)) {
                return 'products/' . $filename;
            }

            // Create image
            $width = 800;
            $height = 500;
            $image = imagecreatetruecolor($width, $height);
            
            // Background
            $r = hexdec(substr($bgColor, 1, 2));
            $g = hexdec(substr($bgColor, 3, 2));
            $b = hexdec(substr($bgColor, 5, 2));
            $color = imagecolorallocate($image, $r, $g, $b);
            imagefill($image, 0, 0, $color);
            
            // Text color (White)
            $textColor = imagecolorallocate($image, 255, 255, 255);
            
            // Draw dummy text lines
            imagestring($image, 5, 50, 200, $text, $textColor);
            imagestring($image, 4, 50, 230, "TRPL Innovation Showcase Product", $textColor);
            
            imagejpeg($image, $path);
            imagedestroy($image);
            
            return 'products/' . $filename;
        };

        // 4. Create Sample Products
        
        // Product 1: Website
        $p1 = Product::updateOrCreate(
            ['slug' => 'smart-campus-portal'],
            [
                'category_id' => $categoryModels['website']->id,
                'title' => 'Smart Campus Portal D4 TRPL',
                'description' => '<p><strong>Smart Campus Portal</strong> adalah platform akademik terintegrasi yang memudahkan mahasiswa dan dosen dalam berinteraksi. Sistem ini mencakup modul administrasi nilai, KRS online, dashboard bimbingan tugas akhir, serta analisis statistik performa mahasiswa berbasis AI.</p><p>Fitur utama:</p><ul><li>Single Sign On (SSO)</li><li>Sistem KRS Interaktif Real-time</li><li>AI Predictor kelulusan mahasiswa</li><li>Desain responsif mobile-friendly</li></ul>',
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'live_preview_url' => 'https://laravel.com',
            ]
        );
        $img1 = $generatePlaceholder('website_1.jpg', 'Smart Campus Portal', '#4f46e5');
        ProductImage::updateOrCreate(
            ['product_id' => $p1->id, 'image_path' => $img1],
            []
        );

        // Product 2: IoT
        $p2 = Product::updateOrCreate(
            ['slug' => 'agro-smart-greenhouse'],
            [
                'category_id' => $categoryModels['iot']->id,
                'title' => 'AgroSmart Greenhouse System',
                'description' => '<p><strong>AgroSmart Greenhouse System</strong> adalah solusi pertanian cerdas berbasis Internet of Things (IoT) yang dirancang untuk mengontrol parameter lingkungan seperti suhu udara, kelembapan tanah, dan intensitas cahaya secara otomatis.</p><p>Sistem ini menggunakan ESP32 sebagai mikrokontroler utama yang dihubungkan ke server cloud menggunakan protokol MQTT. Petani dapat memantau kondisi tanaman dan mengontrol pompa penyiraman secara real-time melalui aplikasi web.</p>',
                'youtube_url' => 'https://www.youtube.com/watch?v=hN_q-_G6AlM',
                'live_preview_url' => null,
            ]
        );
        $img2a = $generatePlaceholder('iot_1.jpg', 'AgroSmart Greenhouse - Hardware', '#059669');
        $img2b = $generatePlaceholder('iot_2.jpg', 'AgroSmart Greenhouse - Sensors', '#0d9488');
        $img2c = $generatePlaceholder('iot_3.jpg', 'AgroSmart Greenhouse - Dashboard', '#0f766e');
        ProductImage::updateOrCreate(
            ['product_id' => $p2->id, 'image_path' => $img2a],
            []
        );
        ProductImage::updateOrCreate(
            ['product_id' => $p2->id, 'image_path' => $img2b],
            []
        );
        ProductImage::updateOrCreate(
            ['product_id' => $p2->id, 'image_path' => $img2c],
            []
        );

        // Product 3: Games
        $p3 = Product::updateOrCreate(
            ['slug' => 'lost-temple-vr'],
            [
                'category_id' => $categoryModels['games']->id,
                'title' => 'Lost Temple: Virtual Reality Exploration',
                'description' => '<p><strong>Lost Temple: VR Exploration</strong> adalah game petualangan imersif bergenre teka-teki yang dibangun menggunakan Unity Engine. Game ini menempatkan pemain sebagai arkeolog yang menjelajahi kuil kuno yang hilang di tengah hutan hujan tropis.</p><p>Dengan dukungan headset Oculus Quest, pemain dapat berinteraksi secara fisik dengan benda-benda di dalam kuil untuk menyelesaikan teka-teki kuno guna mencari jalan keluar.</p>',
                'youtube_url' => 'https://www.youtube.com/watch?v=V-T0p4Vf-iM',
                'live_preview_url' => null,
            ]
        );
        $img3a = $generatePlaceholder('game_1.jpg', 'Lost Temple VR - Gameplay', '#d97706');
        $img3b = $generatePlaceholder('game_2.jpg', 'Lost Temple VR - Environment', '#b45309');
        ProductImage::updateOrCreate(
            ['product_id' => $p3->id, 'image_path' => $img3a],
            []
        );
        ProductImage::updateOrCreate(
            ['product_id' => $p3->id, 'image_path' => $img3b],
            []
        );

        // 5. Create sample images for the remaining content tables
        foreach (['settings', 'dosens', 'student-projects', 'testimonials', 'slider'] as $directory) {
            Storage::disk('public')->makeDirectory($directory);
        }

        $generateSampleImage = function (string $directory, string $filename, string $text, string $bgColor, int $width, int $height) {
            $relativePath = $directory . '/' . $filename;
            $disk = Storage::disk('public');

            if ($disk->exists($relativePath)) {
                return $relativePath;
            }

            $image = imagecreatetruecolor($width, $height);
            $red = hexdec(substr($bgColor, 1, 2));
            $green = hexdec(substr($bgColor, 3, 2));
            $blue = hexdec(substr($bgColor, 5, 2));
            $background = imagecolorallocate($image, $red, $green, $blue);
            $foreground = imagecolorallocate($image, 255, 255, 255);

            imagefill($image, 0, 0, $background);
            imagestring($image, 5, 20, (int) ($height / 2), $text, $foreground);

            $saved = imagejpeg($image, $disk->path($relativePath), 85);
            imagedestroy($image);

            if (!$saved) {
                throw new \RuntimeException("Unable to create sample image: {$relativePath}");
            }

            return $relativePath;
        };

        $generateSliderImg = function ($filename, $text) {
            $path = Storage::disk('public')->path('slider/' . $filename);
            if (file_exists($path)) {
                return 'slider/' . $filename;
            }

            $width = 1920;
            $height = 1080;
            $image = imagecreatetruecolor($width, $height);
            $bgColor = imagecolorallocate($image, 15, 23, 42); // Dark Slate
            imagefill($image, 0, 0, $bgColor);
            $textColor = imagecolorallocate($image, 255, 255, 255);
            imagestring($image, 5, 800, 500, $text, $textColor);
            imagejpeg($image, $path);
            imagedestroy($image);
            return 'slider/' . $filename;
        };

        // Seed example alumni testimonials
        Testimonial::updateOrCreate(
            ['name' => 'Alumni Contoh 1'],
            [
                'profession' => 'Alumni D4 TRPL | Web Developer',
                'content' => 'Data contoh: pembelajaran berbasis proyek membantu saya memahami proses membangun aplikasi dari perencanaan sampai rilis.',
                'photo_path' => $generateSampleImage('testimonials', 'alumni_contoh_1.jpg', 'Alumni 1', '#b45353', 300, 300),
            ]
        );

        Testimonial::updateOrCreate(
            ['name' => 'Alumni Contoh 2'],
            [
                'profession' => 'Alumni D4 TRPL | QA Engineer',
                'content' => 'Data contoh: praktikum dan kerja tim membuat saya terbiasa menguji fitur, menemukan masalah, dan memperbaikinya secara terstruktur.',
                'photo_path' => $generateSampleImage('testimonials', 'alumni_contoh_2.jpg', 'Alumni 2', '#8f5b38', 300, 300),
            ]
        );

        Testimonial::updateOrCreate(
            ['name' => 'Alumni Contoh 3'],
            [
                'profession' => 'Alumni D4 TRPL | IoT Developer',
                'content' => 'Data contoh: proyek IoT memberi pengalaman menghubungkan perangkat, layanan backend, dan dashboard menjadi satu solusi.',
                'photo_path' => $generateSampleImage('testimonials', 'alumni_contoh_3.jpg', 'Alumni 3', '#5b6b8f', 300, 300),
            ]
        );

        $this->call(DosenSintaSeeder::class);

        $studentProjects = [
            [
                'title' => 'Aplikasi Peminjaman Laboratorium',
                'student_name' => 'Tim Contoh A',
                'angkatan' => '2024',
                'category' => 'Web App',
                'description' => 'Data contoh aplikasi untuk mengelola jadwal, inventaris, dan peminjaman ruang laboratorium.',
                'image' => $generateSampleImage('student-projects', 'peminjaman-lab.jpg', 'Peminjaman Lab', '#4f46e5', 800, 500),
                'demo_url' => 'https://example.com/peminjaman-lab',
            ],
            [
                'title' => 'Sistem Monitoring Kualitas Udara',
                'student_name' => 'Tim Contoh B',
                'angkatan' => '2024',
                'category' => 'IoT',
                'description' => 'Data contoh sistem sensor untuk memantau kualitas udara dan menampilkan hasilnya pada dashboard.',
                'image' => $generateSampleImage('student-projects', 'monitoring-udara.jpg', 'Monitoring Udara', '#0f766e', 800, 500),
                'demo_url' => 'https://example.com/monitoring-udara',
            ],
            [
                'title' => 'Dashboard Analisis Penjualan',
                'student_name' => 'Tim Contoh C',
                'angkatan' => '2023',
                'category' => 'Data Science',
                'description' => 'Data contoh dashboard untuk membantu membaca tren penjualan dan ringkasan performa produk.',
                'image' => $generateSampleImage('student-projects', 'analisis-penjualan.jpg', 'Analisis Penjualan', '#b45309', 800, 500),
                'demo_url' => 'https://example.com/analisis-penjualan',
            ],
        ];

        foreach ($studentProjects as $project) {
            StudentProject::updateOrCreate(['title' => $project['title']], $project);
        }

        // Seed slider images
        SliderImage::updateOrCreate(
            ['title' => 'Pameran Karya Inovasi Mahasiswa D4 TRPL'],
            [
                'image_path' => $generateSliderImg('slide_1.jpg', 'Karya Inovasi D4 TRPL'),
                'focus_x' => 50,
                'focus_y' => 50,
                'description' => 'Menampilkan produk-produk teknologi terbaik hasil karya mahasiswa rekayasa perangkat lunak.',
            ]
        );

        SliderImage::updateOrCreate(
            ['title' => 'Pengembangan Internet of Things (IoT)'],
            [
                'image_path' => $generateSliderImg('slide_2.jpg', 'Smart IoT Projects'),
                'focus_x' => 50,
                'focus_y' => 50,
                'description' => 'Solusi pertanian cerdas dan sistem otomatisasi terintegrasi berbasis IoT.',
            ]
        );

        SliderImage::updateOrCreate(
            ['title' => 'Teknologi Virtual Reality dan Game Interaktif'],
            [
                'image_path' => $generateSliderImg('slide_3.jpg', 'Interactive VR & Games'),
                'focus_x' => 50,
                'focus_y' => 50,
                'description' => 'Pengembangan game petualangan imersif dan simulasi VR menggunakan Unity Engine.',
            ]
        );

        $setting = Setting::getSolo();
        $settingDefaults = [
            'tentang_title' => 'Membangun solusi digital yang relevan',
            'tentang_description' => 'Data contoh profil Program Studi D4 Teknologi Rekayasa Perangkat Lunak yang berfokus pada rekayasa perangkat lunak, kecerdasan buatan, dan solusi digital.',
            'tentang_image' => $generateSampleImage('settings', 'tentang-trpl.jpg', 'Tentang TRPL', '#7f1d1d', 1200, 800),
            'tefa_title' => 'Inovasi lahir dari pembelajaran berbasis industri',
            'tefa_description' => 'Data contoh Teaching Factory TRPL yang menghubungkan pembelajaran akademik dengan praktik produksi dan kebutuhan industri.',
            'tefa_image' => $generateSampleImage('settings', 'tefa-trpl.jpg', 'Teaching Factory', '#1e3a8a', 1200, 800),
        ];

        foreach ($settingDefaults as $field => $defaultValue) {
            $setting->{$field} = $setting->{$field} ?: $defaultValue;
        }

        $setting->save();

        $this->call(NewsDemoSeeder::class);
    }
}
