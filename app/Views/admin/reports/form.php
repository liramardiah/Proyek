<?php
    $this->setVar('title', $title ?? 'Form Laporan | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Form Laporan');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Lengkapi form laporan');
    $this->setVar('active', $active ?? 'reports');

    helper('form');

    $formAction = $formAction ?? site_url('admin/reports');
    $formMethod = $formMethod ?? 'post';
    $report     = $report ?? [
        'code'           => '',
        'period_label'   => '',
        'start_date'     => '',
        'end_date'       => '',
        'orders_count'   => '',
        'revenue_amount' => '',
        'notes'          => '',
    ];

    $errors = session()->getFlashdata('errors') ?? ($validation->getErrors() ?? []);
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/reports'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar laporan
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="mb-6 px-4 py-3 rounded-xl bg-rose-50 text-rose-600 text-sm font-medium border border-rose-200">
            <ul class="list-disc list-inside space-y-1">
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <form action="<?= esc($formAction); ?>" method="<?= esc($formMethod); ?>" class="space-y-6">
            <?= csrf_field(); ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="code" class="text-sm font-semibold text-slate-700">Kode Laporan</label>
                    <input type="text" id="code" name="code" value="<?= old('code', $report['code']); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                    <p class="text-xs text-slate-400 mt-1">Gunakan kode unik seperti RPT-001</p>
                </div>
                <div>
                    <label for="period_label" class="text-sm font-semibold text-slate-700">Nama Periode</label>
                    <input type="text" id="period_label" name="period_label" value="<?= old('period_label', $report['period_label']); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="start_date" class="text-sm font-semibold text-slate-700">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date" value="<?= old('start_date', $report['start_date']); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
                <div>
                    <label for="end_date" class="text-sm font-semibold text-slate-700">Tanggal Selesai</label>
                    <input type="date" id="end_date" name="end_date" value="<?= old('end_date', $report['end_date']); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="orders_count" class="text-sm font-semibold text-slate-700">Total Pesanan</label>
                    <input type="number" min="0" id="orders_count" name="orders_count" value="<?= old('orders_count', $report['orders_count']); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
                <div>
                    <label for="revenue_amount" class="text-sm font-semibold text-slate-700">Total Pendapatan (Rp)</label>
                    <input type="text" id="revenue_amount" name="revenue_amount" value="<?= old('revenue_amount', $report['revenue_amount']); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" placeholder="cth: 2500000" required>
                    <p class="text-xs text-slate-400 mt-1">Masukkan angka tanpa titik/koma. Contoh: 2500000</p>
                </div>
            </div>

            <div>
                <label for="notes" class="text-sm font-semibold text-slate-700">Catatan (Opsional)</label>
                <textarea id="notes" name="notes" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"><?= old('notes', $report['notes']); ?></textarea>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                    <i class="ri-save-line text-lg"></i>
                    Simpan Laporan
                </button>
                <a href="<?= site_url('admin/reports'); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
<?= $this->endSection(); ?>

