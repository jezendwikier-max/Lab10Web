<?php
// Form bersama untuk tambah dan ubah pengguna.
// Disediakan pemanggil: $nama, $email, $aksi, $tombol, $pesanSukses, $simpan
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = input('nama');
    $email = input('email');

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman.';
    }
    if ($nama === '') {
        $errors[] = 'Nama wajib diisi.';
    }
    if (mb_strlen($nama) > 100 || mb_strlen($email) > 100) {
        $errors[] = 'Nama dan email maksimal 100 karakter.';
    }
    if (!validasiEmail($email)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (!$errors) {
        $simpan($nama, $email);
        setFlash('sukses', $pesanSukses);
        redirect('user/index');
    }
}

foreach ($errors as $err) {
    echo '<div class="alert alert-gagal">' . e($err) . '</div>';
}

$form = new Form($aksi, $tombol);
$form->addHidden('csrf', csrfToken());
$form->addField('nama', 'Nama', 'text', [], true, $nama);
$form->addField('email', 'Email', 'email', [], true, $email);
$form->displayForm();
?>
<p><a href="<?= e(url('user/index')) ?>">Batal</a></p>
