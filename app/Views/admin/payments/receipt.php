<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - <?= esc($payment['code'] ?? ''); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"/>
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            @page {
                size: A4;
                margin: 1cm;
            }
        }
    </style>
</head>
<body class="bg-white">
    <div class="max-w-2xl mx-auto p-8">
        <!-- Print Button (hidden when printing) -->
        <div class="no-print mb-6 flex gap-3">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                <i class="ri-printer-line text-lg"></i>
                Cetak Struk
            </button>
            <a href="<?= site_url('admin/payments/' . $payment['id']); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                <i class="ri-arrow-left-line text-lg"></i>
                Kembali
            </a>
        </div>

        <!-- Receipt Content -->
        <div class="bg-white border-2 border-slate-200 rounded-lg p-8 shadow-sm">
            <!-- Header -->
            <div class="text-center mb-8 pb-6 border-b-2 border-slate-200">
                <div class="flex items-center justify-center gap-3 mb-3">
                    <div class="w-16 h-16 rounded-2xl bg-yellow-400 flex items-center justify-center text-2xl font-bold text-white">L</div>
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900">LAUNDISH</h1>
                        <p class="text-sm text-slate-600">Sistem Manajemen Laundry</p>
                    </div>
                </div>
                <p class="text-sm text-slate-500 mt-2">Jl. Contoh No. 123, Kota, Provinsi</p>
                <p class="text-sm text-slate-500">Telp: (021) 1234-5678 | Email: info@laundish.com</p>
            </div>

            <!-- Receipt Title -->
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-slate-900 mb-2">STRUK PEMBAYARAN</h2>
                <p class="text-sm text-slate-500"><?= esc($payment['code'] ?? ''); ?></p>
            </div>

            <!-- Payment Details -->
            <div class="space-y-4 mb-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Tanggal Pembayaran</p>
                        <p class="text-sm font-semibold text-slate-900">
                            <?= esc($payment['paid_at'] ? date('d/m/Y', strtotime($payment['paid_at'])) : date('d/m/Y')); ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Waktu</p>
                        <p class="text-sm font-semibold text-slate-900">
                            <?= esc($payment['created_at'] ? date('H:i:s', strtotime($payment['created_at'])) : date('H:i:s')); ?>
                        </p>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Kode Pesanan</p>
                    <p class="text-sm font-semibold text-slate-900"><?= esc($payment['order_code'] ?? '-'); ?></p>
                </div>

                <?php if ($customer): ?>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Pengguna</p>
                    <p class="text-sm font-semibold text-slate-900"><?= esc($customer['name'] ?? '-'); ?></p>
                    <?php if (!empty($customer['phone'])): ?>
                    <p class="text-xs text-slate-500"><?= esc($customer['phone']); ?></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if ($service): ?>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Layanan</p>
                    <p class="text-sm font-semibold text-slate-900"><?= esc($service['name'] ?? '-'); ?></p>
                </div>
                <?php endif; ?>

                <?php if ($order): ?>
                <div class="grid grid-cols-2 gap-4">
                    <?php if (!empty($order['received_date'])): ?>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Tanggal Terima</p>
                        <p class="text-sm font-semibold text-slate-900">
                            <?= esc(date('d/m/Y', strtotime($order['received_date']))); ?>
                        </p>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($order['completed_date'])): ?>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Tanggal Selesai</p>
                        <p class="text-sm font-semibold text-slate-900">
                            <?= esc(date('d/m/Y', strtotime($order['completed_date']))); ?>
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Payment Summary -->
            <?php
                $currentPaymentAmount = (float) ($payment['amount'] ?? 0);
                $totalPaidAll = (float) ($totalPaid ?? 0);
                $totalPendingAll = (float) ($totalPending ?? 0);
                $totalUnpaidAll = (float) ($totalUnpaid ?? 0);
                $outstandingAll = (float) ($outstanding ?? max(0, (float) ($order['total_amount'] ?? 0) - $totalPaidAll));
            ?>
            <div class="border-t-2 border-b-2 border-slate-200 py-4 my-6">
                <div class="flex justify-between items-center mb-3">
                    <p class="text-sm text-slate-600">Total Pesanan</p>
                    <p class="text-sm font-semibold text-slate-900">
                        <?= esc('Rp ' . number_format((float) ($order['total_amount'] ?? 0), 0, ',', '.')); ?>
                    </p>
                </div>

                <!-- Current payment (this transaction) -->
                <div class="flex justify-between items-center mb-3">
                    <p class="text-sm text-slate-600">Pembayaran (Transaksi ini) — <?= strtoupper($payment['status']); ?></p>
                    <p class="text-sm font-semibold text-slate-900">
                        <?= esc('Rp ' . number_format($currentPaymentAmount, 0, ',', '.')); ?>
                    </p>
                </div>

                <!-- Totals across order -->
                <div class="flex justify-between items-center mb-2">
                    <p class="text-sm text-slate-600">Total Dibayar</p>
                    <p class="text-sm font-semibold text-emerald-700">
                        <?= esc('Rp ' . number_format($totalPaidAll, 0, ',', '.')); ?>
                    </p>
                </div>

                <div class="flex justify-between items-center mb-2">
                    <p class="text-sm text-slate-600">Pembayaran Menunggu Konfirmasi</p>
                    <p class="text-sm font-semibold text-amber-700">
                        <?= esc('Rp ' . number_format($totalPendingAll, 0, ',', '.')); ?>
                    </p>
                </div>

                <div class="flex justify-between items-center mb-2">
                    <p class="text-sm text-slate-600">Pembayaran Belum Dibayar</p>
                    <p class="text-sm font-semibold text-rose-700">
                        <?= esc('Rp ' . number_format($totalUnpaidAll, 0, ',', '.')); ?>
                    </p>
                </div>

                <div class="flex justify-between items-center mt-3">
                    <p class="text-sm text-slate-600 font-semibold">Sisa Tagihan</p>
                    <p class="text-sm font-semibold text-slate-900">
                        <?= esc('Rp ' . number_format($outstandingAll, 0, ',', '.')); ?>
                    </p>
                </div>

                <?php if (!empty($payment['method'])): ?>
                <div class="flex justify-between items-center mt-4">
                    <p class="text-sm text-slate-600">Metode Pembayaran</p>
                    <p class="text-sm font-semibold text-slate-900"><?= esc($payment['method']); ?></p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Total -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <div class="flex justify-between items-center">
                    <p class="text-lg font-bold text-slate-900">TOTAL PEMBAYARAN</p>
                    <p class="text-2xl font-bold text-yellow-600">
                        <?= esc('Rp ' . number_format($totalPaidAll, 0, ',', '.')); ?>
                    </p>
                </div>
            </div>

            <!-- Status -->
            <div class="text-center mb-6">
                <?php
                $statusLabels = [
                    'paid' => 'LUNAS',
                    'pending' => 'PENDING',
                    'unpaid' => 'BELUM BAYAR'
                ];
                $statusLabel = $statusLabels[$payment['status']] ?? strtoupper($payment['status']);
                ?>
                <span class="inline-block px-6 py-2 rounded-full text-sm font-bold 
                    <?= $payment['status'] === 'paid' ? 'bg-emerald-100 text-emerald-700' : 
                        ($payment['status'] === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700'); ?>">
                    <?= esc($statusLabel); ?>
                </span>
            </div>

            <!-- Footer -->
            <div class="text-center pt-6 border-t-2 border-slate-200">
                <p class="text-xs text-slate-500 mb-2">Terima kasih atas kepercayaan Anda</p>
                <p class="text-xs text-slate-500">Struk ini adalah bukti pembayaran yang sah</p>
                <p class="text-xs text-slate-400 mt-4">Dicetak pada: <?= esc(date('d/m/Y H:i:s')); ?></p>
            </div>
        </div>
    </div>

    <script>
        // Auto print when page loads (optional - can be removed if not needed)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>

