<?php
<<<<<<< HEAD
require_once __DIR__ . '/../../config/DataBase.php';
class UserModel {
    private $pdo;
    public function __construct(DataBase $db) { $this->pdo = $db->getConnection(); }
    public function authenticate(string $username, string $password) {
        $user = $this->findByUsername($username);
        return ($user && password_verify($password, $user['password'])) ? $user : false;
    }
    public function all(): array {
        return $this->pdo->query('SELECT username, role FROM users ORDER BY username')->fetchAll();
    }
    public function findByUsername(string $username): ?array {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        return $stmt->fetch() ?: null;
    }
    public function adminCount(): int {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    }
    public function create(string $username, string $password, string $role): bool {
        $stmt = $this->pdo->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
        return $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role]);
    }
    public function update(string $username, string $role, string $password = ''): bool {
        if ($password !== '') {
            $stmt = $this->pdo->prepare('UPDATE users SET role = ?, password = ? WHERE username = ?');
            return $stmt->execute([$role, password_hash($password, PASSWORD_DEFAULT), $username]);
        }
        $stmt = $this->pdo->prepare('UPDATE users SET role = ? WHERE username = ?');
        return $stmt->execute([$role, $username]);
    }
    public function delete(string $username): bool {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE username = ?');
        return $stmt->execute([$username]);
    }
}
=======
// app/models/UserModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class UserModel {
    public $username;
    public $password;
    public $role;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function authenticate($username, $password) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
