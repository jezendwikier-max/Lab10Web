<?php
$users = $db->getAllUsers();
?>
<section>
    <h2>Data Pengguna</h2>
    <p><a class="btn" href="<?= e(url('user/tambah')) ?>">Tambah Pengguna</a></p>

    <table>
        <thead>
            <tr><th>No</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (!$users): ?>
            <tr><td colspan="4">Belum ada data.</td></tr>
        <?php endif; ?>
        <?php foreach ($users as $i => $u): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($u['nama']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td>
                    <a href="<?= e(url('user/ubah', ['id' => $u['id']])) ?>">Ubah</a>
                    <form class="inline" method="post" action="<?= e(url('user/hapus')) ?>"
                          onsubmit="return confirm('Hapus pengguna ini?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
