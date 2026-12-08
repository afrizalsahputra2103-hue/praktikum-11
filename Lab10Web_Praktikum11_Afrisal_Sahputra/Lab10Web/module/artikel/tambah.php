<?php
$db = new Database();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'judul'   => $_POST['judul'],
        'isi'     => $_POST['isi'],
        'penulis' => Auth::user()['nama']
    ];
    if ($db->insert('artikel', $data)) {
        header("Location: /Lab10Web/artikel/index");
        exit;
    }
}
?>
<h2>Tambah Artikel Baru</h2>
<?php
$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text");
$form->addField("isi", "Isi Artikel", "textarea");
$form->displayForm();
?>
