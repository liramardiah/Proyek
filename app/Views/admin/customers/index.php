<?php
    $this->setVar('title', $title ?? 'Data Pengguna | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Data Pengguna');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Kelola informasi Pengguna');
    $this->setVar('active', $active ?? 'customers');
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

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Daftar Pengguna</h2>
                <p class="text-xs text-slate-500 mt-1">Semua informasi pengguna yang tersimpan di sistem</p>
            </div>
            <form method="get" action="<?= site_url('admin/customers'); ?>" class="flex items-center gap-3">
                <input type="text" name="q" value="<?= esc($q ?? ''); ?>" placeholder="Cari kode, nama, email, telepon" class="rounded-xl border border-slate-200 px-4 py-2 text-sm w-64" />

                <select name="per_page" class="rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white">
                    <?php foreach (['10','20','30','40','50','100','all'] as $opt): ?>
                        <option value="<?= $opt; ?>" <?= (isset($perPageParam) && $perPageParam == $opt) ? 'selected' : ($opt === 'all' && !isset($perPageParam) ? 'selected' : ''); ?>><?= $opt === 'all' ? 'Semua' : $opt; ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="inline-flex items-center gap-2 bg-slate-100 text-slate-700 text-sm font-semibold px-3 py-2 rounded-lg hover:bg-slate-200 transition">
                    <i class="ri-search-line"></i>
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-6 py-4">Kode</th>
                    <th class="px-6 py-4">Nama</th>
                    <th class="px-6 py-4">Telepon</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4">Tanggal Bergabung</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                <?php if (!empty($customers)): ?>
                    <?php foreach ($customers as $customer): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-semibold text-slate-900"><?= esc($customer['code']); ?></td>
                            <td class="px-6 py-4"><?= esc($customer['name']); ?></td>
                            <td class="px-6 py-4"><?= esc($customer['phone'] ?? '-'); ?></td>
                            <td class="px-6 py-4"><?= esc($customer['email'] ?? '-'); ?></td>
                            <td class="px-6 py-4"><?= esc(match($customer['role'] ?? 'user') {
                                'user' => 'Customer',
                                'karyawan' => 'Karyawan',
                                'admin' => 'Admin',
                                default => ucfirst($customer['role'] ?? '-'),
                            }); ?></td>
                            <td class="px-6 py-4"><?= esc($customer['joined_at'] ?? '-'); ?></td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <?php if (!empty($customer['is_user_only']) && !empty($customer['user_id'])): ?>
                                        <a href="<?= site_url('admin/users/' . $customer['user_id']); ?>"
                                           class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition"
                                           title="Detail Akun">
                                            <i class="ri-eye-line text-base"></i>
                                        </a>
                                        <a href="<?= site_url('admin/users/' . $customer['user_id'] . '/edit'); ?>"
                                           class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition"
                                           title="Edit Akun">
                                            <i class="ri-edit-line text-base"></i>
                                        </a>
                                        <form action="<?= site_url('admin/users/' . $customer['user_id'] . '/delete'); ?>" method="post" onsubmit="return handleDeleteConfirm(event, 'Hapus Akun ini?');">
                                            <?= csrf_field(); ?>
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-100 transition"
                                                    title="Hapus Akun">
                                                <i class="ri-delete-bin-line text-base"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <a href="<?= site_url('admin/customers/' . $customer['id']); ?>"
                                           class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition"
                                           title="Detail Pengguna">
                                            <i class="ri-eye-line text-base"></i>
                                        </a>
                                        <a href="<?= site_url('admin/customers/' . $customer['id'] . '/edit'); ?>"
                                           class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition"
                                           title="Edit Pengguna">
                                            <i class="ri-edit-line text-base"></i>
                                        </a>
                                        <form action="<?= site_url('admin/customers/' . $customer['id'] . '/delete'); ?>" method="post" onsubmit="return handleDeleteConfirm(event, 'Hapus Pengguna ini?');">
                                            <?= csrf_field(); ?>
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-100 transition"
                                                    title="Hapus Pengguna">
                                                <i class="ri-delete-bin-line text-base"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-6 text-center text-slate-400">
                            Belum ada data Pengguna.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($pages) && $pages > 1): ?>
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="text-sm text-slate-500">Menampilkan <?= esc(($page - 1) * $perPage + 1); ?> - <?= esc(min($page * $perPage, $total)); ?> dari <?= esc($total); ?> entri</div>
                <div class="flex items-center gap-2">
                    <?php if ($perPageParam !== 'all' && $page > 1): ?>
                        <a href="<?= site_url('admin/customers') . '?q=' . urlencode($q) . '&per_page=' . urlencode($perPageParam) . '&page=' . ($page - 1); ?>" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700">Sebelumnya</a>
                    <?php endif; ?>

                    <?php if ($perPageParam !== 'all'): ?>
                        <?php for ($p = 1; $p <= $pages; $p++): ?>
                            <a href="<?= site_url('admin/customers') . '?q=' . urlencode($q) . '&per_page=' . urlencode($perPageParam) . '&page=' . $p; ?>" class="px-3 py-2 rounded-lg <?= $p === $page ? 'bg-yellow-400 text-white' : 'bg-slate-100 text-slate-700'; ?>"><?= $p; ?></a>
                        <?php endfor; ?>
                    <?php endif; ?>

                    <?php if ($perPageParam !== 'all' && $page < $pages): ?>
                        <a href="<?= site_url('admin/customers') . '?q=' . urlencode($q) . '&per_page=' . urlencode($perPageParam) . '&page=' . ($page + 1); ?>" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
<?= $this->endSection(); ?>

