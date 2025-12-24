<?php
    $this->setVar('title', $title ?? 'Form Layanan | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Form Layanan');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Lengkapi data layanan');
    $this->setVar('active', $active ?? 'services');

    helper('form');
    $service   = $service ?? [];
    $formAction = $formAction ?? site_url('admin/services');
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/services'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar layanan
        </a>
    </div>

    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="mb-6 px-4 py-3 rounded-xl bg-rose-50 text-rose-600 text-sm font-semibold border border-rose-200">
            <ul class="list-disc list-inside space-y-1">
                <?php foreach ($errors as $message): ?>
                    <li><?= esc($message); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <form action="<?= esc($formAction); ?>" method="post" class="space-y-6">
            <?= csrf_field(); ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="code">Kode Layanan</label>
                    <input type="text" id="code" name="code" value="<?= old('code', $service['code'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="name">Nama Layanan</label>
                    <input type="text" id="name" name="name" value="<?= old('name', $service['name'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700" for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"><?= old('description', $service['description'] ?? ''); ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="price">Harga (Rp)</label>
                    <input type="text" id="price" name="price" value="<?= old('price', $service['price'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="unit_label">Satuan</label>
                    <input type="text" id="unit_label" name="unit_label" value="<?= old('unit_label', $service['unit_label'] ?? 'kg'); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="duration_label">Estimasi Durasi</label>
                    <input type="text" id="duration_label" name="duration_label" value="<?= old('duration_label', $service['duration_label'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                    <i class="ri-save-line text-lg"></i>
                    Simpan
                </button>
                <a href="<?= site_url('admin/services'); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
<?= $this->endSection(); ?>

