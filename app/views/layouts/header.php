<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
<<<<<<< HEAD
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sinh viên • PHP MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary top-nav mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?action=students">🎓 Student MVC</a>
        <?php if (isset($_SESSION['user'])): ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Mở menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item"><a class="nav-link <?= str_starts_with((string)($_GET['action'] ?? 'students'), 'student') ? 'active' : '' ?>" href="index.php?action=students">Sinh viên</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with((string)($_GET['action'] ?? ''), 'class') ? 'active' : '' ?>" href="index.php?action=classes">Lớp học</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with((string)($_GET['action'] ?? ''), 'major') ? 'active' : '' ?>" href="index.php?action=majors">Chuyên ngành</a></li>
                <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                <li class="nav-item"><a class="nav-link <?= str_starts_with((string)($_GET['action'] ?? ''), 'user') ? 'active' : '' ?>" href="index.php?action=users">Tài khoản</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex gap-3 align-items-center text-white small">
                <span><?= e($_SESSION['user']['username']) ?> <span class="role-pill"><?= e($_SESSION['user']['role']) ?></span></span>
                <form method="post" action="index.php?action=logout" class="m-0">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-light" type="submit">Đăng xuất</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</nav>
<div class="container page-container mb-5">
    <?php if ($notice = take_flash()): ?>
    <div class="alert alert-<?= e($notice['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($notice['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
    <?php endif; ?>
    <div class="row g-4">
=======
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?action=students">QLSV MVC</a>
        <div class="d-flex align-items-center text-white">
            <?php if (isset($_SESSION['user'])): ?>
                <span class="me-3">Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong> (<?= htmlspecialchars($_SESSION['user']['role']) ?>)</span>
                <a href="index.php?action=logout" class="btn btn-danger btn-sm">Đăng xuất</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container mb-5">
    <div class="row">
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
