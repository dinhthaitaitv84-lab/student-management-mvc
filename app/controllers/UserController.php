<?php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';
class UserController {
    private $model;
    public function __construct() {
        if (!isset($_SESSION['user'])) redirect_to('login');
        require_admin();
        $this->model = new UserModel(new DataBase());
    }
    public function index(): void {
        $users = $this->model->all();
        require __DIR__ . '/../views/users/index.php';
    }
    public function create(): void {
        $user = ['username'=>'', 'role'=>'user'];
        $error = ''; $isEdit = false;
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            verify_csrf();
            $user = ['username'=>trim((string)($_POST['username'] ?? '')), 'role'=>trim((string)($_POST['role'] ?? ''))];
            $password = (string)($_POST['password'] ?? '');
            $error = $this->validate($user, $password, false);
            if (!$error && $this->model->findByUsername($user['username'])) $error = 'Tên đăng nhập đã tồn tại.';
            if (!$error) {
                $this->model->create($user['username'], $password, $user['role']);
                flash('success', 'Đã tạo tài khoản.'); redirect_to('users');
            }
        }
        require __DIR__ . '/../views/users/form.php';
    }
    public function edit($id = null): void {
        $user = $this->model->findByUsername((string)$id);
        if (!$user) { http_response_code(404); exit('Không tìm thấy tài khoản.'); }
        $error = ''; $isEdit = true;
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            verify_csrf();
            $newRole = trim((string)($_POST['role'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $updated = ['username'=>$user['username'], 'role'=>$newRole];
            $error = $this->validate($updated, $password, true);
            if (!$error && $user['role'] === 'admin' && $newRole !== 'admin' && $this->model->adminCount() <= 1) {
                $error = 'Phải giữ lại ít nhất một tài khoản quản trị.';
            }
            if (!$error && $user['username'] === $_SESSION['user']['username'] && $newRole !== 'admin') {
                $error = 'Không thể tự hạ quyền tài khoản đang đăng nhập.';
            }
            if (!$error) {
                $this->model->update($user['username'], $newRole, $password);
                flash('success', 'Đã cập nhật tài khoản.'); redirect_to('users');
            }
            $user['role'] = $newRole;
        }
        require __DIR__ . '/../views/users/form.php';
    }
    public function delete($id = null): void {
        require_post(); verify_csrf();
        $username = (string)$id;
        $user = $this->model->findByUsername($username);
        if (!$user) flash('danger', 'Không tìm thấy tài khoản.');
        elseif ($username === $_SESSION['user']['username']) flash('danger', 'Không thể xóa tài khoản đang đăng nhập.');
        elseif ($user['role'] === 'admin' && $this->model->adminCount() <= 1) flash('danger', 'Phải giữ lại ít nhất một quản trị viên.');
        else { $this->model->delete($username); flash('success', 'Đã xóa tài khoản.'); }
        redirect_to('users');
    }
    private function validate(array $user, string $password, bool $isEdit): string {
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $user['username'])) return 'Tên tài khoản từ 3–50 ký tự, chỉ gồm chữ, số, dấu chấm, gạch ngang và gạch dưới.';
        if (!in_array($user['role'], ['admin','user'], true)) return 'Vai trò không hợp lệ.';
        if (!$isEdit && $password === '') return 'Vui lòng nhập mật khẩu.';
        if ($password !== '' && strlen($password) < 8) return 'Mật khẩu mới phải có ít nhất 8 ký tự.';
        return '';
    }
}
