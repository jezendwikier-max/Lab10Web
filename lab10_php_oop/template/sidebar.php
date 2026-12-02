<nav>
    <?php if (isLoggedIn()): ?>
        <a class="<?= isActive('dashboard') ?>" href="<?= e(url('dashboard')) ?>">Dashboard</a>
        <a class="<?= isActive('user/') ?>" href="<?= e(url('user/index')) ?>">Data Pengguna</a>
        <a class="<?= isActive('artikel/') ?>" href="<?= e(url('artikel/index')) ?>">Data Artikel</a>
        <a class="<?= isActive('kategori/') ?>" href="<?= e(url('kategori/index')) ?>">Data Kategori</a>
        <a href="<?= e(url('logout')) ?>">Logout (<?= e($_SESSION['admin_username'] ?? '') ?>)</a>
    <?php else: ?>
        <a class="<?= isActive('login') ?>" href="<?= e(url('login')) ?>">Login</a>
    <?php endif; ?>
</nav>
