<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div><h1 class="page-title">Quản lý chuyên ngành</h1><p class="page-subtitle">Theo dõi danh sách ngành đào tạo và các lớp thuộc ngành.</p></div>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?><a class="btn btn-primary" href="index.php?action=major-create">+ Thêm chuyên ngành</a><?php endif; ?>
    </div>
    <div class="card section-card border-0"><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle table-mobile"><thead><tr><th>Mã ngành</th><th>Tên chuyên ngành</th><th class="text-center">Số lớp</th><?php if ($_SESSION['user']['role'] === 'admin'): ?><th class="text-end">Thao tác</th><?php endif; ?></tr></thead>
    <tbody>
    <?php if (!$majors): ?><tr><td colspan="4" class="text-center text-muted py-4">Chưa có chuyên ngành.</td></tr><?php endif; ?>
    <?php foreach ($majors as $major): ?><tr>
        <td><strong><?= e($major['major_code']) ?></strong></td><td><?= e($major['major_name']) ?></td><td class="text-center"><span class="badge text-bg-light"><?= (int)$major['class_count'] ?> lớp</span></td>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?><td><div class="action-buttons">
            <a class="btn btn-outline-primary btn-sm" href="index.php?action=major-edit&id=<?= rawurlencode($major['major_code']) ?>">Sửa</a>
            <form method="post" action="index.php?action=major-delete&id=<?= rawurlencode($major['major_code']) ?>" onsubmit="return confirm('Xóa chuyên ngành này?')">
                <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
            </form>
        </div></td><?php endif; ?>
    </tr><?php endforeach; ?>
    </tbody></table></div></div></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
