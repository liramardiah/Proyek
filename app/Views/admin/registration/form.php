<?php
    $this->setVar('title', $title ?? 'Form Pendaftaran | Laundish');
    $this->setVar('pageTitle', $pageTitle ?? 'Form Pendaftaran');
    $this->setVar('pageSubtitle', $pageSubtitle ?? 'Lengkapi data pendaftaran Pengguna');
    $this->setVar('active', $active ?? 'registration');

    $registration = $registration ?? [];
    $services     = $services ?? [];
    $statuses     = $statuses ?? [];
    $formAction   = $formAction ?? site_url('admin/registration');
?>

<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
    <div class="mb-6">
        <a href="<?= site_url('admin/registration'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
            <i class="ri-arrow-left-line"></i>
            Kembali ke daftar pendaftaran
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
        <?= view('admin/registration/partials/form-mini', [
            'registration' => $registration,
            'services'     => $services,
            'statuses'     => $statuses,
            'formAction'   => $formAction,
            'isFull'       => true,
        ]); ?>
    </div>
<?= $this->endSection(); ?>

