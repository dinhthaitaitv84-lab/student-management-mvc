<?php
// Sao chép thành config/database.local.php để thiết lập riêng trên máy của bạn.
// Tuyệt đối không commit file database.local.php có thông tin kết nối thực.
return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'dbname' => 'student_db',
    'username' => 'root',
    'password' => '',
];
