<?php
    $registration = $registration ?? [];
    $services     = $services ?? [];
    $statuses     = $statuses ?? [];
    $formAction   = $formAction ?? site_url('admin/registration');
    $isFull       = $isFull ?? false;
?>

<form action="<?= esc($formAction); ?>" method="post" class="mt-6 space-y-4">
    <?= csrf_field(); ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2" for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="<?= old('name', $registration['name'] ?? ''); ?>" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400" placeholder="Masukkan nama Pengguna" required>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2" for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= old('email', $registration['email'] ?? ''); ?>" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400" placeholder="Alamat email">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2" for="phone">Telepon</label>
            <input type="tel" id="phone" name="phone" value="<?= old('phone', $registration['phone'] ?? ''); ?>" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400" placeholder="Nomor telepon">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2" for="join_date">Tanggal Bergabung</label>
            <input type="date" id="join_date" name="join_date" value="<?= old('join_date', $registration['join_date'] ?? date('Y-m-d')); ?>" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400">
        </div>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2" for="address">Alamat</label>
        <textarea id="address" name="address" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400" placeholder="Alamat lengkap Pengguna"><?= old('address', $registration['address'] ?? ''); ?></textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2" for="service_id">Jenis Layanan</label>
            <select id="service_id" name="service_id" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400">
                <option value="">Pilih layanan</option>
                <?php foreach ($services as $service): ?>
                    <option value="<?= esc($service['id']); ?>" <?= old('service_id', $registration['service_id'] ?? '') == $service['id'] ? 'selected' : ''; ?>>
                        <?= esc($service['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2" for="status">Status</label>
            <select id="status" name="status" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400">
                <?php foreach ($statuses as $key => $status): ?>
                    <option value="<?= esc($key); ?>" <?= old('status', $registration['status'] ?? 'pending') === $key ? 'selected' : ''; ?>>
                        <?= esc($status['label']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <button type="submit" class="<?= $isFull ? 'w-full' : 'w-full md:w-auto'; ?> bg-yellow-400 text-white text-sm font-semibold px-4 py-3 rounded-xl hover:bg-yellow-500 transition">
        Simpan Pendaftaran
    </button>
</form>

