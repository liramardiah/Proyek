<?php
    $this->setVar('title', 'Dashboard | Laundish');
    $this->setVar('pageTitle', 'Dashboard');
    $this->setVar('pageSubtitle', 'Selamat datang di Laundish');
    $this->setVar('active', 'dashboard');
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <?php foreach ($stats as $stat): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl <?= esc($stat['accent']); ?>">
                    <i class="<?= esc($stat['icon']); ?>"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500"><?= esc($stat['label']); ?></p>
                    <p class="text-2xl font-semibold text-slate-900 mt-1"><?= esc($stat['value']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mt-8">
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Pesanan Terbaru</h2>
                <a href="<?= site_url('admin/orders'); ?>" class="text-sm font-medium text-yellow-500 hover:text-yellow-600">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">
                    <tr>
                        <th class="px-6 py-4">Kode Pesanan</th>
                        <th class="px-6 py-4">Pengguna</th>
                        <th class="px-6 py-4">Layanan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Total</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    <?php foreach ($latestOrders as $order): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-semibold text-slate-900"><?= esc($order['code']); ?></td>
                            <td class="px-6 py-4"><?= esc($order['customer']); ?></td>
                            <td class="px-6 py-4"><?= esc($order['service']); ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= esc($order['statusColor']); ?>">
                                    <?= esc($order['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-semibold text-slate-900"><?= esc($order['total']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100">
            <div class="px-6 py-5 border-b border-slate-100">
                <h2 class="text-lg font-semibold text-slate-900">Aktivitas Terbaru</h2>
            </div>
            <div class="p-6 space-y-5">
                <?php foreach ($activities as $activity): ?>
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-lg <?= esc($activity['color']); ?>">
                            <i class="<?= esc($activity['icon']); ?>"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900"><?= esc($activity['label']); ?></p>
                            <p class="text-xs text-slate-500 mt-1"><?= esc($activity['time']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?= $this->endSection(); ?>








