<?php defined('APP') or exit; $loggedInUser = Auth::currentUser(); ?>
<nav>
    <strong>Artikel</strong>
    <a href="<?= e(url('artikel/index')) ?>">Daftar Artikel</a>
    <a href="<?= e(url('artikel/tambah')) ?>">Tambah Artikel</a>
    <a href="<?= e(url('artikel/api-demo')) ?>">Demo REST API</a>

    <strong>Kategori</strong>
    <a href="<?= e(url('kategori/index')) ?>">Daftar Kategori</a>
    <a href="<?= e(url('kategori/tambah')) ?>">Tambah Kategori</a>

    <strong>Akun</strong>
    <?php if ($loggedInUser): ?>
        <span class="nav-user"><?= e($loggedInUser['nama']) ?></span>
        <form method="post" action="<?= e(url('auth/logout')) ?>" class="nav-logout">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <button type="submit" class="secondary">Logout</button>
        </form>
    <?php else: ?>
        <a href="<?= e(url('auth/login')) ?>">Login</a>
    <?php endif; ?>
</nav>
