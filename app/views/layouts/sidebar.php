<<<<<<< HEAD
<div class="col-lg-3">
    <div class="card section-card border-0">
        <div class="card-header bg-transparent border-0 fw-semibold pt-3 px-3">Lọc theo lớp học</div>
        <div class="list-group list-group-flush pb-2">
            <a href="index.php?action=students" class="list-group-item list-group-item-action <?= empty($_GET['class_code']) ? 'active' : '' ?>">Tất cả sinh viên</a>
            <?php foreach ($classes as $c): ?>
            <a href="index.php?action=students&class_code=<?= rawurlencode($c['class_code']) ?>" class="list-group-item list-group-item-action <?= (($_GET['class_code'] ?? '') === $c['class_code']) ? 'active' : '' ?>">
                <span class="d-block fw-semibold"><?= e($c['class_code']) ?></span><span class="small opacity-75"><?= e($c['class_name']) ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
=======
<div class="col-md-3">
    <div class="list-group mb-4">
        <a href="index.php?action=students" class="list-group-item list-group-item-action fw-bold active">
            Tất cả Sinh viên
        </a>
    </div>
    <div class="card">
        <div class="card-header bg-secondary text-white fw-bold">
            Lọc theo Lớp
        </div>
        <div class="list-group list-group-flush">
            <?php foreach ($classes as $c): ?>
                <a href="index.php?action=students&class_code=<?= $c['class_code'] ?>" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= (isset($_GET['class_code']) && $_GET['class_code'] == $c['class_code']) ? 'fw-bold text-primary bg-light' : '' ?>">
                    <?= htmlspecialchars($c['class_name']) ?>
                    <span class="badge bg-secondary rounded-pill"><?= htmlspecialchars($c['class_code']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
