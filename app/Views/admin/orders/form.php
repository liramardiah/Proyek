<?php
    $this->setVar('title', $title ?? 'Form Pesanan | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Form Pesanan');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Lengkapi data pesanan');
    $this->setVar('active', $active ?? 'orders');

    helper('form');
    $order      = $order ?? [];
    $customers  = $customers ?? [];
    $services   = $services ?? [];
    $statuses   = $statuses ?? [];
    $formAction = $formAction ?? site_url('admin/orders');
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/orders'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar pesanan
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="code">Kode Pesanan</label>
                    <input type="text" id="code" name="code" value="<?= old('code', $order['code'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="customer_id">Pengguna
                        <span title="Hanya Customer (role Customer) yang dapat dipilih untuk pesanan." class="ml-2 text-xs text-slate-400" aria-hidden="true">
                            <i class="ri-information-line"></i>
                        </span>
                    </label>
                    <select id="customer_id" name="customer_id" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                        <option value="">Pilih Pengguna</option>
                        <?php $selected = old('customer_id', isset($order['customer_id']) ? ('c' . $order['customer_id']) : ''); ?>
                        <?php foreach ($customers as $customer): ?>
                            <?php $val = 'c' . $customer['id']; ?>
                            <option value="<?= esc($val); ?>" <?= $selected == $val ? 'selected' : ''; ?>>
                                <?= esc($customer['code'] . ' - ' . $customer['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="text-xs text-slate-400 mt-1">Catatan: Hanya <strong>Customer</strong> (role <code>user</code>) yang dapat diberi pesanan.</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="service_id">Layanan</label>
                    <select id="service_id" name="service_id" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                        <option value="">Pilih layanan</option>
                        <?php foreach ($services as $service): ?>
                            <option value="<?= esc($service['id']); ?>" data-price="<?= esc($service['price']); ?>" <?= old('service_id', $order['service_id'] ?? '') == $service['id'] ? 'selected' : ''; ?>>
                                <?= esc($service['code'] . ' - ' . $service['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="status">Status</label>
                    <select id="status" name="status" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <?php foreach ($statuses as $key => $status): ?>
                            <option value="<?= esc($key); ?>" <?= old('status', $order['status'] ?? 'pending') === $key ? 'selected' : ''; ?>>
                                <?= esc($status['label']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="received_date">Tanggal Diterima</label>
                    <input type="date" id="received_date" name="received_date" value="<?= old('received_date', $order['received_date'] ?? date('Y-m-d')); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="completed_date">Tanggal Selesai</label>
                    <input type="date" id="completed_date" name="completed_date" value="<?= old('completed_date', $order['completed_date'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="weight">Berat (kg)</label>
                    <input type="number" step="0.01" min="0" id="weight" name="weight" value="<?= old('weight', $order['weight'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <p class="text-xs text-slate-400 mt-1">Masukkan berat dalam kg, contoh: 2.5</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="total_amount">Total Pembayaran (Rp)</label>
                    <input type="text" id="total_amount" name="total_amount" value="<?= old('total_amount', $order['total_amount'] ?? ''); ?>" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" required>
                    <p class="text-xs text-slate-400 mt-1">Jika berat diisi, total dihitung otomatis dari harga layanan x berat.</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700" for="notes">Catatan</label>
                    <textarea id="notes" name="notes" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"><?= old('notes', $order['notes'] ?? ''); ?></textarea>
                </div>
            </div>

            <script>
                (function(){
                    const serviceSelect = document.getElementById('service_id');
                    const weightInput = document.getElementById('weight');
                    const totalInput = document.getElementById('total_amount');

                    // Attach price data to options (done server-side by data-price attr)
                    function parseNum(v){
                        if (v === undefined || v === null) return 0;
                        v = String(v).replace(/\./g, '').replace(/,/g, '.').replace(/[^0-9.\-]/g, '');
                        return parseFloat(v) || 0;
                    }

                    function computeTotal(){
                        const sel = serviceSelect.selectedOptions[0];
                        const price = sel ? parseFloat(sel.dataset.price || 0) : 0;
                        const weight = parseNum(weightInput.value);
                        if (price > 0 && weight > 0){
                            let total = price * weight;
                            // keep two decimals if needed, otherwise integer
                            totalInput.value = Number.isInteger(total) ? String(Math.round(total)) : String(total.toFixed(2));
                        }
                    }

                    serviceSelect.addEventListener('change', computeTotal);
                    weightInput.addEventListener('input', computeTotal);

                    // compute once on load if values present
                    computeTotal();
                })();
            </script>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-yellow-400 text-white hover:bg-yellow-500 transition">
                    <i class="ri-save-line text-lg"></i>
                    Simpan
                </button>
                <a href="<?= site_url('admin/orders'); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
<?= $this->endSection(); ?>

