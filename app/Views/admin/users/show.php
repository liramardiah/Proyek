<?php
    $this->setVar('title', $title ?? 'Detail Akun | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Detail Akun');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Informasi lengkap akun pengguna');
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
                <p class="text-sm text-slate-500">Username</p>
                <h2 class="text-3xl font-semibold text-slate-900 mt-1"><?= esc($user['username']); ?></h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Nama Lengkap</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($user['name']); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Role</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc(match($user['role']) {
                    'user' => 'Customer',
                    'karyawan' => 'Karyawan',
                    'admin' => 'Admin',
                    default => ucfirst($user['role']),
                }); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Nomor Telepon</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($user['phone'] ?? '-'); ?></p>
            </div>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Email</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($user['email'] ?? '-'); ?></p>
            </div>
            <?php if (!empty($customer)): ?>
                <div class="border border-slate-100 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 uppercase tracking-wide">Customer Terhubung</p>
                    <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc($customer['code'] . ' - ' . $customer['name']); ?></p>
                </div>
            <?php endif; ?>
            <div class="border border-slate-100 rounded-2xl p-5">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Tanggal Registrasi</p>
                <p class="text-lg font-semibold text-slate-900 mt-2"><?= esc(substr($user['created_at'] ?? '-', 0, 10)); ?></p>
            </div>
        </div>
    </div>
<?= $this->endSection(); ?>