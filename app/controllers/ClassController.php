<?php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';
class ClassController {
    private $model;
    private $majorModel;
    public function __construct() {
        if (!isset($_SESSION['user'])) redirect_to('login');
        $db = new DataBase();
        $this->model = new ClassModel($db);
        $this->majorModel = new MajorModel($db);
    }
    public function index(): void {
        $classes = $this->model->all();
        require __DIR__ . '/../views/classes/index.php';
    }
    public function create(): void {
        require_admin();
        $class = ['class_code'=>'', 'class_name'=>'', 'major_code'=>''];
        $error = '';
        $isEdit = false;
        $majors = $this->majorModel->all();
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            verify_csrf();
            $class = [
                'class_code' => strtoupper(trim((string)($_POST['class_code'] ?? ''))),
                'class_name' => trim((string)($_POST['class_name'] ?? '')),
                'major_code' => trim((string)($_POST['major_code'] ?? '')),
            ];
            $error = $this->validate($class);
            if (!$error && $this->model->findById($class['class_code'])) $error = 'Mã lớp đã tồn tại.';
            if (!$error) {
                $this->model->save($class['class_code'], $class['class_name'], $class['major_code']);
                flash('success', 'Đã thêm lớp học.');
                redirect_to('classes');
            }
        }
        require __DIR__ . '/../views/classes/form.php';
    }
    public function edit($id = null): void {
        require_admin();
        $class = $this->model->findById((string)$id);
        if (!$class) { http_response_code(404); exit('Không tìm thấy lớp.'); }
        $error = '';
        $isEdit = true;
        $majors = $this->majorModel->all();
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            verify_csrf();
            $class['class_name'] = trim((string)($_POST['class_name'] ?? ''));
            $class['major_code'] = trim((string)($_POST['major_code'] ?? ''));
            $error = $this->validate($class);
            if (!$error) {
                $this->model->save($class['class_code'], $class['class_name'], $class['major_code'], true);
                flash('success', 'Đã cập nhật lớp học.');
                redirect_to('classes');
            }
        }
        require __DIR__ . '/../views/classes/form.php';
    }
    public function delete($id = null): void {
        require_admin(); require_post(); verify_csrf();
        $code = (string)$id;
        if (!$this->model->findById($code)) {
            flash('danger', 'Không tìm thấy lớp học.');
        } elseif ($this->model->countStudents($code) > 0) {
            flash('danger', 'Không thể xóa: lớp đang có sinh viên. Hãy chuyển sinh viên sang lớp khác trước.');
        } else {
            $this->model->delete($code);
            flash('success', 'Đã xóa lớp học.');
        }
        redirect_to('classes');
    }
    private function validate(array $class): string {
        if (!preg_match('/^[A-Za-z0-9_-]{1,15}$/', $class['class_code'])) return 'Mã lớp chỉ gồm 1–15 chữ cái, chữ số, dấu gạch dưới hoặc gạch ngang.';
        if ($class['class_name'] === '' || text_length($class['class_name']) > 100) return 'Tên lớp phải có từ 1 đến 100 ký tự.';
        if (!$this->majorModel->findById($class['major_code'])) return 'Vui lòng chọn ngành học hợp lệ.';
        return '';
    }
}
