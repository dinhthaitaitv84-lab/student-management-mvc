<<<<<<< HEAD
<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="col-lg-8 mx-auto"><div class="card section-card border-0"><div class="card-body">
    <h1 class="page-title mb-4">Cập nhật sinh viên</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="index.php?action=student-edit&id=<?= rawurlencode($student->student_id) ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Mã số sinh viên (không chỉnh sửa)</label><input class="form-control" value="<?= e($student->student_id) ?>" readonly></div>
        <div class="mb-3"><label for="fullname" class="form-label">Họ và tên</label><input id="fullname" name="fullname" class="form-control" maxlength="100" value="<?= e($student->fullname) ?>" required></div>
        <div class="row"><div class="col-md-6 mb-3"><label for="email" class="form-label">Email</label><input id="email" type="email" name="email" class="form-control" maxlength="100" value="<?= e($student->email) ?>" required></div>
        <div class="col-md-6 mb-3"><label for="phone" class="form-label">Số điện thoại</label><input id="phone" name="phone" class="form-control" maxlength="15" value="<?= e($student->phone) ?>" required></div></div>
        <div class="mb-4"><label for="class_code" class="form-label">Lớp học</label><select id="class_code" name="class_code" class="form-select" required>
            <?php foreach ($classes as $class): ?><option value="<?= e($class['class_code']) ?>" <?= $student->class_code === $class['class_code'] ? 'selected' : '' ?>><?= e($class['class_name']) ?> · <?= e($class['major_name']) ?></option><?php endforeach; ?>
        </select></div>
        <button type="submit" class="btn btn-primary">Lưu thay đổi</button> <a class="btn btn-outline-secondary" href="index.php?action=students&class_code=<?= rawurlencode($student->class_code) ?>">Hủy</a>
    </form>
</div></div></div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
=======
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">CẬP NHẬT THÔNG TIN SINH VIÊN</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=student-edit&id=<?= $student->student_id ?>">
                <div class="mb-3">
                    <label class="form-label">Mã số sinh viên (Chỉ xem)</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($student->student_id) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Họ và Tên</label>
                    <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($student->fullname) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($student->email) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($student->phone) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Chuyển sang Lớp học</label>
                    <select name="class_code" class="form-select" required>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['class_code'] ?>" <?= ($student->class_code == $c['class_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['class_name']) ?> (<?= htmlspecialchars($c['major_name']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
                <a href="index.php?action=students&class_code=<?= $student->class_code ?>" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
