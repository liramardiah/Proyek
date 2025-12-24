<?php
    $this->setVar('title', $title ?? 'Detail Layanan | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Detail Layanan');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Informasi layanan');
    $this->setVar('active', $active ?? 'services');
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/services'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar layanan
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Kode Layanan</p>
                <h2 class="text-3xl font-semibold text-slate-900 mt-1"><?= esc($service['code']); ?></h2>
            </div>
            <a href="<?= site_url('admin/services/' . $service['id'] . '/edit'); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                <i class="ri-edit-line text-lg"></i>
                Edit Data
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Nama Layanan</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($service['name']); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Harga</p>
                <p class="text-lg font-semibold text-slate-900 mt-2">
                    <?= 'Rp ' . number_format((float) $service['price'], 0, ',', '.'); ?>
                    <span class="text-xs text-slate-500">/ <?= esc($service['unit_label']); ?></span>
                </p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Estimasi Durasi</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($service['duration_label'] ?? '-'); ?></p>
            </div>
        </div>

        <?php if (!empty($service['description'])): ?>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide mb-2">Deskripsi</p>
                <p class="text-sm leading-relaxed text-slate-700"><?= esc($service['description']); ?></p>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/services/' . $service['id'] . '/delete'); ?>" method="post" onsubmit="return confirm('Hapus layanan ini?');">
            <?= csrf_field(); ?>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-rose-50 text-rose-500 hover:bg-rose-100 transition">
                <i class="ri-delete-bin-line text-lg"></i>
                Hapus Layanan
            </button>
        </form>
    </div>
<?= $this->endSection(); ?>

