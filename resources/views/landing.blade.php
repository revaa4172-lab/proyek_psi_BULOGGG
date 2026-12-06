<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SITERAS – Sistem Informasi Traceability Distribusi Beras | Perum BULOG Kantor Cabang Parepare</title>

    <!-- Google Fonts: Plus Jakarta Sans (selaras dengan halaman Login & Dashboard) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        bulog: {
                            blue: '#1877f2',
                            'blue-soft': '#5693e2',
                            'blue-dark': '#1565c0',
                            navy: '#0c2b54',
                            amber: '#f59e0b',
                            'bg-gray': '#f4f7fb',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }
    </style>
</head>
<body class="font-sans text-slate-800 bg-white antialiased selection:bg-blue-100 selection:text-bulog-navy">

    <!-- Garis Aksen Resmi BULOG (Biru & Kuning/Amber) -->
    <div class="h-1 w-full bg-gradient-to-r from-bulog-navy via-bulog-blue to-bulog-amber"></div>

    <!-- Header / Navbar Resmi (Tanpa Tombol Login Duplikat) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 sm:h-24 flex items-center justify-between gap-4">
            <!-- Identitas & Logo Asli Perum BULOG -->
            <div class="flex items-center gap-3.5 sm:gap-5 min-w-0">
                <img
                    src="{{ asset('assets/images/bulog-logo.png') }}?v=2"
                    alt="Logo Resmi Perum BULOG"
                    class="h-12 sm:h-14 md:h-16 w-auto object-contain shrink-0 bg-transparent"
                >
                <div class="hidden sm:block h-10 w-px bg-slate-200 shrink-0"></div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="font-extrabold tracking-tight text-bulog-navy text-sm sm:text-base leading-tight">
                            SITERAS
                        </span>
                        <span class="hidden md:inline-block h-1.5 w-1.5 rounded-full bg-bulog-amber"></span>
                        <span class="hidden md:inline text-xs font-semibold text-bulog-blue-dark truncate">
                            Perum BULOG Kantor Cabang Parepare
                        </span>
                    </div>
                    <p class="text-[11px] sm:text-xs text-slate-500 truncate leading-tight mt-0.5 md:hidden">
                        Perum BULOG Kantor Cabang Parepare
                    </p>
                    <p class="hidden md:block text-xs text-slate-500 truncate leading-tight mt-0.5">
                        Portal Traceability &amp; Distribusi Beras
                    </p>
                </div>
            </div>

            <!-- Navigasi Teks Ringkas (Desktop) -->
            <nav aria-label="Navigasi halaman" class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600 shrink-0">
                <a href="#fitur" class="hover:text-bulog-blue transition-colors">Fitur Utama</a>
                <a href="#alur" class="hover:text-bulog-blue transition-colors">Alur Penyaluran</a>
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="relative bg-gradient-to-b from-[#eff6ff] via-[#f8fbff] to-white border-b border-slate-100">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                    <!-- Konten Utama Hero -->
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white border border-blue-200/80 px-3.5 py-1.5 shadow-xs mb-5">
                            <span class="h-2 w-2 rounded-full bg-bulog-amber shrink-0"></span>
                            <span class="text-xs sm:text-sm font-semibold text-bulog-navy">
                                Perum BULOG Kantor Cabang Parepare
                            </span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-bulog-navy tracking-tight leading-[1.18] mb-5">
                            Sistem Informasi Traceability Distribusi Beras
                        </h1>

                        <p class="text-slate-600 text-base sm:text-lg leading-relaxed max-w-2xl mb-8">
                            Layanan digital terpadu untuk menelusuri stok dan riwayat distribusi beras dari gudang Perum BULOG hingga agen resmi, menentukan prioritas alokasi kuota secara objektif berbasis metode
                            <strong class="font-semibold text-slate-800">ROC &amp; MOORA</strong>,
                            serta memvalidasi bukti terima pengiriman dan evaluasi kepuasan layanan.
                        </p>

                        <!-- SATU-SATUNYA TOMBOL AKSI (SINGLE CTA) -->
                        <div class="flex flex-col items-start gap-3">
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center gap-2.5 rounded-xl bg-bulog-blue hover:bg-bulog-blue-dark active:bg-bulog-navy text-white font-bold text-base px-9 py-3.5 shadow-lg shadow-blue-600/20 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-blue-200">
                                <span>Login</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                            <p class="text-xs sm:text-sm text-slate-500">
                                Masuk menggunakan akun resmi Petugas BULOG atau Mitra Agen terdaftar.
                            </p>
                        </div>

                        <!-- Ringkasan Pilar Operasional (Non-tombol / Informasi Statis) -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-10 pt-8 border-t border-slate-200/80">
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-bulog-blue-dark">Pelacakan</div>
                                <div class="text-sm font-semibold text-slate-800 mt-1">Batch Gudang ke Agen</div>
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-bulog-blue-dark">Alokasi Kuota</div>
                                <div class="text-sm font-semibold text-slate-800 mt-1">Transparan ROC &amp; MOORA</div>
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-bulog-blue-dark">Akuntabilitas</div>
                                <div class="text-sm font-semibold text-slate-800 mt-1">Bukti Terima &amp; Evaluasi CSAT</div>
                            </div>
                        </div>
                    </div>

                    <!-- Panel Visual Gudang & Ringkasan Alur (Selaras Halaman Login) -->
                    <div class="lg:col-span-5">
                        <div class="rounded-2xl overflow-hidden bg-white border border-slate-200/90 shadow-xl shadow-slate-900/5">
                            <div class="relative h-56 sm:h-64 w-full overflow-hidden">
                                <img
                                    src="{{ asset('assets/images/login-mockup.png') }}"
                                    alt="Gudang Beras Perum BULOG Parepare"
                                    class="w-full h-full object-cover object-center"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-bulog-navy/90 via-bulog-blue-dark/45 to-bulog-blue/20"></div>
                                <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                                    <span class="inline-block text-[11px] font-bold uppercase tracking-wider bg-bulog-amber text-bulog-navy px-2.5 py-1 rounded-md mb-2">
                                        Ketahanan Pangan
                                    </span>
                                    <h2 class="text-lg sm:text-xl font-bold leading-snug">
                                        Transparansi Penyaluran Beras Hulu ke Hilir
                                    </h2>
                                </div>
                            </div>

                            <div class="p-5 sm:p-6 space-y-3.5 bg-white">
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-bulog-blue">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                        </svg>
                                    </span>
                                    <div class="text-sm">
                                        <p class="font-semibold text-slate-800">Identitas Batch &amp; Stok Tercatat</p>
                                        <p class="text-slate-500 text-xs mt-0.5">Setiap karung dan pengiriman terhubung ke kode batch resmi gudang.</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                        </svg>
                                    </span>
                                    <div class="text-sm">
                                        <p class="font-semibold text-slate-800">Prioritas Distribusi Terukur</p>
                                        <p class="text-slate-500 text-xs mt-0.5">Pembobotan kriteria ROC &amp; optimasi kuota MOORA dapat ditelusuri.</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                        </svg>
                                    </span>
                                    <div class="text-sm">
                                        <p class="font-semibold text-slate-800">Dokumentasi &amp; Integritas Data</p>
                                        <p class="text-slate-500 text-xs mt-0.5">Konfirmasi penerimaan dilengkapi bukti foto/video dan evaluasi CSAT.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Section Fitur Utama -->
        <section id="fitur" class="py-14 sm:py-20 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mb-10 sm:mb-12">
                    <span class="text-xs font-bold uppercase tracking-widest text-bulog-blue">Fitur Utama Sistem</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-bulog-navy tracking-tight mt-2">
                        Pengelolaan Distribusi Beras yang Akurat dan Akuntabel
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base mt-3 leading-relaxed">
                        Dirancang untuk mendukung ketepatan penyaluran beras Perum BULOG Kantor Cabang Parepare kepada jaringan agen dan toko resmi.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Fitur 1 -->
                    <article class="rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-bulog-blue-soft/70 hover:shadow-md transition-all">
                        <div class="h-12 w-12 rounded-xl bg-blue-50 text-bulog-blue flex items-center justify-center mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0020.25 18V6A2.25 2.25 0 0018 3.75H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-bulog-navy mb-2.5">
                            Traceability Stok &amp; Batch
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Mencatat identitas setiap batch beras masuk di gudang, memantau stok awal serta stok tersisa secara real-time, dan menelusuri riwayat perjalanan pengiriman hingga ke titik agen penerima.
                        </p>
                    </article>

                    <!-- Fitur 2 -->
                    <article class="rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-bulog-blue-soft/70 hover:shadow-md transition-all">
                        <div class="h-12 w-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-bulog-navy mb-2.5">
                            Sistem Pendukung Keputusan Alokasi (ROC &amp; MOORA)
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Menghitung bobot kepentingan kriteria kebutuhan dengan metode <em>Rank Order Centroid</em> (ROC) dan merumuskan rekomendasi kuota distribusi agen secara objektif melalui metode MOORA.
                        </p>
                    </article>

                    <!-- Fitur 3 -->
                    <article class="rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-bulog-blue-soft/70 hover:shadow-md transition-all">
                        <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-bulog-navy mb-2.5">
                            Validasi Bukti Distribusi &amp; Laporan Resmi
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Mewajibkan dokumentasi foto atau video penerimaan pesanan beserta penilaian kepuasan layanan (CSAT) dari agen, yang terintegrasi dengan rekap laporan resmi berformat PDF.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Section Alur Penyaluran -->
        <section id="alur" class="py-14 sm:py-20 bg-bulog-bg-gray border-t border-slate-200/70">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mb-10 sm:mb-12">
                    <span class="text-xs font-bold uppercase tracking-widest text-bulog-blue">Alur Penyaluran</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-bulog-navy tracking-tight mt-2">
                        Tahapan Distribusi Beras dari Pengajuan hingga Konfirmasi
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base mt-3 leading-relaxed">
                        Setiap tahapan tercatat secara berurutan agar petugas gudang dan mitra agen memiliki rujukan data yang sama.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <!-- Langkah 1 -->
                    <div class="relative rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-bulog-navy text-white font-extrabold text-sm">
                                01
                            </span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tahap 1</span>
                        </div>
                        <h3 class="text-base font-bold text-bulog-navy mb-2">Login Akun</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Admin Perum BULOG dan mitra agen resmi masuk ke sistem sesuai peran dan hak akses yang terdaftar.
                        </p>
                    </div>

                    <!-- Langkah 2 -->
                    <div class="relative rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-bulog-blue text-white font-extrabold text-sm">
                                02
                            </span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tahap 2</span>
                        </div>
                        <h3 class="text-base font-bold text-bulog-navy mb-2">Pengajuan Kebutuhan Agen</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Agen mengirimkan permohonan kebutuhan beras beserta laporan sisa stok toko untuk periode distribusi terkait.
                        </p>
                    </div>

                    <!-- Langkah 3 -->
                    <div class="relative rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-bulog-amber text-bulog-navy font-extrabold text-sm">
                                03
                            </span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tahap 3</span>
                        </div>
                        <h3 class="text-base font-bold text-bulog-navy mb-2">Verifikasi &amp; Pengiriman Gudang</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Petugas memverifikasi pengajuan, menetapkan alokasi kuota berbasis ROC-MOORA, dan menyalurkan batch beras melalui armada resmi.
                        </p>
                    </div>

                    <!-- Langkah 4 -->
                    <div class="relative rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white font-extrabold text-sm">
                                04
                            </span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tahap 4</span>
                        </div>
                        <h3 class="text-base font-bold text-bulog-navy mb-2">Konfirmasi Bukti Terima &amp; Penilaian Layanan</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Agen mengonfirmasi jumlah beras diterima dengan melampirkan dokumentasi foto/video serta mengisi survei kepuasan layanan (CSAT).
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer Resmi Perum BULOG Kantor Cabang Parepare (Logo Transparan Tanpa Background Box) -->
    <footer class="bg-slate-50 text-slate-700 border-t-4 border-bulog-blue">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 pb-7 border-b border-slate-200">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <img
                        src="{{ asset('assets/images/bulog-logo.png') }}?v=2"
                        alt="Perum BULOG"
                        class="h-12 sm:h-14 w-auto object-contain shrink-0 self-start sm:self-center bg-transparent"
                    >
                    <div>
                        <p class="font-bold text-bulog-navy text-sm sm:text-base leading-snug">
                            SITERAS – Perum BULOG Kantor Cabang Parepare
                        </p>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                            Sistem Informasi Traceability Distribusi Beras untuk Ketahanan Pangan Indonesia
                        </p>
                    </div>
                </div>

                <div class="text-xs sm:text-sm text-slate-500 md:text-right">
                    <p class="font-semibold text-bulog-navy">Kantor Cabang Parepare</p>
                    <p class="mt-0.5">Sulawesi Selatan, Indonesia</p>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} Perum BULOG Kantor Cabang Parepare. Seluruh hak cipta dilindungi.</p>
                <p>Portal Resmi Distribusi &amp; Traceability Beras.</p>
            </div>
        </div>
    </footer>

</body>
</html>
