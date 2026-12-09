<<<<<<< HEAD
<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="col-lg-8 mx-auto"><div class="card section-card border-0"><div class="card-body">
    <h1 class="page-title mb-4">Thông tin sinh viên</h1>
    <table class="table table-bordered"><tbody>
        <tr><th style="width:34%">Mã số sinh viên</th><td><?= e($student->student_id) ?></td></tr>
        <tr><th>Họ tên</th><td><?= e($student->fullname) ?></td></tr>
        <tr><th>Email</th><td><?= e($student->email) ?></td></tr>
        <tr><th>Số điện thoại</th><td><?= e($student->phone) ?></td></tr>
        <tr><th>Lớp</th><td><?= e($student->class_name) ?> (<?= e($student->class_code) ?>)</td></tr>
        <tr><th>Chuyên ngành</th><td><?= e($student->major_name) ?></td></tr>
    </tbody></table>
    <a class="btn btn-outline-secondary" href="index.php?action=students&class_code=<?= rawurlencode($student->class_code) ?>">← Về danh sách</a>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?><a class="btn btn-primary" href="index.php?action=student-edit&id=<?= rawurlencode($student->student_id) ?>">Sửa thông tin</a><?php endif; ?>
</div></div></div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
=======
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">THÔNG TIN CHI TIẾT SINH VIÊN</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="30%">Mã số sinh viên</th>
                    <td><strong><?= htmlspecialchars($student->student_id) ?></strong></td>
                </tr>
                <tr>
                    <th>Họ và Tên</th>
                    <td><?= htmlspecialchars($student->fullname) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($student->email) ?></td>
                </tr>
                <tr>
                    <th>Số điện thoại</th>
                    <td><?= htmlspecialchars($student->phone) ?></td>
                </tr>
                <tr>
                    <th>Lớp học</th>
                    <td><?= htmlspecialchars($student->class_name) ?> (Mã: <?= htmlspecialchars($student->class_code) ?>)</td>
                </tr>
                <tr>
                    <th>Ngành đào tạo</th>
                    <td><?= htmlspecialchars($student->major_name) ?></td>
                </tr>
            </table>
            <a href="index.php?action=students&class_code=<?= $student->class_code ?>" class="btn btn-secondary">Quay lại danh sách</a>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
