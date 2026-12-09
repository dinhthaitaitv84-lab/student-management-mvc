<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="col-lg-8 mx-auto">
    <div class="card section-card border-0"><div class="card-body">
        <h1 class="page-title mb-4"><?= $isEdit ? 'Chỉnh sửa tài khoản' : 'Thêm tài khoản mới' ?></h1>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="index.php?action=<?= $isEdit ? 'user-edit&id=' . rawurlencode($user['username']) : 'user-create' ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="username">Tên đăng nhập</label><input id="username" class="form-control" name="username" maxlength="50" value="<?= e($user['username']) ?>" <?= $isEdit ? 'readonly' : 'required' ?>></div>
            <div class="mb-3"><label class="form-label" for="role">Quyền truy cập</label><select class="form-select" id="role" name="role" required>
                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>user — Chỉ xem</option>
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>admin — Quản trị</option>
            </select></div>
            <div class="mb-4"><label class="form-label" for="password"><?= $isEdit ? 'Mật khẩu mới (không bắt buộc)' : 'Mật khẩu' ?></label>
                <input id="password" type="password" class="form-control" name="password" minlength="8" <?= $isEdit ? '' : 'required' ?> autocomplete="new-password">
                <div class="form-text"><?= $isEdit ? 'Để trống nếu muốn giữ nguyên mật khẩu.' : 'Tối thiểu 8 ký tự.' ?></div>
            </div>
            <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Tạo tài khoản' ?></button> <a href="index.php?action=users" class="btn btn-outline-secondary">Hủy</a>
        </form>
    </div></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
