<?php
    $this->setVar('title', $title ?? 'Detail Pengguna | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Detail Pengguna');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Informasi Pengguna');
    $this->setVar('active', $active ?? 'customers');
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/customers'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar Pengguna
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Kode Pengguna</p>
                <h2 class="text-3xl font-semibold text-slate-900 mt-1"><?= esc($customer['code']); ?></h2>
            </div>
            <a href="<?= site_url('admin/customers/' . $customer['id'] . '/edit'); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                <i class="ri-edit-line text-lg"></i>
                Edit Data
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Nama Lengkap</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($customer['name']); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Tanggal Bergabung</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($customer['joined_at'] ?? '-'); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Nomor Telepon</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($customer['phone'] ?? '-'); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Email</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($customer['email'] ?? '-'); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Role</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc(match($customer['role'] ?? 'user') {
                    'user' => 'Customer',
                    'karyawan' => 'Karyawan',
                    'admin' => 'Admin',
                    default => ucfirst($customer['role'] ?? '-'),
                }); ?></p>
            </div>
        </div>

        <form action="<?= site_url('admin/customers/' . $customer['id'] . '/delete'); ?>" method="post" onsubmit="return confirm('Hapus Pengguna ini?');">
            <?= csrf_field(); ?>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-rose-50 text-rose-500 hover:bg-rose-100 transition">
                <i class="ri-delete-bin-line text-lg"></i>
                Hapus Pengguna
            </button>
        </form>
    </div>
<?= $this->endSection(); ?>

