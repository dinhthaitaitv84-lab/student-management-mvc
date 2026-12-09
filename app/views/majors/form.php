<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="col-lg-8 mx-auto">
    <div class="card section-card border-0"><div class="card-body">
        <h1 class="page-title mb-4"><?= $isEdit ? 'Cập nhật chuyên ngành' : 'Thêm chuyên ngành' ?></h1>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="index.php?action=<?= $isEdit ? 'major-edit&id=' . rawurlencode($major['major_code']) : 'major-create' ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="major_code">Mã ngành</label><input id="major_code" class="form-control" name="major_code" maxlength="5" value="<?= e($major['major_code']) ?>" <?= $isEdit ? 'readonly' : 'required' ?>><div class="form-text">Tối đa 5 ký tự. Ví dụ: CNTT, QTKD.</div></div>
            <div class="mb-4"><label class="form-label" for="major_name">Tên chuyên ngành</label><input id="major_name" class="form-control" name="major_name" maxlength="100" value="<?= e($major['major_name']) ?>" required></div>
            <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Thêm ngành' ?></button> <a class="btn btn-outline-secondary" href="index.php?action=majors">Hủy</a>
        </form>
    </div></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
