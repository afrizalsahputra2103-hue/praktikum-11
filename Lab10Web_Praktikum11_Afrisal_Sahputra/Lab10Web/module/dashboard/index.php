<?php $user = Auth::user(); ?>
<h2>Dashboard Utama</h2>
<div class="card-info">
    <p>Selamat datang kembali, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>!</p>
    <p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
    <p>Role Akun: <strong><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></strong></p>
</div>
<p>Anda telah berhasil masuk ke area terproteksi menggunakan mekanisme PHP Session.</p>
<br>
<a href="/Lab10Web/auth/logout" class="btn btn-danger">Logout</a>
