<?php
// Hapus hanya lewat POST + token CSRF, bukan lewat URL GET.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('gagal', 'Penghapusan harus melalui tombol Hapus.');
    redirect('user/index');
}

if (!csrfValid()) {
    setFlash('gagal', 'Token keamanan tidak valid.');
    redirect('user/index');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    setFlash('gagal', 'ID tidak valid.');
    redirect('user/index');
}

if (!$db->getUser($id)) {
    setFlash('gagal', 'Data tidak ditemukan.');
    redirect('user/index');
}

$db->deleteUser($id);
setFlash('sukses', 'Pengguna berhasil dihapus.');
redirect('user/index');
