<?php
    $this->setVar('title', $title ?? 'Pembayaran | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Pembayaran');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Kelola transaksi pembayaran');
    $this->setVar('active', $active ?? 'payments');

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

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($summary as $card): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <p class="text-sm text-slate-500"><?= esc($card['label']); ?></p>
                <p class="text-2xl font-semibold mt-2 <?= esc($card['accent']); ?>"><?= esc($card['value']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 mt-8">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-900">Daftar Pembayaran</h2>
            <div class="flex items-center gap-3">
                <a href="<?= site_url('admin/payments/create'); ?>" class="inline-flex items-center gap-2 bg-yellow-400 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-yellow-500 transition">
                    <i class="ri-add-line text-lg"></i>
                    Tambah Pembayaran
                </a>
                <button class="inline-flex items-center gap-2 bg-slate-100 text-slate-700 text-sm font-semibold px-4 py-2 rounded-lg cursor-not-allowed opacity-60" disabled>
                    <i class="ri-download-2-line text-lg"></i>
                    Export Excel
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-6 py-4">Kode Pembayaran</th>
                    <th class="px-6 py-4">Kode Pesanan</th>
                    <th class="px-6 py-4">Tanggal Dibayar</th>
                    <th class="px-6 py-4">Total Pembayaran</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Metode</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                <?php if (!empty($payments)): ?>
                    <?php foreach ($payments as $payment): ?>
                        <?php $status = $statuses[$payment['status']] ?? ['label' => ucfirst($payment['status']), 'class' => 'bg-slate-100 text-slate-600']; ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-semibold text-slate-900"><?= esc($payment['code']); ?></td>
                            <td class="px-6 py-4"><?= esc($payment['order_code'] ?? '-'); ?></td>
                            <td class="px-6 py-4"><?= esc($payment['paid_at'] ?? '-'); ?></td>
                            <td class="px-6 py-4 font-semibold text-slate-900"><?= esc('Rp ' . number_format((float) $payment['amount'], 0, ',', '.')); ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= esc($status['class']); ?>">
                                    <?= esc($status['label']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4"><?= esc($payment['method'] ?? '-'); ?></td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="<?= site_url('admin/payments/' . $payment['id']); ?>"
                                       class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition"
                                       title="Detail Pembayaran">
                                        <i class="ri-eye-line text-base"></i>
                                    </a>
                                    <a href="<?= site_url('admin/payments/' . $payment['id'] . '/edit'); ?>"
                                       class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition"
                                       title="Edit Pembayaran">
                                        <i class="ri-edit-line text-base"></i>
                                    </a>
                                    <form action="<?= site_url('admin/payments/' . $payment['id'] . '/delete'); ?>" method="post" onsubmit="return handleDeleteConfirm(event, 'Hapus pembayaran ini?');">
                                        <?= csrf_field(); ?>
                                        <button type="submit"
                                                class="inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-100 transition"
                                                title="Hapus Pembayaran">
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
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (!empty($statuses)): ?>
        <div class="mt-6 text-xs text-slate-500">
            <p class="font-semibold mb-2">Keterangan Status Pembayaran:</p>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($statuses as $status): ?>
                    <span class="inline-flex items-center px-3 py-1 rounded-full <?= esc($status['class']); ?>">
                        <?= esc($status['label']); ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
<?= $this->endSection(); ?>

