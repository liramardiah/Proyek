<?php
    $this->setVar('title', $title ?? 'Detail Laporan | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Detail Laporan');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Ringkasan laporan penjualan');
    $this->setVar('active', $active ?? 'reports');

    helper('number');

    $formatRupiah = static fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/reports'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar laporan
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500">Kode Laporan</p>
                <h2 class="text-2xl font-semibold text-slate-900 mt-1"><?= esc($report['code']); ?></h2>
            </div>
            <span class="inline-flex items-center px-4 py-2 text-sm font-semibold bg-slate-100 rounded-full text-slate-600">
                <?= esc($report['period_label']); ?>
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Rentang Tanggal</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($report['start_date']); ?> - <?= esc($report['end_date']); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Total Pesanan</p>
                <p class="text-3xl font-semibold text-slate-900 mt-2"><?= esc(number_format((int) $report['orders_count'])); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Total Pendapatan</p>
                <p class="text-3xl font-semibold text-emerald-600 mt-2"><?= esc($formatRupiah($report['revenue_amount'])); ?></p>
            </div>
        </div>

        <?php if (!empty($report['notes'])): ?>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide mb-2">Catatan</p>
                <p class="text-sm leading-relaxed text-slate-700"><?= esc($report['notes']); ?></p>
            </div>
        <?php endif; ?>

        <div class="flex flex-wrap gap-3">
            <a href="<?= site_url('admin/reports/' . $report['id'] . '/edit'); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                <i class="ri-edit-line text-lg"></i>
                Edit data
            </a>
            <form action="<?= site_url('admin/reports/' . $report['id'] . '/delete'); ?>" method="post" onsubmit="return confirm('Hapus laporan ini?');">
                <?= csrf_field(); ?>
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-rose-50 text-rose-500 hover:bg-rose-100 transition">
                    <i class="ri-delete-bin-line text-lg"></i>
                    Hapus
                </button>
            </form>
        </div>
    </div>
<?= $this->endSection(); ?>

