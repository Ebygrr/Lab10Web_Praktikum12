<?php
// Konfigurasi aplikasi. Sesuaikan dengan lingkungan lokal Anda.
// Jangan unggah kredensial database produksi ke repository publik.
return [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop",
    // Path folder project di web server (tanpa slash di akhir).
    // Harus sama dengan RewriteBase pada .htaccess.
    "base_url" => "/Lab10Web",
];
