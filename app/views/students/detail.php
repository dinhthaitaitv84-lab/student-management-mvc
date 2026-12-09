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
