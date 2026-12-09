<!DOCTYPE html>
<html lang="vi">
<<<<<<< HEAD
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Đăng nhập · Quản lý sinh viên</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="css/style.css" rel="stylesheet"></head>
<body class="d-flex align-items-center justify-content-center min-vh-100 px-3">
<main class="card section-card border-0 p-3 p-md-4 w-100" style="max-width:420px">
    <div class="card-body">
        <div class="text-center fs-1">🎓</div>
        <h1 class="h3 fw-bold text-center mt-2">Đăng nhập hệ thống</h1>
        <p class="text-muted text-center mb-4">Quản lý sinh viên theo mô hình MVC thuần</p>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="index.php?action=login">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="username">Tên đăng nhập</label><input id="username" class="form-control" type="text" name="username" maxlength="50" value="<?= e($_POST['username'] ?? '') ?>" required autofocus></div>
            <div class="mb-4"><label class="form-label" for="password">Mật khẩu</label><input id="password" class="form-control" type="password" name="password" required></div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Đăng nhập</button>
        </form>
    </div>
</main>
</body></html>
=======
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập hệ thống</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center py-4" style="height: 100vh;">
<main class="form-signin w-100 m-auto" style="max-width: 400px;">
    <div class="card shadow">
        <div class="card-body p-4">
            <h3 class="text-center mb-3">ĐĂNG NHẬP</h3>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST"action="index.php?action=login">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Đăng nhập</button>
            </form>
        </div>
    </div>
</main>
</body>
</html>
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
