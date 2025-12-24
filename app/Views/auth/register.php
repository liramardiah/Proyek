<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundish | Registrasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"/>
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #fff8e6 0%, #fffef9 100%); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-lg">
        <div class="bg-white rounded-3xl shadow-xl border border-yellow-50 px-8 py-8">
            <div class="mb-8 text-center">
                <div class="flex justify-center mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-yellow-400 text-white font-bold text-xl flex items-center justify-center">
                        L
                    </div>
                </div>
                <h1 class="text-2xl font-semibold text-slate-900">Buat Akun</h1>
                <p class="text-sm text-slate-500 mt-1">Isi data Anda untuk mulai memantau pesanan.</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-4 px-4 py-3 bg-rose-50 text-rose-600 rounded-xl text-sm">
                    <?= esc(session()->getFlashdata('error')); ?>
                </div>
            <?php endif; ?>

            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if (!empty($errors)): ?>
                <div class="mb-4 px-4 py-3 bg-rose-50 text-rose-600 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach ((array) $errors as $message): ?>
                            <li><?= esc($message); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="space-y-6" method="post" action="<?= site_url('register'); ?>">
                <?= csrf_field(); ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-slate-700">Nama Lengkap</label>
                        <input type="text" name="name" value="<?= old('name'); ?>" required
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-700">Username</label>
                        <input type="text" name="username" value="<?= old('username'); ?>" required
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-slate-700">Email</label>
                        <input type="email" name="email" value="<?= old('email'); ?>"
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-700">No. Telepon</label>
                        <input type="text" name="phone" value="<?= old('phone'); ?>"
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-slate-700">Password</label>
                        <?php $errPass = $errors['password'] ?? null; ?>
                        <input type="password" name="password" required
                            class="mt-2 w-full rounded-2xl border px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-400 <?= $errPass ? 'border-rose-400 ring-rose-200' : 'border-slate-200'; ?>">
                        <?php if ($errPass): ?>
                            <p class="text-xs text-rose-600 mt-1"><?= esc($errPass); ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-700">Konfirmasi Password</label>
                        <?php $errPassConf = $errors['password_confirm'] ?? null; ?>
                        <input type="password" name="password_confirm" required
                            class="mt-2 w-full rounded-2xl border px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-400 <?= $errPassConf ? 'border-rose-400 ring-rose-200' : 'border-slate-200'; ?>">
                        <?php if ($errPassConf): ?>
                            <p class="text-xs text-rose-600 mt-1"><?= esc($errPassConf); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Role</label>
                    <select name="role" required
                        class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-400">
                        <option value="user" <?= old('role') === 'user' ? 'selected' : (!old('role') ? 'selected' : ''); ?>>User</option>
                        <option value="karyawan" <?= old('role') === 'karyawan' ? 'selected' : ''; ?>>Karyawan</option>
                        <option value="admin" <?= old('role') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <p class="text-xs text-slate-400 mt-1">Pilih "User" untuk mendaftar sebagai pelanggan biasa.</p>
                </div>

                <button type="submit"
                    class="w-full bg-yellow-400 hover:bg-yellow-500 text-white font-semibold py-3 rounded-2xl transition">
                    Daftar Sekarang
                </button>

                <p class="text-center text-sm text-slate-500 mt-3">
                    Sudah punya akun?
                    <a href="<?= site_url('login'); ?>" class="text-yellow-500 font-semibold">Login</a>
                </p>
            </form>
        </div>
    </div>
</body>

</html>


