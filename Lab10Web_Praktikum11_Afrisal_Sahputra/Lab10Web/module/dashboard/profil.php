<?php $user = Auth::user(); ?>
<h2>Profil Pengguna</h2>
<table>
    <tr>
        <th>ID Pengguna</th>
        <td><?= htmlspecialchars((string)$user["id"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Nama Lengkap</th>
        <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Alamat Email</th>
        <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Hak Akses (Role)</th>
        <td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
</table>
