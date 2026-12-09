<?php
<<<<<<< HEAD
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    private $pdo;
    public function __construct(DataBase $db) { $this->pdo = $db->getConnection(); }
    public function all(): array {
        return $this->pdo->query(
            'SELECT m.*, COUNT(c.class_code) AS class_count FROM majors m
             LEFT JOIN classes c ON c.major_code = m.major_code
             GROUP BY m.major_code, m.major_name ORDER BY m.major_code'
        )->fetchAll();
    }
    public function findById(string $code): ?array {
        $stmt = $this->pdo->prepare('SELECT * FROM majors WHERE major_code = ?');
        $stmt->execute([$code]);
        return $stmt->fetch() ?: null;
    }
    public function save(string $code, string $name, bool $isUpdate = false): bool {
        if ($isUpdate) {
            $stmt = $this->pdo->prepare('UPDATE majors SET major_name = ? WHERE major_code = ?');
            return $stmt->execute([$name, $code]);
        }
        $stmt = $this->pdo->prepare('INSERT INTO majors (major_code, major_name) VALUES (?, ?)');
        return $stmt->execute([$code, $name]);
    }
    public function countClasses(string $code): int {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM classes WHERE major_code = ?');
        $stmt->execute([$code]);
        return (int)$stmt->fetchColumn();
    }
    public function delete(string $code): bool {
        if ($this->countClasses($code) > 0) return false;
        $stmt = $this->pdo->prepare('DELETE FROM majors WHERE major_code = ?');
        return $stmt->execute([$code]);
    }
}
=======
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
