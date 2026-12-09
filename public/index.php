<?php
<<<<<<< HEAD
// Front Controller: mọi yêu cầu đều đi qua tập tin này.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../routes/Router.php';
(new Router())->dispatch();
=======
// public/index.php
// 1. Khởi tạo Session hệ thống
session_start();
// 2. Nạp Lớp Router
require_once __DIR__ . '/../routes/Router.php';
// 3. Khởi tạo và thực thi Router
$router = new Router();
$router->dispatch();
?>
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
