<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div><h1 class="page-title">Quản lý tài khoản</h1><p class="page-subtitle">Quản trị người dùng và phân quyền truy cập hệ thống.</p></div>
        <a class="btn btn-primary" href="index.php?action=user-create">+ Thêm tài khoản</a>
    </div>
    <div class="card section-card border-0"><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle table-mobile"><thead><tr><th>Tên đăng nhập</th><th>Vai trò</th><th class="text-end">Thao tác</th></tr></thead><tbody>
        <?php foreach ($users as $user): ?><tr><td><strong><?= e($user['username']) ?></strong><?= $user['username'] === $_SESSION['user']['username'] ? ' <span class="small text-muted">(bạn)</span>' : '' ?></td>
        <td><span class="badge <?= $user['role'] === 'admin' ? 'text-bg-primary' : 'text-bg-secondary' ?>"><?= e($user['role']) ?></span></td>
        <td><div class="action-buttons"><a class="btn btn-outline-primary btn-sm" href="index.php?action=user-edit&id=<?= rawurlencode($user['username']) ?>">Sửa / Đổi mật khẩu</a>
            <?php if ($user['username'] !== $_SESSION['user']['username']): ?><form method="post" action="index.php?action=user-delete&id=<?= rawurlencode($user['username']) ?>" onsubmit="return confirm('Xóa tài khoản này?')">
                <?= csrf_field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Xóa</button>
            </form><?php endif; ?>
        </div></td></tr><?php endforeach; ?>
    </tbody></table></div></div></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
