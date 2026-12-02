<?php
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$user = $id ? $db->getUser($id) : null;

if (!$user) {
    setFlash('gagal', 'Data pengguna tidak ditemukan.');
    redirect('user/index');
}
?>
<h2>Ubah Pengguna</h2>
<?php
$nama = $user['nama'];
$email = $user['email'];
$aksi = url('user/ubah', ['id' => $id]);
$tombol = 'Perbarui';
$pesanSukses = 'Pengguna berhasil diperbarui.';
$simpan = function ($n, $m) use ($db, $id) { $db->updateUser($id, $n, $m); };
require __DIR__ . '/_form.php';
