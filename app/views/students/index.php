<<<<<<< HEAD
<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-lg-9">
    <div class="d-flex justify-content-between flex-wrap gap-3 align-items-center mb-3">
        <div><h1 class="page-title">Danh sách sinh viên<?= $selected_class ? ' • ' . e($selected_class) : '' ?></h1>
            <p class="page-subtitle">Tra cứu thông tin, xem chi tiết và quản lý sinh viên theo lớp.</p>
        </div>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?><a href="index.php?action=student-create" class="btn btn-primary">+ Thêm sinh viên</a><?php endif; ?>
    </div>
    <div class="card section-card border-0"><div class="card-body"><div class="table-responsive">
        <table class="table table-hover align-middle table-mobile"><thead><tr><th>MSSV</th><th>Họ tên</th><th>Email</th><th>Lớp</th><th>Chuyên ngành</th><th class="text-end">Thao tác</th></tr></thead><tbody>
            <?php if (!$students): ?><tr><td colspan="6" class="text-center text-muted py-4">Không tìm thấy sinh viên trong danh sách.</td></tr><?php endif; ?>
            <?php foreach ($students as $st): ?><tr>
                <td><strong><?= e($st->student_id) ?></strong></td><td><?= e($st->fullname) ?></td><td><?= e($st->email) ?></td>
                <td><span class="badge text-bg-info"><?= e($st->class_code) ?></span></td><td><?= e($st->major_name) ?></td>
                <td><div class="action-buttons">
                    <a href="index.php?action=student-detail&id=<?= rawurlencode($st->student_id) ?>" class="btn btn-outline-secondary btn-sm">Xem</a>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a href="index.php?action=student-edit&id=<?= rawurlencode($st->student_id) ?>" class="btn btn-outline-primary btn-sm">Sửa</a>
                    <form method="post" action="index.php?action=student-delete&id=<?= rawurlencode($st->student_id) ?>" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?')">
                        <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                    </form>
                    <?php endif; ?>
                </div></td>
            </tr><?php endforeach; ?>
        </tbody></table>
    </div></div></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
=======
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>
            DANH SÁCH SINH VIÊN 
            <?php 
                if (isset($_GET['class_code'])) {
                    echo "- LỚP " . htmlspecialchars($_GET['class_code']);
                }
            ?>
        </h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=student-create" class="btn btn-success">+ Thêm sinh viên</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>MSSV</th>
                    <th>Họ và Tên</th>
                    <th>Email</th>
                    <th>Lớp</th>
                    <th>Ngành</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Không có sinh viên nào trong danh sách.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $st): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($st->student_id) ?></strong></td>
                            <td><?= htmlspecialchars($st->fullname) ?></td>
                            <td><?= htmlspecialchars($st->email) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($st->class_name) ?></span></td>
                            <td><?= htmlspecialchars($st->major_name) ?></td>
                            <td class="text-center">
                                <a href="index.php?action=student-detail&id=<?= $st->student_id ?>" class="btn btn-info btn-sm">Xem</a>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="index.php?action=student-edit&id=<?= $st->student_id ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <a href="index.php?action=student-delete&id=<?= $st->student_id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa sinh viên này?')">Xóa</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
