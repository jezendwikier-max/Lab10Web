<?php
if (isLoggedIn()) {
    redirect('dashboard');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrfValid()) {
        $error = 'Token keamanan tidak valid. Muat ulang halaman.';
    } else {
        $admin = $db->getAdminByUsername($username);

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            setFlash('sukses', 'Login berhasil.');
            redirect('dashboard');
        }
        $error = 'Username atau password salah.';
    }
}
?>
<section>
    <h2>Login</h2>
    <?php if ($error): ?>
        <div class="alert alert-gagal"><?= e($error) ?></div>
    <?php endif; ?>
    <?php
    $form = new Form(url('login'), 'Masuk');
    $form->addHidden('csrf', csrfToken());
    $form->addField('username', 'Username', 'text', [], true);
    $form->addField('password', 'Password', 'password', [], true);
    $form->displayForm();
    ?>
    <p class="hint">Akun contoh: admin / admin123</p>
</section>
