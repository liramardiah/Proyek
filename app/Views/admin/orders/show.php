<?php
    $this->setVar('title', $title ?? 'Detail Pesanan | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Detail Pesanan');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Informasi pesanan');
    $this->setVar('active', $active ?? 'orders');

    $status = $statuses[$order['status']] ?? ['label' => ucfirst($order['status']), 'class' => 'bg-slate-100 text-slate-600'];
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/orders'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar pesanan
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Kode Pesanan</p>
                <h2 class="text-3xl font-semibold text-slate-900 mt-1"><?= esc($order['code']); ?></h2>
            </div>
            <div class="flex gap-3">
                <span class="px-4 py-2 rounded-full text-sm font-semibold <?= esc($status['class']); ?>">
                    <?= esc($status['label']); ?>
                </span>
                <a href="<?= site_url('admin/orders/' . $order['id'] . '/edit'); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                    <i class="ri-edit-line text-lg"></i>
                    Edit Data
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Pengguna</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($order['customer_name'] ?? '-'); ?></p>
                <?php if (!empty($order['customer_code'])): ?>
                    <p class="text-xs text-slate-400 mt-1"><?= esc($order['customer_code']); ?></p>
                <?php endif; ?>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Layanan</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($order['service_name'] ?? '-'); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Total Pembayaran</p>
                <p class="text-2xl font-semibold text-slate-900 mt-2"><?= esc('Rp ' . number_format((float) $order['total_amount'], 0, ',', '.')); ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Tanggal Diterima</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($order['received_date']); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Tanggal Selesai</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($order['completed_date'] ?? '-'); ?></p>
            </div>
        </div>

        <?php if (!empty($order['notes'])): ?>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide mb-2">Catatan</p>
                <p class="text-sm leading-relaxed text-slate-700"><?= esc($order['notes']); ?></p>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/orders/' . $order['id'] . '/delete'); ?>" method="post" onsubmit="return confirm('Hapus pesanan ini?');">
            <?= csrf_field(); ?>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-rose-50 text-rose-500 hover:bg-rose-100 transition">
                <i class="ri-delete-bin-line text-lg"></i>
                Hapus Pesanan
            </button>
        </form>
    </div>
<?= $this->endSection(); ?>

