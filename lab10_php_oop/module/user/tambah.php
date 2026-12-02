<h2>Tambah Pengguna</h2>
<?php
$nama = '';
$email = '';
$aksi = url('user/tambah');
$tombol = 'Simpan';
$pesanSukses = 'Pengguna berhasil ditambahkan.';
$simpan = function ($n, $m) use ($db) { $db->insertUser($n, $m); };
require __DIR__ . '/_form.php';
