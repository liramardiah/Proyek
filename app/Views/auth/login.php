<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundish | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"/>
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #fff8e6 0%, #fffef9 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="max-w-md w-full">
        <div class="text-center mb-10">
            <div class="mx-auto w-16 h-16 rounded-3xl bg-yellow-400 flex items-center justify-center text-3xl font-bold text-white mb-4">
                L
            </div>
            <h1 class="text-3xl font-semibold text-slate-900">Laundish</h1>
            <p class="text-sm text-slate-500 mt-1">Sistem Informasi Laundry Terpadu</p>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-yellow-50 px-8 py-8">
            <div class="mb-8">
                <h2 class="text-2xl font-semibold text-slate-900">Selamat Datang</h2>
                <p class="text-sm text-slate-500 mt-1">Masuk ke akun Anda untuk melanjutkan</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-4 px-4 py-3 bg-rose-50 text-rose-600 rounded-xl text-sm">
                    <?= esc(session()->getFlashdata('error')); ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="mb-4 px-4 py-3 bg-emerald-50 text-emerald-600 rounded-xl text-sm">
                    <?= esc(session()->getFlashdata('success')); ?>
                </div>
            <?php endif; ?>

            <form class="space-y-5" method="post" action="<?= site_url('login'); ?>">
                <?= csrf_field(); ?>
                <div>
                    <label for="username" class="text-sm font-semibold text-slate-700">Username</label>
                    <input type="text" id="username" name="username" value="<?= old('username'); ?>" placeholder="Masukkan Username" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400" required>
                </div>

               <div>
                    <label class="text-sm font-semibold text-slate-700">Password</label>
                    <input type="password" id="password" name="password" value="<?= old('password'); ?>" placeholder="Masukkan Password"
                        class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-400">
                </div>

                <div>
                    <label for="role" class="text-sm font-semibold text-slate-700">Masuk sebagai</label>
                    <select id="role" name="role" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400" required>
                        <option value="" disabled <?= old('role') ? '' : 'selected'; ?>>Pilih peran</option>
                        <option value="admin" <?= old('role') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="karyawan" <?= old('role') === 'karyawan' ? 'selected' : ''; ?>>Karyawan</option>
                        <option value="user" <?= old('role') === 'user' ? 'selected' : ''; ?>>User</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-white text-sm font-semibold px-4 py-3 rounded-2xl transition">
                    Masuk
                </button>

                <p class="text-center text-sm text-slate-500">
                    Belum punya akun? <a href="<?= site_url('register'); ?>" class="text-yellow-500 font-semibold">Daftar sekarang</a>
                </p>
            </form>
        </div>
    </div>

</body>
</html>

