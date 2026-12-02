<?php $rows = $db->getAllArtikel(); ?>
<h2>Daftar Artikel</h2>
<p><a href="<?= e(url("artikel/tambah")) ?>">+ Tambah Artikel</a></p>
<table class="data">
<tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
<?php foreach ($rows as $i => $r): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= e($r["judul"]) ?></td>
    <td><?= e($r["kategori"]) ?></td>
    <td><?= e($r["status"]) ?></td>
    <td><?= e($r["tag"]) ?></td>
    <td>
        <a href="<?= e(url("artikel/ubah", ["id" => $r["id"]])) ?>">Ubah</a>
        <form class="inline" method="POST" action="<?= e(url("artikel/hapus")) ?>"
              onsubmit="return confirm('Hapus artikel ini?')">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= e($r["id"]) ?>">
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6">Belum ada data.</td></tr><?php endif; ?>
</table>
