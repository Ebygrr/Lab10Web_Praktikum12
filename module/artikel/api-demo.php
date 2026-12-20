<?php defined('APP') or exit;
$user = Auth::currentUser();
?>
<h2>Demo Integrasi REST API dan Fetch</h2>
<p>Halaman ini mengambil daftar artikel melalui endpoint JSON. Tambah dan ubah data dilakukan dengan Fetch tanpa reload seluruh halaman.</p>

<div class="api-toolbar">
    <div>
        <strong>Status autentikasi:</strong>
        <?php if ($user): ?>
            <span class="badge publish">Login sebagai <?= e($user['nama']) ?></span>
        <?php else: ?>
            <span class="badge">Belum login</span>
        <?php endif; ?>
    </div>
    <div class="api-links">
        <a class="btn secondary" href="<?= e(url('api/artikel.php')) ?>" target="_blank" rel="noopener">Buka JSON API</a>
        <?php if (!$user): ?>
            <a class="btn" href="<?= e(url('auth/login')) ?>">Login untuk menulis</a>
        <?php endif; ?>
    </div>
</div>

<section id="api-demo"
         data-endpoint="<?= e(url('api/artikel.php')) ?>"
         data-csrf="<?= e(csrf_token()) ?>"
         data-authenticated="<?= $user ? '1' : '0' ?>">
    <div id="pesan-api" class="api-message" role="status" aria-live="polite"></div>

    <section class="api-form-panel">
        <h3 id="form-title">Tambah artikel melalui Fetch (POST)</h3>
        <form id="form-artikel">
            <input type="hidden" id="artikel-id" value="">
            <div class="form-field">
                <label for="judul">Judul</label>
                <input type="text" id="judul" maxlength="200" required placeholder="Masukkan judul artikel">
            </div>
            <div class="form-field">
                <label for="isi">Isi artikel</label>
                <textarea id="isi" rows="5" required placeholder="Tuliskan isi artikel"></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" id="tombol-simpan">Simpan artikel</button>
                <button type="button" id="batal-edit" class="secondary" hidden>Batalkan edit</button>
            </div>
            <?php if (!$user): ?>
                <small class="hint">Form tetap ditampilkan untuk pengujian. Saat belum login, POST akan ditolak server dengan status HTTP 401.</small>
            <?php else: ?>
                <small class="hint">Request perubahan data dilindungi session login dan token CSRF.</small>
            <?php endif; ?>
        </form>
    </section>

    <section class="api-list-panel">
        <div class="section-heading">
            <h3>Daftar artikel dari API (GET)</h3>
            <button type="button" id="muat-ulang" class="secondary">Muat ulang</button>
        </div>
        <div id="daftar-artikel" aria-live="polite" aria-busy="true">Data sedang disiapkan...</div>
    </section>
</section>

<p class="hint">Catatan: tombol edit menggunakan PUT (mengirim judul dan isi), sedangkan contoh PATCH dapat diuji melalui Postman/Thunder Client atau perintah cURL pada README.</p>
<script src="<?= e(url('assets/js/artikel-api.js')) ?>" defer></script>
