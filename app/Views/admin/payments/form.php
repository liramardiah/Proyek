<?php
    $this->setVar('title', $title ?? 'Form Pembayaran | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Form Pembayaran');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Lengkapi data pembayaran');
    $this->setVar('active', $active ?? 'payments');

    helper('form');
    $payment    = $payment ?? [];
    $orders     = $orders ?? [];
    $statuses   = $statuses ?? [];
    $formAction = $formAction ?? site_url('admin/payments');
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/payments'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar pembayaran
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
                    <label class="text-sm font-semibold text-slate-700" for="code">Kode Pembayaran</label>
                    <input type="text" id="code" name="code" value="<?= old('code', $payment['code'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="order_id">Kode Pesanan</label>
                    <select id="order_id" name="order_id" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                        <option value="">Pilih pesanan</option>
                        <?php foreach ($orders as $order): ?>
                            <option value="<?= esc($order['id']); ?>" <?= old('order_id', $payment['order_id'] ?? '') == $order['id'] ? 'selected' : ''; ?>>
                                <?= esc($order['code']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="amount">Jumlah Pembayaran (Rp)</label>
                    <input type="text" id="amount" name="amount" value="<?= old('amount', $payment['amount'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                    <p class="text-xs text-slate-400 mt-1">Isi angka tanpa titik/koma</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="status">Status</label>
                    <select id="status" name="status" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <?php foreach ($statuses as $key => $status): ?>
                            <option value="<?= esc($key); ?>" <?= old('status', $payment['status'] ?? 'pending') === $key ? 'selected' : ''; ?>>
                                <?= esc($status['label']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="paid_at">Tanggal Dibayar</label>
                    <input type="date" id="paid_at" name="paid_at" value="<?= old('paid_at', $payment['paid_at'] ?? date('Y-m-d')); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700" for="method">Metode Pembayaran</label>
                <input type="text" id="method" name="method" value="<?= old('method', $payment['method'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                <p class="text-xs text-slate-400 mt-1">Contoh: Transfer Bank, Tunai, E-Wallet</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                    <i class="ri-save-line text-lg"></i>
                    Simpan
                </button>
                <a href="<?= site_url('admin/payments'); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
<?= $this->endSection(); ?>

