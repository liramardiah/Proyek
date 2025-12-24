<?php
    $this->setVar('title', $title ?? 'Detail Pembayaran | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Detail Pembayaran');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Informasi pembayaran');
    $this->setVar('active', $active ?? 'payments');

    $status = $statuses[$payment['status']] ?? ['label' => ucfirst($payment['status']), 'class' => 'bg-slate-100 text-slate-600'];
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/payments'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar pembayaran
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Kode Pembayaran</p>
                <h2 class="text-3xl font-semibold text-slate-900 mt-1"><?= esc($payment['code']); ?></h2>
            </div>
            <div class="flex gap-3">
                <span class="px-4 py-2 rounded-full text-sm font-semibold <?= esc($status['class']); ?>">
                    <?= esc($status['label']); ?>
                </span>
                <a href="<?= site_url('admin/payments/' . $payment['id'] . '/print'); ?>" target="_blank" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-blue-500 text-white hover:bg-blue-600 transition">
                    <i class="ri-printer-line text-lg"></i>
                    Cetak Struk
                </a>
                <a href="<?= site_url('admin/payments/' . $payment['id'] . '/edit'); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                    <i class="ri-edit-line text-lg"></i>
                    Edit Data
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Kode Pesanan</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($payment['order_code'] ?? '-'); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Tanggal Dibayar</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($payment['paid_at'] ?? '-'); ?></p>
            </div>
        </div>

        <div class="border border-slate-100 rounded-2xl p-5">
            <p class="text-xs text-slate-500 uppercase tracking-wide">Jumlah Pembayaran</p>
            <p class="text-3xl font-semibold text-slate-900 mt-2"><?= esc('Rp ' . number_format((float) $payment['amount'], 0, ',', '.')); ?></p>
            <p class="text-xs text-slate-500 mt-2">Metode: <?= esc($payment['method'] ?? '-'); ?></p>
        </div>

        <form action="<?= site_url('admin/payments/' . $payment['id'] . '/delete'); ?>" method="post" onsubmit="return confirm('Hapus pembayaran ini?');">
            <?= csrf_field(); ?>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-rose-50 text-rose-500 hover:bg-rose-100 transition">
                <i class="ri-delete-bin-line text-lg"></i>
                Hapus Pembayaran
            </button>
        </form>
    </div>
<?= $this->endSection(); ?>

