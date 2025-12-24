<?php
    $this->setVar('title', $title ?? 'Form Pengguna | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Form Pengguna');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Lengkapi data Pengguna');
    $this->setVar('active', $active ?? 'customers');

    helper('form');
    $customer  = $customer ?? [];
    $formAction = $formAction ?? site_url('admin/customers');
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/customers'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar Pengguna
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
                    <label class="text-sm font-semibold text-slate-700" for="code">Kode Pengguna</label>
                    <input type="text" id="code" name="code" value="<?= old('code', $customer['code'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="joined_at">Tanggal Bergabung</label>
                    <input type="date" id="joined_at" name="joined_at" value="<?= old('joined_at', $customer['joined_at'] ?? date('Y-m-d')); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="<?= old('name', $customer['name'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="phone">Nomor Telepon</label>
                    <input type="text" id="phone" name="phone" value="<?= old('phone', $customer['phone'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= old('email', $customer['email'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="role">Role</label>
                    <select id="role" name="role" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <?php $currentRole = old('role', $customer['role'] ?? 'user'); ?>
                        <option value="user" <?= $currentRole === 'user' ? 'selected' : ''; ?>>Customer</option>
                        <option value="karyawan" <?= $currentRole === 'karyawan' ? 'selected' : ''; ?>>Karyawan</option>
                        <option value="admin" <?= $currentRole === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                    <i class="ri-save-line text-lg"></i>
                    Simpan
                </button>
                <a href="<?= site_url('admin/customers'); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
<?= $this->endSection(); ?>

