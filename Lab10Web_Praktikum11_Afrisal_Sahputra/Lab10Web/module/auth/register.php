<?php
$pesan = "";
$isError = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
        $isError = true;
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
        $isError = true;
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
        $isError = true;
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
                $isError = true;
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan = "Registrasi berhasil. Silakan login.";
                } else {
                    $pesan = "Registrasi gagal.";
                    $isError = true;
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
            $isError = true;
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?>
    <div class="alert <?= $isError ? 'alert-error' : '' ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php endif; ?>

<form method="post">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password (minimal 8 karakter)</label>
    <input type="password" name="password" minlength="8" required>

    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi" minlength="8" required>

    <button type="submit">Daftar</button>
</form>
<p style="margin-top: 14px;"><a href="/Lab10Web/auth/login">Sudah punya akun? Login di sini</a></p>
