<?php
$db = new Database();
$data = $db->get("artikel");
?>
<h2>Daftar Artikel</h2>
<?php if (Auth::check()): ?>
    <a href="/Lab10Web/artikel/tambah" class="btn">+ Tambah Artikel</a>
<?php endif; ?>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Penulis</th>
            <?php if (Auth::check()): ?>
                <th>Aksi</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($data as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['isi']) ?></td>
            <td><?= htmlspecialchars($row['penulis']) ?></td>
            <?php if (Auth::check()): ?>
            <td>
                <a href="/Lab10Web/artikel/ubah?id=<?= $row['id'] ?>">Ubah</a> |
                <a href="/Lab10Web/artikel/hapus?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus artikel?')">Hapus</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
