<?php
/**
 * Autentikasi session sederhana untuk kebutuhan Praktikum 12.
 * Akun aplikasi disimpan terpisah dari tabel users latihan Praktikum 10.
 */
class Auth
{
    private $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function login($email, $password)
    {
        $user = $this->db->getApiUserByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => (int) $user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];

        // Buat token CSRF baru setelah proses login berhasil.
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return true;
    }

    public static function check()
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']);
    }

    public static function currentUser()
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    public static function logout()
    {
        unset($_SESSION['user'], $_SESSION['csrf']);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
}
