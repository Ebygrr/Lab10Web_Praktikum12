<?php defined('APP') or exit;
if (Auth::check()) {
    redirect('artikel/api-demo');
}

$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Token keamanan tidak valid. Muat ulang halaman.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Masukkan email dan password yang valid.';
    } else {
        try {
            $auth = new Auth(new Database());
            if ($auth->login($email, $password)) {
                flash('Login berhasil. Sekarang Anda dapat mengirim data melalui API.');
                redirect('artikel/api-demo');
            }
            $error = 'Email atau password salah.';
        } catch (Throwable $e) {
            error_log('[Login] ' . $e->getMessage());
            $error = 'Login gagal. Periksa koneksi database dan tabel api_users.';
        }
    }
}
?>
<h2>Login Praktikum 12</h2>
<p>Login diperlukan untuk menambah, mengubah, dan menghapus artikel melalui REST API. Data GET tetap dapat dilihat tanpa login.</p>
<?php if ($error !== ''): ?>
    <div class="alert error-box" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<form method="post" action="">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="form-field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required>
    </div>
    <div class="form-field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
    </div>
    <button type="submit">Login</button>
</form>
<div class="info-panel">
    <strong>Akun demo</strong>
    <p>Email: <code>admin@lab10web.test</code><br>Password: <code>praktikum12</code></p>
    <small>Ganti password demo atau hapus akun ini sebelum project dipasang di server publik.</small>
</div>
