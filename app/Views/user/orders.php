<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Status Pesanan'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"/>
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background-color: #f7f7f7; }
    </style>
</head>
<body class="min-h-screen">
    <header class="bg-white shadow-sm border-b border-slate-100">
        <div class="max-w-5xl mx-auto px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-yellow-400 text-white font-bold text-lg flex items-center justify-center">L</div>
                <div>
                    <p class="text-lg font-semibold text-slate-900">Laundish</p>
                    <p class="text-xs text-slate-500">Pantau status pesanan Anda</p>
                </div>
            </div>
            <div class="flex items-center gap-3 text-sm text-slate-600">
                <span class="font-semibold text-slate-800"><?= esc($user['name'] ?? 'Member'); ?></span>
                <a href="<?= site_url('logout'); ?>" class="inline-flex items-center gap-1 text-rose-500 hover:text-rose-600">
                    <i class="ri-logout-circle-r-line"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-10 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Status Pesanan</h1>
                <p class="text-sm text-slate-500">Perubahan status diperbarui langsung oleh admin (pending, proses, selesai).</p>
            </div>
            <button onclick="location.reload()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                <i class="ri-refresh-line"></i> Refresh
            </button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="hidden md:grid grid-cols-12 px-6 py-3 bg-slate-50 text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <span class="col-span-3">Kode Pesanan</span>
                <span class="col-span-3">Layanan</span>
                <span class="col-span-2">Tanggal Diterima</span>
                <span class="col-span-2">Status Pesanan</span>
                <span class="col-span-1">Pembayaran</span>
                <span class="col-span-1 text-right">Total</span>
            </div>

            <?php if (!empty($orders)): ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($orders as $order): ?>
                        <?php
                            $status = $statuses[$order['status']] ?? ['label' => ucfirst($order['status']), 'class' => 'bg-slate-100 text-slate-600'];
                            $paymentStatusKey = $order['payment_status'] ?? null;
                            $paymentStatus    = $paymentStatusKey && isset($paymentStatuses[$paymentStatusKey])
                                ? $paymentStatuses[$paymentStatusKey]
                                : null;
                        ?>
                        <div class="grid grid-cols-1 md:grid-cols-12 px-6 py-4 items-center gap-2">
                            <div class="md:col-span-3">
                                <p class="text-sm font-semibold text-slate-900"><?= esc($order['code']); ?></p>
                                <p class="text-xs text-slate-500">Pesanan #<?= esc($order['id']); ?></p>
                            </div>
                            <div class="md:col-span-3 text-sm text-slate-700">
                                <?= esc($order['service_name'] ?? '-'); ?>
                            </div>
                            <div class="md:col-span-2 text-sm text-slate-700">
                                <?= esc($order['received_date']); ?>
                            </div>
                            <div class="md:col-span-2">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= esc($status['class']); ?>">
                                    <?= esc($status['label']); ?>
                                </span>
                            </div>
                            <div class="md:col-span-1">
                                <?php if ($paymentStatus): ?>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?= esc($paymentStatus['class']); ?>">
                                        <?= esc($paymentStatus['label']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-xs text-slate-400">-</span>
                                <?php endif; ?>
                            </div>
                            <div class="md:col-span-1 text-right text-sm font-semibold text-slate-900">
                                <?= esc('Rp ' . number_format((float) $order['total_amount'], 0, ',', '.')); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="px-6 py-8 text-center text-slate-500 text-sm">
                    Belum ada pesanan yang tercatat untuk akun ini.
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($paymentStatuses)): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 px-6 py-4 text-xs text-slate-500 space-y-2">
                <p class="font-semibold text-slate-600">Keterangan Status Pembayaran:</p>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($paymentStatuses as $status): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full <?= esc($status['class']); ?>">
                            <?= esc($status['label']); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </main>
    <script>
        // Refresh halaman otomatis agar status selalu terbaru
        setInterval(() => {
            window.location.reload();
        }, 20000);
    </script>
</body>
</html>


