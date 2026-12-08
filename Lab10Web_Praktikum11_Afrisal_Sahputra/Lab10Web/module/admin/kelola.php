<?php
$db = new Database();
$users = $db->get("users");
?>
<h2>Halaman Pengelolaan Pengguna (Khusus Admin)</h2>
<div class="alert">Halaman ini dilindungi oleh <code>Auth::requireRole('admin')</code>.</div>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= htmlspecialchars((string)$u['id']) ?></td>
            <td><?= htmlspecialchars($u['nama']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><strong><?= htmlspecialchars($u['role']) ?></strong></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
