<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Laundish Admin'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"/>
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body class="min-h-screen flex text-slate-700">
<aside class="w-64 bg-white border-r border-slate-200 flex flex-col">
    <div class="px-6 py-8 border-b border-slate-200">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-yellow-400 flex items-center justify-center text-xl font-bold text-white">L</div>
            <div>
                <p class="text-2xl font-semibold text-slate-900">Laundish</p>
                <p class="text-sm text-slate-500">Sistem Informasi Laundry</p>
            </div>
        </div>
    </div>
    <?php
        $active = $active ?? '';
        $user   = session('user') ?? [];
        $role   = $user['role'] ?? 'guest';

        $menu = [
            ['label' => 'Dashboard', 'icon' => 'ri-dashboard-line', 'route' => 'dashboard', 'roles' => ['admin', 'karyawan']],
            ['label' => 'Kelola Pesanan', 'icon' => 'ri-shopping-bag-2-line', 'route' => 'orders', 'roles' => ['admin', 'karyawan']],
            ['label' => 'Layanan Laundry', 'icon' => 'ri-t-shirt-line', 'route' => 'services', 'roles' => ['admin']],
            ['label' => 'Data Pengguna', 'icon' => 'ri-team-line', 'route' => 'customers', 'roles' => ['admin', 'karyawan']],
            ['label' => 'Pembayaran', 'icon' => 'ri-wallet-3-line', 'route' => 'payments', 'roles' => ['admin', 'karyawan']],
            ['label' => 'Laporan', 'icon' => 'ri-bar-chart-2-line', 'route' => 'reports', 'roles' => ['admin']],
        ];
    ?>
    <nav class="flex-1 px-4 py-6 space-y-2">
        <?php foreach ($menu as $item): ?>
            <?php if (!in_array($role, $item['roles'], true)) { continue; } ?>
            <?php $isActive = $active === $item['route']; ?>
            <a href="<?= site_url('admin/' . $item['route']); ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition
               <?= $isActive ? 'bg-yellow-400 text-white shadow' : 'text-slate-600 hover:bg-yellow-50'; ?>">
                <span class="text-lg">
                    <i class="<?= esc($item['icon']); ?>"></i>
                </span>
                <?= esc($item['label']); ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="px-6 py-6 border-t border-slate-200">
        <div class="text-sm text-slate-500 mb-2">
            <?= esc($user['name'] ?? '-'); ?> (<?= esc($role); ?>)
        </div>
        <a href="<?= site_url('logout'); ?>" class="flex items-center gap-3 text-sm font-medium text-rose-500 hover:text-rose-600 transition">
            <span class="text-lg"><i class="ri-logout-circle-r-line"></i></span>
            Logout
        </a>
    </div>
</aside>
<main class="flex-1 min-h-screen overflow-y-auto">
    <header class="bg-white border-b border-slate-200 px-10 py-6">
        <h1 class="text-3xl font-semibold text-slate-900"><?= esc($pageTitle ?? ''); ?></h1>
        <?php if (!empty($pageSubtitle)): ?>
            <p class="text-sm text-slate-500 mt-1"><?= esc($pageSubtitle); ?></p>
        <?php endif; ?>
    </header>
    <section class="p-10">
        <?= $this->renderSection('content'); ?>
    </section>
</main>

</body>
</html>


