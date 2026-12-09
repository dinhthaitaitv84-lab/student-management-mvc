<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="col-lg-8 mx-auto">
    <div class="card section-card border-0"><div class="card-body">
        <h1 class="page-title mb-4"><?= $isEdit ? 'Cập nhật lớp học' : 'Thêm lớp học mới' ?></h1>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="index.php?action=<?= $isEdit ? 'class-edit&id=' . rawurlencode($class['class_code']) : 'class-create' ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="code">Mã lớp</label><input id="code" type="text" name="class_code" class="form-control" maxlength="15" value="<?= e($class['class_code']) ?>" <?= $isEdit ? 'readonly' : 'required' ?>><div class="form-text">Ví dụ: DA24TTA. Mã lớp không thay đổi sau khi tạo.</div></div>
            <div class="mb-3"><label class="form-label" for="name">Tên lớp</label><input id="name" type="text" name="class_name" class="form-control" maxlength="100" value="<?= e($class['class_name']) ?>" required></div>
            <div class="mb-4"><label class="form-label" for="major">Chuyên ngành</label><select id="major" class="form-select" name="major_code" required>
                <option value="">-- Chọn chuyên ngành --</option>
                <?php foreach ($majors as $major): ?><option value="<?= e($major['major_code']) ?>" <?= $class['major_code'] === $major['major_code'] ? 'selected' : '' ?>><?= e($major['major_name']) ?> (<?= e($major['major_code']) ?>)</option><?php endforeach; ?>
            </select></div>
            <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Thêm lớp' ?></button> <a class="btn btn-outline-secondary" href="index.php?action=classes">Hủy</a>
        </form>
    </div></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
