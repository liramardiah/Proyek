<?php
    $this->setVar('title', $title ?? 'Laporan | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Laporan');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Laporan penjualan dan pendapatan');
    $this->setVar('active', $active ?? 'reports');

    helper('number');

    $formatRupiah = static fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
?>

<?= $this->extend('layouts/admin'); ?>
<?= $this->section('content'); ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm font-medium border border-emerald-200">
        <?= esc(session()->getFlashdata('success')); ?>
    </div>
<?php endif; ?>

<?php if ($errors = session()->getFlashdata('errors')): ?>
    <div class="mb-6 px-4 py-3 rounded-xl bg-rose-50 text-rose-600 text-sm font-medium border border-rose-200">
        <ul class="list-disc list-inside space-y-1">
            <?php foreach ($errors as $message): ?>
                <li><?= esc($message); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Filter -->
<div class="flex flex-wrap gap-3">
    <?php foreach ($filters as $filter): ?>
        <button
            class="px-4 py-2 rounded-full text-sm font-semibold border transition
            <?= $filter['active']
                ? 'bg-yellow-400 text-white border-yellow-400 shadow'
                : 'bg-white text-slate-600 border-slate-200 hover:border-yellow-300 hover:text-yellow-500'; ?>">
            <?= esc($filter['label']); ?>
        </button>
    <?php endforeach; ?>
</div>

<!-- Summary -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
    <?php foreach ($summary as $item): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <p class="text-sm text-slate-500"><?= esc($item['label']); ?></p>
            <p class="text-2xl font-semibold text-slate-900 mt-2"><?= esc($item['value']); ?></p>
        </div>
    <?php endforeach; ?>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 mt-8">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">Ringkasan Laporan</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola seluruh laporan penjualan yang tersimpan</p>
        </div>

        <div class="flex items-center gap-3">
            <!-- Tambah -->
            <a href="<?= site_url('admin/reports/create'); ?>"
               class="inline-flex items-center gap-2 bg-yellow-400 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-yellow-500 transition">
                <i class="ri-add-line text-lg"></i>
                Tambah Laporan
            </a>

            <!-- Export Excel -->
            <a href="<?= site_url('admin/reports/export'); ?>"
               class="inline-flex items-center gap-2 bg-slate-100 text-slate-700 text-sm font-semibold px-4 py-2 rounded-lg hover:bg-slate-200 transition">
                <i class="ri-download-2-line text-lg"></i>
                Export Excel
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-6 py-4">Kode Laporan</th>
                    <th class="px-6 py-4">Periode</th>
                    <th class="px-6 py-4">Rentang Tanggal</th>
                    <th class="px-6 py-4">Pesanan</th>
                    <th class="px-6 py-4">Pendapatan</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
            <?php if (!empty($reports)): ?>
                <?php foreach ($reports as $report): ?>
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-semibold text-slate-900">
                            <?= esc($report['code']); ?>
                        </td>
                        <td class="px-6 py-4"><?= esc($report['period_label']); ?></td>
                        <td class="px-6 py-4">
                            <?= esc($report['start_date']); ?> - <?= esc($report['end_date']); ?>
                        </td>
                        <td class="px-6 py-4"><?= number_format((int)$report['orders_count']); ?></td>
                        <td class="px-6 py-4 font-semibold text-slate-900">
                            <?= $formatRupiah($report['revenue_amount']); ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2">
                                <a href="<?= site_url('admin/reports/' . $report['id']); ?>"
                                   class="px-3 py-2 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200"
                                   title="Detail">
                                    <i class="ri-eye-line"></i>
                                </a>

                                <a href="<?= site_url('admin/reports/' . $report['id'] . '/edit'); ?>"
                                   class="px-3 py-2 rounded-lg bg-yellow-100 text-yellow-600 hover:bg-yellow-200"
                                   title="Edit">
                                    <i class="ri-edit-line"></i>
                                </a>

                                <form action="<?= site_url('admin/reports/' . $report['id'] . '/delete'); ?>"
                                      method="post"
                                      onsubmit="return confirm('Hapus laporan ini?')">
                                    <?= csrf_field(); ?>
                                    <button type="submit"
                                            class="px-3 py-2 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-100"
                                            title="Hapus">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="px-6 py-6 text-center text-slate-400">
                        Belum ada data laporan.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection(); ?>
