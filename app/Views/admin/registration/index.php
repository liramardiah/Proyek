<?php
    $this->setVar('title', $title ?? 'Pendaftaran | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Pendaftaran');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Daftarkan Pengguna baru untuk layanan berlangganan');
    $this->setVar('active', $active ?? 'registration');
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

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Form Pendaftaran</h2>
                    <p class="text-xs text-slate-500 mt-1">Lengkapi data Pengguna untuk membuat akun baru</p>
                </div>
                <a href="<?= site_url('admin/registration/create'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-yellow-500 hover:text-yellow-600">
                    Lihat versi penuh
                    <i class="ri-arrow-right-line"></i>
                </a>
            </div>

            <?= view('admin/registration/partials/form-mini', [
                'registration' => [
                    'name'       => '',
                    'email'      => '',
                    'phone'      => '',
                    'address'    => '',
                    'service_id' => '',
                    'join_date'  => date('Y-m-d'),
                    'status'     => 'pending',
                ],
                'services'    => $services ?? [],
                'statuses'    => $statuses,
            ]); ?>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Riwayat Pendaftaran</h2>
                    <p class="text-xs text-slate-500 mt-1">Pendaftaran terbaru dari Pengguna</p>
                </div>
                <a href="<?= site_url('admin/registration/create'); ?>" class="inline-flex items-center gap-2 bg-yellow-400 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-yellow-500 transition">
                    <i class="ri-add-line text-lg"></i>
                    Tambah Pendaftaran
                </a>
            </div>

            <div class="mt-6 space-y-4">
                <?php if (!empty($registrations)): ?>
                    <?php foreach ($registrations as $registration): ?>
                        <?php $status = $statuses[$registration['status']] ?? ['label' => ucfirst($registration['status']), 'class' => 'bg-slate-100 text-slate-600']; ?>
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border border-slate-100 rounded-2xl px-4 py-4 hover:border-yellow-300 transition">
                            <div>
                                <p class="text-sm font-semibold text-slate-900"><?= esc($registration['name']); ?></p>
                                <p class="text-xs text-slate-500 mt-1"><?= esc($registration['service_name'] ?? '-'); ?></p>
                                <p class="text-xs text-slate-400 mt-1"><?= esc($registration['join_date'] ?? '-'); ?></p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= esc($status['class']); ?>">
                                    <?= esc($status['label']); ?>
                                </span>
                                <a href="<?= site_url('admin/registration/' . $registration['id']); ?>" class="text-xs font-semibold text-yellow-500 hover:text-yellow-600">
                                    Detail
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-slate-400 py-10">
                        Belum ada pendaftaran tercatat.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?= $this->endSection(); ?>

