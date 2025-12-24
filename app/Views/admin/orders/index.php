<?php
    $this->setVar('title', $title ?? 'Kelola Pesanan | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Kelola Pesanan');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Pantau dan kelola semua pesanan laundry');
    $this->setVar('active', $active ?? 'orders');

    helper('number');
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

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 mt-6">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-900">Daftar Pesanan</h2>
            <div class="flex items-center gap-3">
                <form method="get" action="<?= site_url('admin/orders'); ?>" class="flex items-center gap-3">
                    <input type="text" name="q" value="<?= esc($q ?? ''); ?>" placeholder="Cari kode, pengguna, layanan" class="rounded-xl border border-slate-200 px-4 py-2 text-sm w-64" />
                    <button type="submit" class="inline-flex items-center gap-2 bg-slate-100 text-slate-700 text-sm font-semibold px-3 py-2 rounded-lg hover:bg-slate-200 transition">
                        <i class="ri-search-line"></i>
                    </button>
                </form>
                <a href="<?= site_url('admin/orders/create'); ?>" class="inline-flex items-center gap-2 bg-yellow-400 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-yellow-500 transition">
                    <i class="ri-add-line text-lg"></i>
                    Tambah Pesanan
                </a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-6 py-4">Kode Pesanan</th>
                    <th class="px-6 py-4">Pengguna</th>
                    <th class="px-6 py-4">Layanan</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Tanggal Diterima</th>
                    <th class="px-6 py-4 text-right">Total</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <?php $status = $statuses[$order['status']] ?? ['label' => ucfirst($order['status']), 'class' => 'bg-slate-100 text-slate-600']; ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-semibold text-slate-900"><?= esc($order['code']); ?></td>
                            <td class="px-6 py-4"><?= esc($order['customer_name'] ?? '-'); ?></td>
                            <td class="px-6 py-4"><?= esc($order['service_name'] ?? '-'); ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= esc($status['class']); ?>">
                                    <?= esc($status['label']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4"><?= esc($order['received_date']); ?></td>
                            <td class="px-6 py-4 text-right font-semibold text-slate-900"><?= esc('Rp ' . number_format((float) $order['total_amount'], 0, ',', '.')); ?></td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="<?= site_url('admin/orders/' . $order['id']); ?>"
                                       class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition"
                                       title="Detail Pesanan">
                                        <i class="ri-eye-line text-base"></i>
                                    </a>
                                    <a href="<?= site_url('admin/orders/' . $order['id'] . '/edit'); ?>"
                                       class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition"
                                       title="Edit Pesanan">
                                        <i class="ri-edit-line text-base"></i>
                                    </a>
                                    <form action="<?= site_url('admin/orders/' . $order['id'] . '/delete'); ?>" method="post" onsubmit="return handleDeleteConfirm(event, 'Hapus pesanan ini?');">
                                        <?= csrf_field(); ?>
                                        <button type="submit"
                                                class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-100 transition"
                                                title="Hapus Pesanan">
                                            <i class="ri-delete-bin-line text-base"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-6 text-center text-slate-400">
                            Belum ada data pesanan.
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
                    <?php if ($page > 1): ?>
                        <a href="<?= site_url('admin/orders') . '?q=' . urlencode($q) . '&page=' . ($page - 1); ?>" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700">Sebelumnya</a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $pages; $p++): ?>
                        <a href="<?= site_url('admin/orders') . '?q=' . urlencode($q) . '&page=' . $p; ?>" class="px-3 py-2 rounded-lg <?= $p === $page ? 'bg-yellow-400 text-white' : 'bg-slate-100 text-slate-700'; ?>"><?= $p; ?></a>
                    <?php endfor; ?>

                    <?php if ($page < $pages): ?>
                        <a href="<?= site_url('admin/orders') . '?q=' . urlencode($q) . '&page=' . ($page + 1); ?>" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
<?= $this->endSection(); ?>

