-- Jalankan setelah database/latihan_oop.sql.
-- Tabel akun login dipisahkan dari tabel users latihan Praktikum 10.
USE latihan_oop;

CREATE TABLE IF NOT EXISTS api_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun demo untuk pengujian API Praktikum 12.
-- Email: admin@lab10web.test | Password: praktikum12
INSERT INTO api_users (nama, email, password_hash, role)
VALUES (
    'Administrator Praktikum',
    'admin@lab10web.test',
    '$2y$12$cg7XkG5cblDXul0PwcpngOuQInskuIvU.WQVirh.zTG.nMyoBRGna',
    'admin'
)
ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    password_hash = VALUES(password_hash),
    role = VALUES(role);
