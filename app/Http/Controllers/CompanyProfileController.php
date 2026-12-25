<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CompanyProfileController extends Controller
{
    public function index(): View
    {
        return view('welcome', [
            'profile' => $this->profileData(),
        ]);
    }

    public function showPortfolio(string $slug): View
    {
        $profile = $this->profileData();
        $project = collect($profile['portfolio'])->firstWhere('id', $slug);

        abort_unless($project !== null, 404);

        $profile['activeProject'] = $project;

        return view('welcome', [
            'profile' => $profile,
            'pageTitle' => $project['title'].' — Rayaji Studio',
            'pageDescription' => $project['summary'],
        ]);
    }

    private function profileData(): array
    {
        return [
            'brand' => [
                'name' => 'Rayaji Studio',
                'wordmarkPrimary' => 'RAYAJI',
                'wordmarkSecondary' => 'STUDIO',
                'headline' => 'Solusi IT Terpadu: Dari Coding, AI Bot, Hingga Infrastruktur Jaringan',
                'description' => 'Membantu mahasiswa, UMKM, dan bisnis lokal menyelesaikan tugas pemrograman, pembuatan website, bot AI, portofolio digital, hingga instalasi CCTV & jaringan Access Point (AP).',
                'footerTagline' => 'Solusi IT terpadu untuk kebutuhan digital dan infrastruktur Anda.',
                'copyright' => '© 2026 Rayaji Studio. All rights reserved.',
                'trustPoints' => [
                    'Pengerjaan Tepat Waktu',
                    'Kode Bersih & Dokumentasi',
                    'Harga Bersahabat',
                ],
                'ctaDisplay' => '0895-4014-73163',
                'whatsappNumber' => '0895401473163',
                'logos' => [
                    'clean' => '/brand/logo/clean_logo',
                    'cleanLight' => '/brand/logo/clean_logo_light',
                ],
                'heroImage' => '/images/hero-isometric.webp',
                'heroImageDark' => '/images/hero-isometric-dark.webp',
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
                    'id' => 'inventarisku',
                    'title' => 'InventarisKu — Manajemen Aset IT',
                    'badge' => 'Web App',
                    'accent' => 'blue',
                    'category' => 'web-bot',
                    'featured' => true,
                    'year' => '2026',
                    'image' => '/images/portfolio/inku/dashboard.webp',
                    'summary' => 'Sistem web untuk pencatatan aset IT multi-lokasi, jadwal maintenance preventif, dan monitoring stok operasional dalam satu dashboard.',
                    'description' => 'Dirancang untuk membantu tim IT memantau kondisi perangkat kantor, mengatur jadwal perawatan berkala, hingga mengelola stok tinta dan dokumen serah terima aset secara terpusat.',
                    'techStack' => [
                        'Laravel',
                        'Tailwind CSS',
                        'Alpine.js',
                        'QR Code & PDF',
                    ],
                    'highlights' => [
                        'Dashboard analitik total aset, kondisi perangkat, dan sebaran lokasi',
                        'Pendataan komputer, printer, dan smartphone dengan QR Code serta export PDF/CSV',
                        'Kalender & matriks penjadwalan maintenance preventif tahunan',
                        'Dokumen serah terima aset berbasis PDF dengan tanda tangan digital',
                        'Monitoring stok tinta, consumable, sparepart, serta asisten AI internal',
                    ],
                    'gallery' => [
                        [
                            'src' => '/images/portfolio/inku/dashboard.webp',
                            'title' => 'Dashboard Analitik',
                            'caption' => 'Ringkasan total aset, kondisi perangkat, dan sebaran unit per lokasi.',
                        ],
                        [
                            'src' => '/images/portfolio/inku/asset.webp',
                            'title' => 'Daftar Aset IT',
                            'caption' => 'Pendataan komputer & laptop dengan filter cepat, QR Code, dan export PDF/CSV.',
                        ],
                        [
                            'src' => '/images/portfolio/inku/maintenance.webp',
                            'title' => 'Jadwal Maintenance',
                            'caption' => 'Kalender bulanan dan matriks rencana maintenance preventif tahunan.',
                        ],
                        [
                            'src' => '/images/portfolio/inku/ai-bot.webp',
                            'title' => 'Asisten AI & Bot',
                            'caption' => 'Bot AI internal untuk tanya status aset instan dan laporan stok tinta harian otomatis.',
                        ],
                    ],
                ],
                [
                    'id' => 'ancr-coffee',
                    'title' => 'ANCR Coffee — Self-Ordering & Cafe System',
                    'badge' => 'Web App & PWA',
                    'accent' => 'espresso',
                    'category' => 'web-bot',
                    'featured' => true,
                    'year' => '2026',
                    'image' => '/images/portfolio/ancr/landing.webp',
                    'summary' => 'Website kedai kopi sekaligus sistem pemesanan mandiri berbasis PWA yang terhubung dengan antrean barista, QRIS, dan panel admin.',
                    'description' => 'Dibangun untuk mempercepat pengalaman pesan kopi tanpa antre — mulai dari halaman katalog pelanggan, layar antrean barista dengan cetak label cup thermal, hingga manajemen menu dan promo.',
                    'techStack' => [
                        'Laravel',
                        'Inertia.js',
                        'Vue 3',
                        'Tailwind CSS',
                        'Midtrans QRIS',
                    ],
                    'highlights' => [
                        'Landing page brand dan aplikasi pemesanan mandiri pelanggan (PWA)',
                        'Layar tablet Barista POS untuk antrean real-time & cetak label otomatis',
                        'Pembayaran QRIS otomatis (Midtrans) dengan opsi backup QR statis',
                        'Editor drag-and-drop label cup thermal 4×3 cm sinkron ke tablet barista',
                        'Manajemen menu, diskon global, promo pop-up, push notification, & laporan',
                    ],
                    'gallery' => [
                        [
                            'src' => '/images/portfolio/ancr/landing.webp',
                            'title' => 'Landing Page',
                            'caption' => 'Halaman profil kedai kopi artisan dengan akses langsung ke pemesanan mandiri.',
                        ],
                        [
                            'src' => '/images/portfolio/ancr/customer.webp',
                            'title' => 'Tampilan Pelanggan',
                            'caption' => 'Aplikasi PWA pelanggan untuk memilih menu favorit, kustomisasi, dan pesan tanpa antre.',
                        ],
                        [
                            'src' => '/images/portfolio/ancr/barista.webp',
                            'title' => 'Layar Barista POS',
                            'caption' => 'Papan antrean 3 kolom (Baru, Dibuat, Siap Diambil) terhubung ke printer thermal.',
                        ],
                        [
                            'src' => '/images/portfolio/ancr/menu.webp',
                            'title' => 'Manajemen Menu',
                            'caption' => 'Pengelolaan katalog produk, varian rasa, ketersediaan, dan diskon global.',
                        ],
                        [
                            'src' => '/images/portfolio/ancr/settings.webp',
                            'title' => 'Desain Label Cup',
                            'caption' => 'Editor drag-and-drop stiker cup 4×3 cm yang sinkron otomatis ke tablet barista.',
                        ],
                    ],
                ],
                [
                    'id' => 'program-masjid',
                    'title' => 'Program Masjid — Sistem Manajemen Pendidikan',
                    'badge' => 'Web App',
                    'accent' => 'emerald',
                    'category' => 'web-bot',
                    'featured' => true,
                    'year' => '2026',
                    'image' => '/images/portfolio/masjid/dashboard.webp',
                    'summary' => 'Sistem informasi berbasis web untuk mengelola data wilayah, masjid, kelas bimbingan, santri, pengajar/asatidz, hingga rekap statistik dan laporan PDF.',
                    'description' => 'Dirancang untuk mempermudah pengelolaan kegiatan pendidikan di berbagai masjid secara terpusat — mulai dari pemetaan daerah dan masjid penyelenggara, pendataan kelas, profil santri dan asatidz, hingga grafik analitik dan export laporan PDF.',
                    'techStack' => [
                        'Laravel',
                        'Tailwind CSS',
                        'Chart.js',
                        'DomPDF',
                    ],
                    'highlights' => [
                        'Dashboard statistik jumlah daerah, masjid, kelas, murid, dan pengajar',
                        'Grafik perbandingan jumlah murid per masjid serta daftar Top 5 masjid teraktif',
                        'Pengelolaan hierarki data wilayah (Daerah, Masjid, dan Kelas bimbingan)',
                        'Direktori data murid/santri dengan profil, foto, dan penempatan kelas',
                        'Manajemen data pengajar/asatidz, hak akses pengguna, dan export laporan PDF',
                    ],
                    'gallery' => [
                        [
                            'src' => '/images/portfolio/masjid/dashboard.webp',
                            'title' => 'Dashboard Analitik',
                            'caption' => 'Ringkasan data daerah, masjid, kelas, murid, pengajar, grafik sebaran, dan top 5 masjid teraktif.',
                        ],
                        [
                            'src' => '/images/portfolio/masjid/masjid.webp',
                            'title' => 'Data Masjid & Wilayah',
                            'caption' => 'Pengelolaan daftar masjid penyelenggara lengkap dengan filter daerah, pengurutan, dan pencarian.',
                        ],
                        [
                            'src' => '/images/portfolio/masjid/murid.webp',
                            'title' => 'Data Murid / Santri',
                            'caption' => 'Pendataan profil santri, foto, dan penempatan kelas bimbingan di setiap masjid.',
                        ],
                        [
                            'src' => '/images/portfolio/masjid/pengajar.webp',
                            'title' => 'Data Pengajar / Asatidz',
                            'caption' => 'Direktori pengajar/asatidz beserta kontak aktif dan alokasi kelas bimbingan.',
                        ],
                    ],
                ],
                [
                    'id' => 'hermes-ai-agent',
                    'title' => 'Hermes AI Agent + 9Router — Asisten AI WhatsApp & Server',
                    'badge' => 'AI Bot & Otomasi',
                    'accent' => 'cyan',
                    'category' => 'web-bot',
                    'featured' => true,
                    'year' => '2026',
                    'image' => '/images/portfolio/hermes/whatsapp-assistant.webp',
                    'summary' => 'Setup dan integrasi Hermes Agent dengan 9Router di server Linux untuk menghadirkan asisten AI pribadi berbasis WhatsApp dengan akses file, RAG Obsidian, dan otomasi tool.',
                    'description' => 'Konfigurasi penuh Hermes Agent dan routing model AI melalui 9Router pada server Linux sehingga pengguna dapat berinteraksi langsung lewat WhatsApp — membaca dan mencari catatan Obsidian sebagai knowledge base (RAG), menjalankan otomasi file, hingga memanfaatkan berbagai skill AI secara mandiri.',
                    'techStack' => [
                        'Hermes Agent',
                        '9Router',
                        'WhatsApp Integration',
                        'Linux Server',
                        'Obsidian RAG',
                    ],
                    'highlights' => [
                        'Deployment Hermes Agent di server Linux lengkap dengan 19 tool dan 40 skill aktif',
                        'Integrasi routing LLM melalui 9Router agar fleksibel berpindah model AI',
                        'Koneksi langsung ke WhatsApp untuk asisten AI pribadi yang responsif 24/7',
                        'Akses langsung ke folder catatan / Obsidian Vault (read, write, search) sebagai RAG',
                        'Dukungan otomasi browser, eksekusi kode, manajemen memori, dan alur kerja harian',
                    ],
                    'gallery' => [
                        [
                            'src' => '/images/portfolio/hermes/whatsapp-assistant.webp',
                            'title' => 'Asisten AI di WhatsApp',
                            'caption' => 'Percakapan langsung dengan asisten AI via WhatsApp yang mampu membaca dan mencari catatan lokal sebagai RAG.',
                        ],
                        [
                            'src' => '/images/portfolio/hermes/hermes-cli.webp',
                            'title' => 'Hermes Agent CLI & Tools',
                            'caption' => 'Tampilan terminal Hermes Agent di server dengan 19 tool aktif (browser, file, code, memory) dan 40 skill terpasang.',
                        ],
                    ],
                ],
                [
                    'id' => 'cek-keaslian-produk',
                    'title' => 'Sistem Pengecekan Keaslian Produk (ERD, CDM, PDM & Web)',
                    'badge' => 'Joki Tugas • Web & DB',
                    'accent' => 'blue',
                    'category' => 'joki-tugas',
                    'featured' => true,
                    'year' => '2026',
                    'image' => '/images/portfolio/tugas/cek-produk-admin.webp',
                    'summary' => 'Tugas akhir basis data dan pemrograman web untuk verifikasi keaslian produk (ori/palsu) berdasarkan serial number, lengkap dengan ERD, CDM, PDM, dan web 3 role.',
                    'description' => 'Dirancang mulai dari pemodelan basis data relasional (ERD, CDM, dan PDM untuk entitas produk, batch, dataprint, operator, dan customer) hingga implementasi aplikasi web PHP & MySQL dengan tiga hak akses: User untuk cek serial produk, Operator untuk input batch & serialisasi, serta Admin untuk monitoring produksi.',
                    'techStack' => [
                        'PHP & MySQL',
                        'ERD / CDM / PDM',
                        'Multi-Role Auth',
                        'Serial Verification',
                    ],
                    'highlights' => [
                        'Perancangan basis data lengkap dari ERD, CDM, hingga PDM beserta relasi antar entitas',
                        'Halaman User untuk verifikasi keaslian produk (ori/palsu) via Serial Number beserta detail NIE, MFG, EXP, & lokasi',
                        'Panel Operator untuk membuat batch produksi baru dan input serial number secara bertahap',
                        'Dashboard Admin monitoring produksi & serialisasi dengan pencarian, toggle kolom dinamis, & paginasi',
                        'Fitur manajemen akun Operator, Customer, serta pencarian & edit data batch produksi',
                    ],
                    'gallery' => [
                        [
                            'src' => '/images/portfolio/tugas/cek-produk-admin.webp',
                            'title' => 'Dashboard Produksi Admin',
                            'caption' => 'Monitoring batch, produk, dan serialisasi dengan filter pencarian, pilihan kolom dinamis, dan paginasi.',
                        ],
                        [
                            'src' => '/images/portfolio/tugas/cek-produk-user.webp',
                            'title' => 'Halaman Cek Keaslian Produk (User)',
                            'caption' => 'Validasi serial number produk yang menampilkan status Produk Asli, NIE, tanggal produksi, kadaluarsa, & lokasi.',
                        ],
                        [
                            'src' => '/images/portfolio/tugas/cek-produk-operator.webp',
                            'title' => 'Panel Input Batch & Serial (Operator)',
                            'caption' => 'Antarmuka operator untuk mengaktifkan batch produksi dan mencatat serial number produk.',
                        ],
                        [
                            'src' => '/images/portfolio/tugas/cek-produk-erd.webp',
                            'title' => 'Diagram ERD Basis Data',
                            'caption' => 'Pemodelan Entity Relationship Diagram untuk entitas produk, batch, dataprint, operator, dan customer.',
                        ],
                        [
                            'src' => '/images/portfolio/tugas/cek-produk-pdm.webp',
                            'title' => 'Physical Data Model (PDM)',
                            'caption' => 'Struktur tabel fisik beserta primary key, foreign key, dan tipe data siap implementasi di MySQL.',
                        ],
                    ],
                ],
                [
                    'id' => 'tugas-routing-cisco',
                    'title' => 'Simulasi Routing Static & Dynamic (RIP, EIGRP, OSPF) — Cisco',
                    'badge' => 'Joki Tugas • Jaringan',
                    'accent' => 'cyan',
                    'category' => 'joki-tugas',
                    'featured' => true,
                    'year' => '2026',
                    'image' => '/images/portfolio/tugas/routing-dynamic-skema1.webp',
                    'summary' => 'Pengerjaan tugas praktikum jaringan Cisco Packet Tracer mencakup konfigurasi Routing Static dan Routing Dynamic (RIP, EIGRP, OSPF) pada berbagai skema topologi multi-router.',
                    'description' => 'Menyelesaikan rangkaian skenario routing jaringan di Cisco Packet Tracer beserta laporan langkah konfigurasi — meliputi pengamanan akses router (console, secret, vty), pengalamatan IP multi-subnet, pemilihan jalur terdekat pada Routing Static, serta implementasi protokol RIP, EIGRP (AS 100), dan OSPF pada topologi hingga 5 router.',
                    'techStack' => [
                        'Cisco Packet Tracer',
                        'Routing Static',
                        'RIP & EIGRP',
                        'OSPF Multi-Router',
                    ],
                    'highlights' => [
                        'Pengamanan akses router menggunakan password console, enable secret, dan akses vty (telnet)',
                        'Konfigurasi Routing Static pada topologi 3 hingga 4 router dengan optimasi pemilihan jalur terdekat',
                        'Implementasi Routing Dynamic menggunakan protokol RIP, EIGRP (AS 100), dan OSPF (Area 0)',
                        'Pengujian interkoneksi pada topologi 5 router OSPF beserta verifikasi ping antar klien & router',
                        'Dokumentasi laporan rapi langkah demi langkah mulai dari konfigurasi CLI hingga bukti ping 0% loss',
                    ],
                    'gallery' => [
                        [
                            'src' => '/images/portfolio/tugas/routing-dynamic-skema1.webp',
                            'title' => 'Topologi Routing Dynamic (RIP / EIGRP / OSPF)',
                            'caption' => 'Skema jaringan 3 router dan 4 switch yang diuji menggunakan protokol routing RIP, EIGRP, dan OSPF.',
                        ],
                        [
                            'src' => '/images/portfolio/tugas/routing-ospf-5router.webp',
                            'title' => 'Topologi Dynamic OSPF 5 Router',
                            'caption' => 'Interkoneksi 5 router dalam satu area OSPF dengan link serial antar router dan verifikasi ping penuh.',
                        ],
                        [
                            'src' => '/images/portfolio/tugas/routing-static-1.webp',
                            'title' => 'Topologi Routing Static (3 Router)',
                            'caption' => 'Konfigurasi routing statis antar 3 segmen jaringan (192.168.1.0, 28.168.1.0, dan 172.168.0.0).',
                        ],
                        [
                            'src' => '/images/portfolio/tugas/routing-static-2.webp',
                            'title' => 'Topologi Routing Static (Optimasi Jalur)',
                            'caption' => 'Penentuan next-hop statis melalui jalur terpendek antar router untuk efisiensi pengiriman paket.',
                        ],
                    ],
                ],
                [
                    'id' => 'perbaikan-infrastruktur-kost',
                    'title' => 'Perbaikan Infrastruktur CCTV & Access Point Kost',
                    'badge' => 'CCTV & Jaringan',
                    'accent' => 'blue',
                    'category' => 'cctv-ap',
                    'featured' => true,
                    'year' => '2026',
                    'image' => '/images/portfolio/cctv-ap/kost-rehab-ruijie.webp',
                    'summary' => 'Audit lapangan, perapian jalur kabel, perbaikan kamera CCTV mati, serta optimalisasi Switch & 9 Access Point Ruijie Reyee agar jaringan kost kembali stabil.',
                    'description' => 'Menangani rehabilitasi menyeluruh infrastruktur jaringan dan CCTV pada bangunan kost — meliputi penggantian konektor BNC/RJ45 yang bermasalah, pembenahan power supply kamera, perapian switch core dan 9 unit Access Point Ruijie Reyee (RAP2200) hingga seluruh perangkat kembali sinkron dan stabil.',
                    'techStack' => [
                        'Ruijie Reyee Cloud',
                        'Switch & 9 AP RAP2200',
                        'CCTV & NVR/DVR',
                        'Troubleshooting LAN',
                    ],
                    'highlights' => [
                        'Audit titik gangguan kabel LAN, konektor BNC/RJ45, serta distribusi power supply CCTV',
                        'Pemulihan Switch Core (ES209GC-P) dan 9 unit Access Point Ruijie RAP2200 hingga seluruhnya Synced',
                        'Perapian panel utama, pelabelan jalur kabel tiap lantai, dan penggantian jalur rusak',
                        'Optimalisasi ulang Access Point agar jangkauan Wi-Fi tiap kamar dan ruang bersama merata',
                        'Sinkronisasi ulang akses pemantauan CCTV langsung dari smartphone pemilik kost',
                    ],
                    'gallery' => [
                        [
                            'src' => '/images/portfolio/cctv-ap/kost-rehab-ruijie.webp',
                            'title' => 'Monitoring Ruijie Cloud (Switch & 9 AP)',
                            'caption' => 'Status 10 perangkat aktif & tersinkronisasi (Switch-Core ES209GC-P dan 9 AP RAP2200) pasca perbaikan.',
                        ],
                    ],
                ],
                [
                    'id' => 'jaringan-kost-surabaya-load-balancing',
                    'title' => 'Pembangunan Jaringan Kost Surabaya — CCTV, AP & Load Balancing',
                    'badge' => 'Jaringan & MikroTik',
                    'accent' => 'cyan',
                    'category' => 'cctv-ap',
                    'featured' => true,
                    'year' => '2026',
                    'image' => '/images/portfolio/cctv-ap/kost-sby-ruijie.webp',
                    'summary' => 'Pembangunan jaringan kost dari nol di Surabaya: 12 perangkat Ruijie Reyee (AP RAP2260), CCTV, MikroTik Load Balancing Dual-ISP (Telkom & XL), dan remote ZeroTier.',
                    'description' => 'Merancang dan membangun seluruh infrastruktur jaringan kost di Surabaya mulai dari nol — menggabungkan dua koneksi ISP (Telkom & XL) dengan MikroTik Load Balancing (Mangle) dan failover otomatis, mengelola 8 Access Point Ruijie RAP2260 + Gateway di Ruijie Cloud, serta mengintegrasikan sistem CCTV.',
                    'techStack' => [
                        'MikroTik Load Balancing',
                        'Ruijie Reyee (RAP2260)',
                        'Dual-ISP (Telkom & XL)',
                        'ZeroTier & Firewall Mangle',
                    ],
                    'highlights' => [
                        'Perancangan dan penarikan kabel LAN terstruktur dari panel utama ke seluruh lantai kost',
                        'Konfigurasi MikroTik Load Balancing Dual-ISP (Telkom & XL) menggunakan Firewall Mangle & Bypass Local',
                        'Deployment 12 perangkat Ruijie Reyee (Gateway, 8 AP RAP2260, & Home Router) termonitor via cloud',
                        'Integrasi akses remote maintenance menggunakan ZeroTier untuk pemantauan jarak jauh',
                        'Instalasi sistem CCTV multi-titik beserta NVR dan pemantauan real-time via HP',
                    ],
                    'gallery' => [
                        [
                            'src' => '/images/portfolio/cctv-ap/kost-sby-ruijie.webp',
                            'title' => 'Manajemen Perangkat Ruijie Cloud',
                            'caption' => '12 perangkat (Gateway, 8 Access Point RAP2260, dan 3 Home Router) aktif & tersinkronisasi per lantai.',
                        ],
                        [
                            'src' => '/images/portfolio/cctv-ap/kost-sby-interfaces.webp',
                            'title' => 'Interface MikroTik Dual-ISP & ZeroTier',
                            'caption' => 'Monitoring live interface ether1 (Telkom), ether2 (XL), Bridge Client, dan tunnel ZeroTier.',
                        ],
                        [
                            'src' => '/images/portfolio/cctv-ap/kost-sby-mangle.webp',
                            'title' => 'Konfigurasi Firewall Mangle Load Balancing',
                            'caption' => 'Aturan prerouting & output Mangle (mark-connection, mark-routing, Bypass Local) untuk pemerataan beban 2 ISP.',
                        ],
                    ],
                ],
                [
                    'id' => 'instalasi-starlink-perusahaan',
                    'title' => 'Instalasi & Integrasi Starlink Perusahaan',
                    'badge' => 'Infrastruktur & ISP',
                    'accent' => 'espresso',
                    'category' => 'cctv-ap',
                    'featured' => true,
                    'year' => '2026',
                    'image' => '/images/portfolio/cctv-ap/starlink-mikrotik.webp',
                    'summary' => 'Pemasangan perangkat Starlink outdoor perusahaan dan integrasi langsung ke router MikroTik kantor (Dual-WAN Maxindo + Starlink, segmentasi VLAN & CCTV, serta VPN L2TP).',
                    'description' => 'Melaksanakan instalasi Starlink pada lingkungan perusahaan — mulai dari survei titik atap bebas halangan, penarikan kabel rapi ke ruang server, hingga integrasi langsung ke MikroTik kantor berdampingan dengan ISP utama (Maxindo), lengkap dengan pemisahan VLAN divisi, VLAN CCTV, dan akses VPN L2TP.',
                    'techStack' => [
                        'Starlink Enterprise',
                        'MikroTik Dual-WAN',
                        'VLAN & Bridge Segmentation',
                        'L2TP VPN',
                    ],
                    'highlights' => [
                        'Survei obstruksi langit dan pemasangan mounting Starlink outdoor yang kokoh di atap gedung',
                        'Penarikan kabel dari atap ke ruang server menggunakan pelindung conduit yang rapi & kedap air',
                        'Integrasi Starlink (ether2) ke router MikroTik kantor berdampingan dengan ISP Maxindo (ether1)',
                        'Segmentasi jaringan perusahaan menggunakan VLAN (termasuk VLAN khusus CCTV) dan bridge client',
                        'Konfigurasi VPN L2TP untuk kebutuhan remote management dan uji failover koneksi',
                    ],
                    'gallery' => [
                        [
                            'src' => '/images/portfolio/cctv-ap/starlink-mikrotik.webp',
                            'title' => 'Integrasi Interface MikroTik (Maxindo & Starlink)',
                            'caption' => 'Konfigurasi nyata Dual-WAN (ether1 Maxindo & ether2 Starlink), segmentasi VLAN termasuk VLAN CCTV, serta L2TP VPN.',
                        ],
                    ],
                ],
            ],
            'testimonials' => [
                [
                    'quote' => 'Sistem manajemen aset IT dan jadwal maintenance preventifnya sangat membantu tim kami memantau perangkat di berbagai lokasi. Integrasi bot AI untuk cek stok tinta harian juga bikin kerja jauh lebih cepat.',
                    'author' => 'Hendra W.',
                    'role' => 'Koordinator Operasional IT',
                    'badge' => 'Web App & AI Bot',
                    'rating' => 5,
                ],
                [
                    'quote' => 'Alur pesan mandiri lewat HP sampai masuk layar antrean barista berjalan mulus. Fitur desain label cup thermal yang langsung sinkron ke tablet bar bikin antrean jam ramai jadi jauh lebih rapi.',
                    'author' => 'Nadia R.',
                    'role' => 'Pengelola Kedai Kopi',
                    'badge' => 'Self-Ordering & POS',
                    'rating' => 5,
                ],
                [
                    'quote' => 'Aplikasi pendataan daerah, masjid, kelas, santri, dan pengajar sangat mudah dipakai oleh pengurus. Rekap grafik dan export laporan PDF yang dulunya manual sekarang selesai dalam hitungan detik.',
                    'author' => 'Ust. Fajar S.',
                    'role' => 'Pengurus Pendidikan Masjid',
                    'badge' => 'Sistem Informasi Web',
                    'rating' => 5,
                ],
                [
                    'quote' => 'Setup Hermes Agent dengan 9Router di server Linux langsung jalan lancar. Sekarang bisa cari catatan Obsidian sebagai RAG dan jalankan otomasi harian langsung dari WhatsApp kapan saja.',
                    'author' => 'Raka D.',
                    'role' => 'Freelance Developer',
                    'badge' => 'AI Bot & Otomasi',
                    'rating' => 5,
                ],
                [
                    'quote' => 'Sangat terbantu untuk tugas basis data ERD, CDM, PDM sekaligus web cek keaslian produk multi-role. Strukturnya rapi dan mudah dipahami saat demo, sempat tunggu antrean revisi kecil tapi hasilnya memuaskan.',
                    'author' => 'Dimas P.',
                    'role' => 'Mahasiswa Teknik Informatika',
                    'badge' => 'Joki Tugas • Web & DB',
                    'rating' => 4,
                ],
                [
                    'quote' => 'Pengerjaan praktikum Routing Static, RIP, EIGRP, dan OSPF 5 router di Cisco Packet Tracer rapi banget. Semua uji ping 0% loss dan laporannya sudah urut langkah demi langkah.',
                    'author' => 'Bagas A.',
                    'role' => 'Mahasiswa Informatika',
                    'badge' => 'Joki Tugas • Jaringan',
                    'rating' => 5,
                ],
                [
                    'quote' => 'Switch core dan 9 titik Access Point Ruijie yang sebelumnya sering bermasalah sekarang kembali sinkron dan stabil. Jalur kabel dan kamera CCTV juga sudah dirapikan semua.',
                    'author' => 'Bu Rina',
                    'role' => 'Pengelola Kost',
                    'badge' => 'CCTV & Jaringan',
                    'rating' => 5,
                ],
                [
                    'quote' => 'Pemasangan perangkat Ruijie per lantai dan setting MikroTik load balancing 2 ISP di kost sangat terasa bedanya. Wi-Fi merata di semua kamar dan tidak ada lagi keluhan penghuni soal internet putus.',
                    'author' => 'Pak Hendro',
                    'role' => 'Pemilik Kost Surabaya',
                    'badge' => 'Jaringan & MikroTik',
                    'rating' => 5,
                ],
                [
                    'quote' => 'Pemasangan Starlink di atap rapi dan integrasinya ke MikroTik kantor berdampingan dengan ISP utama berjalan lancar. Pembagian VLAN termasuk jalur CCTV dan VPN L2TP langsung beres.',
                    'author' => 'Pak Arif',
                    'role' => 'IT Support Perusahaan',
                    'badge' => 'Starlink & MikroTik',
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
    }

    public function logo(string $variant): BinaryFileResponse
    {
        $allowed = [
            'clean_logo' => 'clean_logo.png',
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
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
