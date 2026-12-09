<?php
<<<<<<< HEAD
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    private $pdo;
    public function __construct(DataBase $db) { $this->pdo = $db->getConnection(); }
    public function all(): array {
        return $this->pdo->query(
            'SELECT c.*, m.major_name, COUNT(s.student_id) AS student_count
             FROM classes c JOIN majors m ON m.major_code = c.major_code
             LEFT JOIN students s ON s.class_code = c.class_code
             GROUP BY c.class_code, c.class_name, c.major_code, m.major_name
             ORDER BY c.class_code'
        )->fetchAll();
    }
    public function findById(string $code): ?array {
        $stmt = $this->pdo->prepare('SELECT * FROM classes WHERE class_code = ?');
        $stmt->execute([$code]);
        return $stmt->fetch() ?: null;
    }
    public function save(string $code, string $name, string $major, bool $isUpdate = false): bool {
        if ($isUpdate) {
            $stmt = $this->pdo->prepare('UPDATE classes SET class_name = ?, major_code = ? WHERE class_code = ?');
            return $stmt->execute([$name, $major, $code]);
        }
        $stmt = $this->pdo->prepare('INSERT INTO classes (class_code, class_name, major_code) VALUES (?, ?, ?)');
        return $stmt->execute([$code, $name, $major]);
    }
    public function countStudents(string $code): int {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM students WHERE class_code = ?');
        $stmt->execute([$code]);
        return (int)$stmt->fetchColumn();
    }
    public function delete(string $code): bool {
        // Không cho xóa lớp có sinh viên để tránh ON DELETE CASCADE xóa dữ liệu.
        if ($this->countStudents($code) > 0) return false;
        $stmt = $this->pdo->prepare('DELETE FROM classes WHERE class_code = ?');
        return $stmt->execute([$code]);
    }
}
=======
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name 
                FROM classes c 
                JOIN majors m ON c.major_code = m.major_code 
                ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE class_code = :code LIMIT 1");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
}
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
