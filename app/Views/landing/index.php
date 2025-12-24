<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundish - Sistem Manajemen Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background: linear-gradient(180deg, #fff7e6 0%, #ffffff 50%, #fff7e6 100%);
        }
    </style>
</head>
<body class="text-slate-700">
    <header class="max-w-6xl mx-auto px-6 py-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-yellow-400 flex items-center justify-center text-white text-xl font-bold">L</div>
            <span class="text-xl font-semibold text-slate-900">Laundish</span>
        </div>
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
            <a href="#home" class="hover:text-yellow-500 transition">HOME</a>
            <a href="#services" class="hover:text-yellow-500 transition">SERVICES</a>
            <a href="#about" class="hover:text-yellow-500 transition">ABOUT US</a>
        </nav>
        <div>
            <a href="<?= site_url('login'); ?>" class="border border-yellow-400 text-yellow-500 font-semibold text-sm px-5 py-2 rounded-full hover:bg-yellow-400 hover:text-white transition">
                Login
            </a>
        </div>
    </header>

    <main id="home" class="max-w-6xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
            <p class="text-5xl font-bold text-slate-900 leading-tight">
                Clean Clothes,
                <span class="text-yellow-500">Fresh Life</span>
            </p>
            <p class="text-base text-slate-600 mt-6 leading-relaxed">
                Professional laundry service for your daily comfort. We provide reliable, high quality laundry care with a fresh touch. From washing to delivery, so you can enjoy more comfort and confidence every day.
            </p>
            
        </div>
        <div class="relative">
            <div class="absolute inset-0 bg-yellow-200 rounded-[32px] translate-x-4 translate-y-4 blur-2xl opacity-70"></div>
            <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=900&q=80" alt="Laundry machine" class="relative rounded-[32px] w-full shadow-2xl border border-yellow-100">
        </div>
    </main>

    <section id="services" class="max-w-6xl mx-auto px-6 py-16">
        <div class="text-center">
            <h2 class="text-3xl font-semibold text-slate-900">Fitur Unggulan</h2>
            <p class="text-sm text-slate-500 mt-3 max-w-2xl mx-auto">Kelola operasional laundry dengan mudah melalui sistem terpadu Laundish. Solusi digital untuk meningkatkan efisiensi dan pengalaman Pengguna.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
            <?php
                $features = [
                    ['icon' => 'ri-time-line', 'title' => 'Manajemen Pesanan Cepat', 'desc' => 'Kelola pesanan masuk dalam satu dashboard yang intuitif dan mudah digunakan.'],
                    ['icon' => 'ri-database-2-line', 'title' => 'Database Pengguna', 'desc' => 'Simpan dan kelola informasi Pengguna dengan aman, termasuk riwayat pesanan dan preferensi.'],
                    ['icon' => 'ri-bar-chart-box-line', 'title' => 'Laporan & Analitik', 'desc' => 'Dapatkan insight mendalam tentang pendapatan bisnis Anda dengan laporan komprehensif dan grafik interaktif.'],
                    ['icon' => 'ri-t-shirt-line', 'title' => 'Layanan Laundry Fleksibel', 'desc' => 'Atur berbagai jenis layanan laundry dengan harga yang dapat disesuaikan sesuai kebutuhan bisnis Anda.'],
                    ['icon' => 'ri-shield-check-line', 'title' => 'Sistem Pembayaran Aman', 'desc' => 'Kelola pembayaran dengan sistem yang aman serta integrasi dengan metode pembayaran multi-channel.'],
                    ['icon' => 'ri-map-pin-time-line', 'title' => 'Tracking Pesanan', 'desc' => 'Pantau status setiap pesanan secara real-time dengan sistem tracking yang transparan.'],
                ];
            ?>
            <?php foreach ($features as $feature): ?>
                <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm hover:shadow-lg transition flex flex-col gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-yellow-100 text-yellow-500 flex items-center justify-center text-xl">
                        <i class="<?= esc($feature['icon']); ?>"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900"><?= esc($feature['title']); ?></h3>
                    <p class="text-sm text-slate-500 leading-relaxed"><?= esc($feature['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="about" class="bg-white py-16">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl font-semibold text-slate-900 text-center">Keuntungan Menggunakan Laundish</h2>
            <p class="text-sm text-slate-500 text-center mt-3 max-w-2xl mx-auto">Tingkatkan operasional bisnis laundry Anda dengan sistem yang modern, aman, dan mudah digunakan.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-10">
                <?php
                    $benefits = [
                        ['title' => 'Efisiensi Operasional', 'desc' => 'Optimalkan proses dari awal hingga akhir, menghemat waktu operasional hingga 70%.'],
                        ['title' => 'Data Aman & Terpercaya', 'desc' => 'Semua data Pengguna dan transaksi tersimpan dengan keamanan berlapis.'],
                        ['title' => 'Peningkatan Pendapatan', 'desc' => 'Kelola layanan dan promosi dengan lebih baik sehingga meningkatkan pendapatan.'],
                        ['title' => 'Laporan Komprehensif', 'desc' => 'Analisis semua metrik pesanan dengan visualisasi yang informatif.'],
                        ['title' => 'Kepuasan Pengguna', 'desc' => 'Layanan lebih cepat dan akurat untuk meningkatkan kepuasan Pengguna.'],
                        ['title' => 'Mudah Digunakan', 'desc' => 'Antarmuka intuitif yang tidak memerlukan pelatihan khusus.'],
                    ];
                ?>
                <?php foreach ($benefits as $benefit): ?>
                    <div class="border border-slate-100 rounded-3xl p-6 hover:border-yellow-300 transition bg-slate-50/50">
                        <h3 class="text-lg font-semibold text-slate-900"><?= esc($benefit['title']); ?></h3>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed"><?= esc($benefit['desc']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="bg-yellow-400 text-white py-16">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-semibold">Siap Mengembangkan Bisnis Laundry Anda?</h2>
            <p class="text-base mt-4 max-w-2xl mx-auto leading-relaxed">Bergabunglah dengan ratusan pemilik laundry yang telah meningkatkan efisiensi bisnis mereka dengan Laundish.</p>
            <a href="<?= site_url('register'); ?>" class="inline-flex items-center justify-center bg-white text-yellow-500 font-semibold text-sm px-6 py-3 rounded-full mt-6 hover:bg-yellow-100 transition">
                Mulai Gratis Sekarang
            </a>
        </div>
    </section>

    <footer class="max-w-6xl mx-auto px-6 py-8 text-sm text-slate-500 text-center">
        © <?= date('Y'); ?> Laundish. All rights reserved.
    </footer>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"/>
</body>
</html>









