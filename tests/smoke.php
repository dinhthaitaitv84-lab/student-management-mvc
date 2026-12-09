<?php
// Chạy: php tests/smoke.php
// Kiểm tra cấu trúc mã nguồn, không cần MySQL. KHÔNG thay thế kiểm thử XAMPP.
require_once __DIR__ . '/../config/helpers.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$checks = 0;
function check(bool $condition, string $message): void {
    global $checks;
    if (!$condition) { fwrite(STDERR, "FAIL: $message\n"); exit(1); }
    $checks++;
    echo "OK: $message\n";
}
check(e('<script>alert(1)</script>') === '&lt;script&gt;alert(1)&lt;/script&gt;', 'Escape HTML');
check(strlen(csrf_token()) === 64, 'CSRF token random 32 bytes');
check(csrf_token() === csrf_token(), 'CSRF token stable trong session');
check(text_length('Công nghệ thông tin') === 19, 'Dem ky tu Unicode');
check(str_contains(csrf_field(), 'name="csrf_token"'), 'Truong CSRF cho form');
$sql = file_get_contents(__DIR__ . '/../database/database.sql');
foreach (['users','majors','classes','students'] as $table) {
    check(str_contains($sql, 'CREATE TABLE IF NOT EXISTS `' . $table . '`'), 'Bang database ' . $table);
}
preg_match_all("/\\x27(\\$2y\\$[^\\x27]+)\\x27/", $sql, $matches);
check(count($matches[1]) === 2 && password_verify('123456', $matches[1][0]) && password_verify('123456', $matches[1][1]), 'Hash tai khoan demo');
foreach (['Student','Class','Major','User'] as $name) {
    check(is_file(__DIR__ . '/../app/controllers/' . $name . 'Controller.php'), 'Controller ' . $name);
    check(is_file(__DIR__ . '/../app/models/' . $name . 'Model.php'), 'Model ' . $name);
}
foreach (['classes','majors','users'] as $name) {
    check(is_file(__DIR__ . '/../app/views/' . $name . '/index.php'), 'View ' . $name);
}
echo "\n$checks smoke checks passed (khong can ket noi DB).\n";
