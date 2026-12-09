<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div><h1 class="page-title">Quản lý lớp học</h1><p class="page-subtitle">Danh sách lớp, chuyên ngành và số sinh viên theo học.</p></div>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?><a class="btn btn-primary" href="index.php?action=class-create">+ Thêm lớp học</a><?php endif; ?>
    </div>
    <div class="card section-card border-0"><div class="card-body">
        <div class="table-responsive"><table class="table table-hover align-middle table-mobile"><thead><tr><th>Mã lớp</th><th>Tên lớp</th><th>Chuyên ngành</th><th class="text-center">Sinh viên</th><?php if ($_SESSION['user']['role'] === 'admin'): ?><th class="text-end">Thao tác</th><?php endif; ?></tr></thead>
        <tbody>
        <?php if (!$classes): ?><tr><td colspan="5" class="text-muted text-center py-4">Chưa có lớp học nào.</td></tr><?php endif; ?>
        <?php foreach ($classes as $class): ?><tr>
            <td><strong><?= e($class['class_code']) ?></strong></td><td><?= e($class['class_name']) ?></td><td><?= e($class['major_name']) ?></td>
            <td class="text-center"><a href="index.php?action=students&class_code=<?= rawurlencode($class['class_code']) ?>" class="badge text-bg-info text-decoration-none"><?= (int)$class['student_count'] ?> sinh viên</a></td>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?><td><div class="action-buttons">
                <a class="btn btn-outline-primary btn-sm" href="index.php?action=class-edit&id=<?= rawurlencode($class['class_code']) ?>">Sửa</a>
                <form method="post" action="index.php?action=class-delete&id=<?= rawurlencode($class['class_code']) ?>" onsubmit="return confirm('Xóa lớp học này?')">
                    <?= csrf_field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Xóa</button>
                </form>
            </div></td><?php endif; ?>
        </tr><?php endforeach; ?>
        </tbody></table></div>
    </div></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
