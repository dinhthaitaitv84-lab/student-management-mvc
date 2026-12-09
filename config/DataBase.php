<?php
// Kết nối MySQL/MariaDB qua PDO. Có thể ghi đè cấu hình riêng trên máy,
// trong config/database.local.php (đã được loại trừ khỏi Git).
class DataBase {
    private $pdo;
    public function __construct() {
        $settings = ['host' => '127.0.0.1', 'port' => 3306, 'dbname' => 'student_db', 'username' => 'root', 'password' => ''];
        $local = __DIR__ . '/database.local.php';
        if (is_file($local)) {
            $custom = require $local;
            if (is_array($custom)) $settings = array_merge($settings, $custom);
        }
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $settings['host'], (int)$settings['port'], $settings['dbname']);
        try {
            $this->pdo = new PDO($dsn, $settings['username'], $settings['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            // Không hiển thị mật khẩu, cấu hình hoặc stack trace cho người dùng.
            error_log('Database connection error: ' . $exception->getMessage());
            http_response_code(503);
            exit('Không kết nối được cơ sở dữ liệu. Hãy kiểm tra XAMPP, student_db và cấu hình config/database.local.php.');
        }
    }
    public function getConnection(): PDO { return $this->pdo; }
}
