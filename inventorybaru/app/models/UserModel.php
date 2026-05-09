<?php

require_once __DIR__ . '/../config/database.php';

class UserModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Ambil semua user beserta nama role
    public function getAll()
    {
        return $this->db->query("
            SELECT 
                u.id_user,
                u.username,
                u.is_active,
                r.nama_role
            FROM users u
            JOIN roles r ON u.id_role = r.id_role
            ORDER BY u.username
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil user berdasarkan ID (join role)
    public function findById(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT u.id_user, u.username, u.id_role, u.is_active, r.nama_role
            FROM users u
            JOIN roles r ON u.id_role = r.id_role
            WHERE u.id_user = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ambil semua role (untuk dropdown)
    public function getAllRoles()
    {
        return $this->db->query("
            SELECT id_role, nama_role FROM roles
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cek apakah username sudah dipakai (opsional exclude ID untuk update)
    public function isUsernameTaken(string $username, int $excludeId = 0): bool
    {
        if ($excludeId > 0) {
            $stmt = $this->db->prepare("
                SELECT 1 FROM users WHERE username = ? AND id_user != ?
            ");
            $stmt->execute([$username, $excludeId]);
        } else {
            $stmt = $this->db->prepare("
                SELECT 1 FROM users WHERE username = ?
            ");
            $stmt->execute([$username]);
        }

        return (bool) $stmt->fetch();
    }

    // Insert user baru
    public function insert(string $username, string $hashedPassword, int $idRole): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (username, password, id_role, is_active)
            VALUES (?, ?, ?, 1)
        ");
        return $stmt->execute([$username, $hashedPassword, $idRole]);
    }

    // Update username saja
    public function updateUsername(int $id, string $username): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users SET username = ? WHERE id_user = ?
        ");
        return $stmt->execute([$username, $id]);
    }

    // Update username + password
    public function updateUsernamePassword(int $id, string $username, string $hashedPassword): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users SET username = ?, password = ? WHERE id_user = ?
        ");
        return $stmt->execute([$username, $hashedPassword, $id]);
    }

    // Toggle aktif / nonaktif
    public function toggle(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET is_active = IF(is_active = 1, 0, 1)
            WHERE id_user = ?
        ");
        return $stmt->execute([$id]);
    }
}
