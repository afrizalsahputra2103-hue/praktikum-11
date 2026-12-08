<?php
$db = new Database();
$id = (int)($_GET['id'] ?? 0);
$artikel = $db->get("artikel", "id = {$id}")[0] ?? null;

if (!$artikel) {
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'judul' => $_POST['judul'],
        'isi'   => $_POST['isi']
    ];
    if ($db->update('artikel', $data, "id = {$id}")) {
        header("Location: /Lab10Web/artikel/index");
        exit;
    }
}
?>
<h2>Ubah Artikel</h2>
<?php
$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", $artikel['judul']);
$form->addField("isi", "Isi Artikel", "textarea", $artikel['isi']);
$form->displayForm();
?>
