<?php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';
class MajorController {
    private $model;
    public function __construct() {
        if (!isset($_SESSION['user'])) redirect_to('login');
        $this->model = new MajorModel(new DataBase());
    }
    public function index(): void {
        $majors = $this->model->all();
        require __DIR__ . '/../views/majors/index.php';
    }
    public function create(): void {
        require_admin();
        $major = ['major_code'=>'', 'major_name'=>''];
        $error = ''; $isEdit = false;
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            verify_csrf();
            $major = [
                'major_code' => strtoupper(trim((string)($_POST['major_code'] ?? ''))),
                'major_name' => trim((string)($_POST['major_name'] ?? '')),
            ];
            $error = $this->validate($major);
            if (!$error && $this->model->findById($major['major_code'])) $error = 'Mã ngành đã tồn tại.';
            if (!$error) {
                $this->model->save($major['major_code'], $major['major_name']);
                flash('success', 'Đã thêm ngành học.'); redirect_to('majors');
            }
        }
        require __DIR__ . '/../views/majors/form.php';
    }
    public function edit($id = null): void {
        require_admin();
        $major = $this->model->findById((string)$id);
        if (!$major) { http_response_code(404); exit('Không tìm thấy ngành.'); }
        $error = ''; $isEdit = true;
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            verify_csrf();
            $major['major_name'] = trim((string)($_POST['major_name'] ?? ''));
            $error = $this->validate($major);
            if (!$error) {
                $this->model->save($major['major_code'], $major['major_name'], true);
                flash('success', 'Đã cập nhật ngành học.'); redirect_to('majors');
            }
        }
        require __DIR__ . '/../views/majors/form.php';
    }
    public function delete($id = null): void {
        require_admin(); require_post(); verify_csrf();
        $code = (string)$id;
        if (!$this->model->findById($code)) flash('danger', 'Không tìm thấy ngành học.');
        elseif ($this->model->countClasses($code) > 0) flash('danger', 'Không thể xóa: ngành đang có lớp. Hãy xử lý các lớp trước.');
        else { $this->model->delete($code); flash('success', 'Đã xóa ngành học.'); }
        redirect_to('majors');
    }
    private function validate(array $major): string {
        if (!preg_match('/^[A-Za-z0-9_-]{1,5}$/', $major['major_code'])) return 'Mã ngành chỉ gồm 1–5 chữ cái, chữ số, dấu gạch dưới hoặc gạch ngang.';
        if ($major['major_name'] === '' || text_length($major['major_name']) > 100) return 'Tên ngành phải có từ 1 đến 100 ký tự.';
        return '';
    }
}
