<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CompanyProfileController extends Controller
{
    public function index(): View
    {
        $profile = [
            'brand' => [
                'name' => 'Rayaji Studio',
                'wordmarkPrimary' => 'RAYAJI',
                'wordmarkSecondary' => 'STUDIO',
                'domain' => 'rayajistudio.com',
                'headline' => 'Solusi IT Terpadu: Dari Coding, AI Bot, Hingga Infrastruktur Jaringan',
                'description' => 'Membantu mahasiswa, UMKM, dan bisnis lokal menyelesaikan tugas pemrograman, pembuatan website, bot AI, portofolio digital, hingga instalasi CCTV & jaringan Access Point (AP).',
                'footerTagline' => 'Solusi IT terpadu untuk kebutuhan digital dan infrastruktur Anda.',
                'copyright' => '© 2026 Rayaji Studio. All rights reserved.',
                'trustPoints' => [
                    'Pengerjaan Tepat Waktu',
                    'Kode Bersih & Dokumentasi',
                    'Harga Bersahabat',
                ],
                'ctaLink' => 'https://wa.me/62895401473163?text=Halo%20Rayaji%20Studio%2C%20saya%20ingin%20konsultasi%20terkait%20layanan%20IT.',
                'ctaDisplay' => '0895-4014-73163',
                'whatsappNumber' => '0895401473163',
                'note' => 'Konsultasi gratis • Terima custom project',
                'logos' => [
                    'clean' => '/brand/logo/clean_logo',
                    'full' => '/brand/logo/full_logo',
                    'text' => '/brand/logo/text_logo',
                    'cleanLight' => '/brand/logo/clean_logo_light',
                ],
                'heroImage' => '/images/hero-isometric.jpg',
                'heroImageDark' => '/images/hero-isometric-dark.jpg',
                'posterUrl' => '/images/poster-usaha.jpeg',
            ],
            'services' => [
                [
                    'id' => 'website-portofolio',
                    'title' => 'Website & Portofolio',
                    'lines' => ['Company Profile', 'Landing Page', 'Portofolio Digital'],
                    'icon' => 'web',
                ],
                [
                    'id' => 'ai-bot-otomasi',
                    'title' => 'AI Bot & Otomasi',
                    'lines' => ['Chatbot WA/Telegram', 'Python automation'],
                    'icon' => 'bot',
                ],
                [
                    'id' => 'tugas-kuliah-ti',
                    'title' => 'Tugas Kuliah & Proyek TI',
                    'lines' => ['C, Python, Java, DSA,', 'Basis Data, Laravel'],
                    'icon' => 'academic',
                ],
                [
                    'id' => 'cctv-jaringan-ap',
                    'title' => 'CCTV & Jaringan AP',
                    'lines' => ['Instalasi CCTV', 'Setting Access Point', 'Kabel LAN'],
                    'icon' => 'network',
                ],
            ],
            'portfolio' => [
                [
                    'id' => 'web-umkm',
                    'title' => 'Web Portfolio & Landing Page UMKM',
                    'badge' => 'Web Dev',
                    'category' => 'web-bot',
                    'featured' => true,
                    'image' => '/images/portfolio-web.jpg',
                    'summary' => 'Website company profile dan landing page responsif dengan tampilan profesional untuk meningkatkan kepercayaan pelanggan UMKM.',
                ],
                [
                    'id' => 'ai-chatbot-telegram',
                    'title' => 'AI Chatbot Telegram untuk Sistem Order',
                    'badge' => 'AI Bot',
                    'category' => 'web-bot',
                    'featured' => true,
                    'image' => '/images/portfolio-bot.jpg',
                    'summary' => 'Bot Telegram otomatis berbasis AI untuk melayani tanya-jawab menu, mencatat pesanan, dan mengirim rekap order secara real-time.',
                ],
                [
                    'id' => 'instalasi-cctv-ruko',
                    'title' => 'Instalasi 4 Titik CCTV & Access Point Ruko',
                    'badge' => 'CCTV & Jaringan',
                    'category' => 'cctv-ap',
                    'featured' => true,
                    'image' => '/images/portfolio-cctv.jpg',
                    'summary' => 'Pemasangan 4 kamera CCTV HD dengan monitoring HP, penarikan kabel LAN rapi, serta konfigurasi Access Point Wi-Fi merata di area ruko.',
                ],
                [
                    'id' => 'sistem-tugas-akhir',
                    'title' => 'Sistem Informasi & Dashboard Tugas Akhir',
                    'badge' => 'Tugas/Sistem',
                    'category' => 'tugas-sistem',
                    'featured' => false,
                    'image' => '/images/portfolio-sistem.jpg',
                    'summary' => 'Prototipe aplikasi web full-stack menggunakan Laravel, Vue.js, dan MySQL lengkap dengan ERD, kode bersih, serta dokumentasi siap sidang.',
                ],
            ],
            'testimonials' => [
                [
                    'quote' => 'Sangat terbantu buat tugas akhir Pemrograman Web & Laravel. Penjelasannya detail, kodenya rapi dan ada dokumentasi lengkapnya!',
                    'author' => 'Adrian F.',
                    'role' => 'Mahasiswa Teknik Informatika',
                    'badge' => 'Tugas & Web Dev',
                    'rating' => 5,
                ],
                [
                    'quote' => 'Bikin website landing page & bot WhatsApp orderan untuk UMKM kami cepat banget jadi. Sangat responsif dan harganya bersahabat.',
                    'author' => 'Bu Amalia',
                    'role' => 'Owner Kedai Kopi',
                    'badge' => 'Custom Web & Bot AI',
                    'rating' => 5,
                ],
                [
                    'quote' => 'Instalasi 4 titik CCTV dan setting access point Wi-Fi di ruko lancar, tarikan kabelnya rapi sekali. Rekomendasi buat IT support!',
                    'author' => 'Pak Suryo',
                    'role' => 'Pengelola Ruko',
                    'badge' => 'CCTV & Jaringan AP',
                    'rating' => 5,
                ],
            ],
            'workflow' => [
                [
                    'step' => '1',
                    'title' => 'Brief & Diskusi',
                    'description' => 'Konsultasi kebutuhan & detail tugas/proyek',
                ],
                [
                    'step' => '2',
                    'title' => 'Scope & Estimasi',
                    'description' => 'Kesepakatan biaya, tenggat waktu & deliverables',
                ],
                [
                    'step' => '3',
                    'title' => 'Pengerjaan & Update',
                    'description' => 'Progres berkala, coding/instalasi, uji coba',
                ],
                [
                    'step' => '4',
                    'title' => 'Serah Terima',
                    'description' => 'Dokumentasi lengkap, serah terima & tanya-jawab',
                ],
            ],
        ];

        return view('welcome', [
            'profile' => $profile,
        ]);
    }

    public function logo(string $variant): BinaryFileResponse
    {
        $allowed = [
            'clean_logo' => 'clean_logo.png',
            'full_logo' => 'full_logo.png',
            'text_logo' => 'text_logo.png',
            'clean_logo_light' => 'clean_logo_light.png',
        ];

        abort_unless(isset($allowed[$variant]), 404);

        $path = storage_path('app/private/logo/'.$allowed[$variant]);

        if ($variant === 'clean_logo_light' && ! file_exists($path)) {
            $path = storage_path('app/private/logo/clean_logo.png');
        }

        abort_unless(file_exists($path), 404);

        return response()->file($path, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
