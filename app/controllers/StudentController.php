<?php
<<<<<<< HEAD
=======
// app/controllers/StudentController.php
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../models/ClassModel.php';
class StudentController {
    private $db;
    private $studentModel;
    private $classModel;
    public function __construct() {
<<<<<<< HEAD
        if (!isset($_SESSION['user'])) redirect_to('login');
=======
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
        $this->db = new DataBase();
        $this->studentModel = new StudentModel($this->db);
        $this->classModel = new ClassModel($this->db);
    }
<<<<<<< HEAD
    public function index(): void {
        $selected_class = trim((string)($_GET['class_code'] ?? ''));
        $students = $this->studentModel->all($selected_class ?: null);
        $classes = $this->classModel->all();
        require __DIR__ . '/../views/students/index.php';
    }
    public function detail($id = null): void {
        $student = $this->studentModel->findById((string)$id);
        if (!$student) { http_response_code(404); exit('Không tìm thấy sinh viên.'); }
        require __DIR__ . '/../views/students/detail.php';
    }
    public function create(): void {
        require_admin();
        $error = '';
        $student = new StudentModel($this->db);
        $classes = $this->classModel->all();
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            verify_csrf();
            $student->student_id = trim((string)($_POST['student_id'] ?? ''));
            $student->fullname = trim((string)($_POST['fullname'] ?? ''));
            $student->email = trim((string)($_POST['email'] ?? ''));
            $student->phone = trim((string)($_POST['phone'] ?? ''));
            $student->class_code = trim((string)($_POST['class_code'] ?? ''));
            $error = $this->validate($student);
            if (!$error && $this->studentModel->findById($student->student_id)) $error = 'Mã sinh viên đã tồn tại.';
            if (!$error) {
                $student->save(false);
                flash('success', 'Đã thêm sinh viên.');
                redirect_to('students', ['class_code'=>$student->class_code]);
            }
        }
        require __DIR__ . '/../views/students/create.php';
    }
    public function edit($id = null): void {
        require_admin();
        $student = $this->studentModel->findById((string)$id);
        if (!$student) { http_response_code(404); exit('Không tìm thấy sinh viên.'); }
        $classes = $this->classModel->all();
        $error = '';
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            verify_csrf();
            $student->fullname = trim((string)($_POST['fullname'] ?? ''));
            $student->email = trim((string)($_POST['email'] ?? ''));
            $student->phone = trim((string)($_POST['phone'] ?? ''));
            $student->class_code = trim((string)($_POST['class_code'] ?? ''));
            $error = $this->validate($student);
            if (!$error) {
                $student->save(true);
                flash('success', 'Đã cập nhật sinh viên.');
                redirect_to('students', ['class_code'=>$student->class_code]);
            }
        }
        require __DIR__ . '/../views/students/edit.php';
    }
    public function delete($id = null): void {
        require_admin(); require_post(); verify_csrf();
        $student = $this->studentModel->findById((string)$id);
        if ($student) {
            $student->delete();
            flash('success', 'Đã xóa sinh viên.');
            redirect_to('students', ['class_code'=>$student->class_code]);
        }
        flash('danger', 'Không tìm thấy sinh viên.');
        redirect_to('students');
    }
    private function validate(StudentModel $student): string {
        if (!preg_match('/^[A-Za-z0-9]{1,9}$/', (string)$student->student_id)) return 'MSSV chỉ gồm 1–9 ký tự chữ và số.';
        if ($student->fullname === '' || text_length($student->fullname) > 100) return 'Họ tên phải có từ 1 đến 100 ký tự.';
        if (strlen($student->email) > 100 || !filter_var($student->email, FILTER_VALIDATE_EMAIL)) return 'Email không hợp lệ.';
        if (!preg_match('/^[0-9+(). -]{8,15}$/', $student->phone)) return 'Số điện thoại phải có 8–15 ký tự hợp lệ.';
        if (!$this->classModel->findById($student->class_code)) return 'Vui lòng chọn lớp học hợp lệ.';
        return '';
    }
}
=======
    public function index() {
        $selected_class = isset($_GET['class_code']) ? $_GET['class_code'] : null;
        $students = $this->studentModel->all($selected_class);
        $classes  = $this->classModel->all();
        require_once __DIR__ . '/../views/students/index.php';
    }
    public function detail($id) {
        $student = $this->studentModel->findById($id);
        if (!$student) {
            header("Location: index.php?action=students");
            exit();
        }
        require_once __DIR__ . '/../views/students/detail.php';
    }
    public function create() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_id = trim($_POST['student_id']);
            $fullname   = trim($_POST['fullname']);
            $email      = trim($_POST['email']);
            $phone      = trim($_POST['phone']);
            $class_code = trim($_POST['class_code']);

            $existing = $this->studentModel->findById($student_id);
            if ($existing) {
                $error = "Mã số sinh viên này đã tồn tại!";
            } else {
                $newStudent = new StudentModel($this->db, $student_id, $fullname, $email, $phone, $class_code);
                if ($newStudent->save(false)) {
                    header("Location: index.php?action=students&class_code=" . $class_code);
                    exit();
                } else {
                    $error = "Thêm mới sinh viên thất bại!";
                }
            }
        }
        $classes = $this->classModel->all();
        require_once __DIR__ . '/../views/students/create.php';
    }
    public function edit($id) {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $student = $this->studentModel->findById($id);
        if (!$student) {
            header("Location: index.php?action=students");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student->fullname   = trim($_POST['fullname']);
            $student->email      = trim($_POST['email']);
            $student->phone      = trim($_POST['phone']);
            $student->class_code = trim($_POST['class_code']);
            if ($student->save(true)) {
                header("Location: index.php?action=students&class_code=" . $student->class_code);
                exit();
            } else {
                $error = "Cập nhật sinh viên thất bại!";
            }
        }
        $classes = $this->classModel->all();
        require_once __DIR__ . '/../views/students/edit.php';
    }
    public function delete($id) {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $student = $this->studentModel->findById($id);
        if ($student) {
            $class_code = $student->class_code;
            $student->delete();
            header("Location: index.php?action=students&class_code=" . $class_code);
            exit();
        }
        header("Location: index.php?action=students");
        exit();
    }
}
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
