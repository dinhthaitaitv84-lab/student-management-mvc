# Tạo các thư mục con
$folders = @(
    "config",
    "routes",
    "app/models",
    "app/controllers",
    "app/views/layouts",
    "app/views/auth",
    "app/views/students",
<<<<<<< HEAD
    "app/views/classes",
    "app/views/majors",
    "app/views/users",
    "tests",
=======
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
    "public/css",
    "public/js"
)

<<<<<<< HEAD

# Xác định thư mục chứa script thay vì phụ thuộc nơi mở Terminal.
Set-Location -LiteralPath $PSScriptRoot

=======
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
foreach ($folder in $folders) {
    New-Item -ItemType Directory -Path $folder -Force | Out-Null
}

# Tạo các file
$files = @(
    "config/DataBase.php",
<<<<<<< HEAD
    "config/helpers.php",
    "config/database.example.php",
=======
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
    "routes/Router.php",
    "app/models/UserModel.php",
    "app/models/MajorModel.php",
    "app/models/ClassModel.php",
    "app/models/StudentModel.php",
    "app/controllers/AuthController.php",
    "app/controllers/StudentController.php",
<<<<<<< HEAD
    "app/controllers/ClassController.php",
    "app/controllers/MajorController.php",
    "app/controllers/UserController.php",
=======
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
    "app/views/layouts/header.php",
    "app/views/layouts/footer.php",
    "app/views/layouts/sidebar.php",
    "app/views/auth/login.php",
    "app/views/students/index.php",
    "app/views/students/detail.php",
    "app/views/students/create.php",
    "app/views/students/edit.php",
<<<<<<< HEAD
    "app/views/classes/index.php",
    "app/views/classes/form.php",
    "app/views/majors/index.php",
    "app/views/majors/form.php",
    "app/views/users/index.php",
    "app/views/users/form.php",
    "public/css/style.css",
    "public/index.php",
    "README.md",
    "HUONG_DAN_THUC_HANH.md",
    "tests/smoke.php"
=======
    "public/css/style.css",
    "public/index.php",
    "README.md"
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
)

foreach ($file in $files) {
    if (-not (Test-Path $file)) {
        New-Item -ItemType File -Path $file | Out-Null
    }
}

Write-Host "Da tao xong cau truc MVC!"