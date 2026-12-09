<<<<<<< HEAD
<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="col-lg-8 mx-auto"><div class="card section-card border-0"><div class="card-body">
    <h1 class="page-title mb-4">Thêm sinh viên mới</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="index.php?action=student-create">
        <?= csrf_field() ?>
        <div class="mb-3"><label for="student_id" class="form-label">Mã số sinh viên</label><input id="student_id" name="student_id" class="form-control" maxlength="9" value="<?= e($student->student_id) ?>" placeholder="Ví dụ: 110123004" required></div>
        <div class="mb-3"><label for="fullname" class="form-label">Họ và tên</label><input id="fullname" name="fullname" class="form-control" maxlength="100" value="<?= e($student->fullname) ?>" required></div>
        <div class="row"><div class="col-md-6 mb-3"><label for="email" class="form-label">Email</label><input id="email" type="email" name="email" class="form-control" maxlength="100" value="<?= e($student->email) ?>" required></div>
        <div class="col-md-6 mb-3"><label for="phone" class="form-label">Số điện thoại</label><input id="phone" name="phone" class="form-control" maxlength="15" value="<?= e($student->phone) ?>" required></div></div>
        <div class="mb-4"><label for="class_code" class="form-label">Lớp học</label><select id="class_code" name="class_code" class="form-select" required><option value="">-- Chọn lớp học --</option>
            <?php foreach ($classes as $class): ?><option value="<?= e($class['class_code']) ?>" <?= $student->class_code === $class['class_code'] ? 'selected' : '' ?>><?= e($class['class_name']) ?> · <?= e($class['major_name']) ?></option><?php endforeach; ?>
        </select></div>
        <button type="submit" class="btn btn-primary">Lưu sinh viên</button> <a class="btn btn-outline-secondary" href="index.php?action=students">Hủy</a>
    </form>
</div></div></div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
=======
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">THÊM MỚI SINH VIÊN HỌC THEO LỚP</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=student-create">
                <div class="mb-3">
                    <label class="form-label">Mã số sinh viên (MSSV)</label>
                    <input type="text" name="student_id" class="form-control" placeholder="Ví dụ: 210000004" maxlength="9" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Họ và Tên</label>
                    <input type="text" name="fullname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Chọn Lớp học</label>
                    <select name="class_code" class="form-select" required>
                        <option value="">-- Chọn Lớp --</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['class_code'] ?>">
                                <?= htmlspecialchars($c['class_name']) ?> (<?= htmlspecialchars($c['major_name']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Lưu sinh viên</button>
                <a href="index.php?action=students" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
