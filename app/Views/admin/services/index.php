<?php
    $this->setVar('title', $title ?? 'Layanan Laundry | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Layanan Laundry');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Kelola jenis layanan dan harga');
    $this->setVar('active', $active ?? 'services');
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm font-semibold border border-emerald-200">
            <?= esc(session()->getFlashdata('success')); ?>
        </div>
    <?php endif; ?>

    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="mb-6 px-4 py-3 rounded-xl bg-rose-50 text-rose-600 text-sm font-semibold border border-rose-200">
            <ul class="list-disc list-inside space-y-1">
                <?php foreach ($errors as $message): ?>
                    <li><?= esc($message); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Daftar Layanan</h2>
                <p class="text-xs text-slate-500 mt-1">Atur layanan yang tersedia untuk Pengguna</p>
            </div>
            <a href="<?= site_url('admin/services/create'); ?>" class="inline-flex items-center gap-2 bg-yellow-400 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-yellow-500 transition">
                <i class="ri-add-line text-lg"></i>
                Tambah Layanan
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-6">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                    <div class="border border-slate-100 rounded-2xl p-5 hover:border-yellow-300 transition bg-white">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs text-slate-400 uppercase tracking-wide"><?= esc($service['code']); ?></p>
                                <h3 class="text-lg font-semibold text-slate-900 mt-1"><?= esc($service['name']); ?></h3>
                                <p class="text-xs text-slate-500 mt-1 max-w-xs"><?= esc($service['description'] ?? '-'); ?></p>
                            </div>
                            <?php if (!empty($service['duration_label'])): ?>
                                <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-600 text-xs font-semibold">
                                    <?= esc($service['duration_label']); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="flex items-center justify-between mt-6">
                            <p class="text-sm font-semibold text-slate-900">
                                <?= 'Rp ' . number_format((float) $service['price'], 0, ',', '.'); ?>
                                <span class="text-xs text-slate-500">/ <?= esc($service['unit_label']); ?></span>
                            </p>
                            <div class="flex gap-2">
                                <a href="<?= site_url('admin/services/' . $service['id']); ?>" class="inline-flex items-center gap-1 px-3 py-2 text-xs font-semibold rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                                    Detail
                                </a>
                                <a href="<?= site_url('admin/services/' . $service['id'] . '/edit'); ?>" class="inline-flex items-center gap-1 px-3 py-2 text-xs font-semibold rounded-lg bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition">
                                    Edit
                                </a>
                                <form action="<?= site_url('admin/services/' . $service['id'] . '/delete'); ?>" method="post" onsubmit="return confirm('Hapus layanan ini?');">
                                    <?= csrf_field(); ?>
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 text-xs font-semibold rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-100 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center text-slate-400 py-10">
                    Belum ada layanan yang terdaftar.
                </div>
            <?php endif; ?>
        </div>
    </div>
<?= $this->endSection(); ?>

