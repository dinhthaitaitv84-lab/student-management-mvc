<?php
// Router đọc action từ URL rồi chuyển đến Controller tương ứng.
class Router {
    private $routes = [
        'login' => ['AuthController', 'login'],
        'logout' => ['AuthController', 'logout'],
        'students' => ['StudentController', 'index'],
        'student-detail' => ['StudentController', 'detail'],
        'student-create' => ['StudentController', 'create'],
        'student-edit' => ['StudentController', 'edit'],
        'student-delete' => ['StudentController', 'delete'],
        'classes' => ['ClassController', 'index'],
        'class-create' => ['ClassController', 'create'],
        'class-edit' => ['ClassController', 'edit'],
        'class-delete' => ['ClassController', 'delete'],
        'majors' => ['MajorController', 'index'],
        'major-create' => ['MajorController', 'create'],
        'major-edit' => ['MajorController', 'edit'],
        'major-delete' => ['MajorController', 'delete'],
        'users' => ['UserController', 'index'],
        'user-create' => ['UserController', 'create'],
        'user-edit' => ['UserController', 'edit'],
        'user-delete' => ['UserController', 'delete'],
    ];
    public function dispatch(): void {
        $action = (string)($_GET['action'] ?? 'students');
        if (!isset($this->routes[$action])) {
            http_response_code(404);
            exit('404 - Trang không tồn tại.');
        }
        [$controllerName, $methodName] = $this->routes[$action];
        require_once __DIR__ . '/../app/controllers/' . $controllerName . '.php';
        $controller = new $controllerName();
        $controller->$methodName($_GET['id'] ?? null);
    }
}
