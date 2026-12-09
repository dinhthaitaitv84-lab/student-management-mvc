# HƯỚNG DẪN THỰC HÀNH — STUDENT MANAGEMENT MVC

Tài liệu này dùng cho bài tập môn **Phát triển ứng dụng web với mã nguồn mở**, chạy **PHP thuần + XAMPP + MySQL/MariaDB**, giữ nguyên tên và liên kết Fork với repository gốc.

> **Nguồn gốc:** https://github.com/trucmaipham/student-management-mvc  
> **Lưu ý:** Đây là bản mã nguồn đã **chỉnh sửa từ ZIP được cung cấp**. Việc Fork, Clone, đăng nhập GitHub, Push và nộp LMS phải thực hiện trên tài khoản/máy của sinh viên.

## 1. Yêu cầu phần mềm

- Windows 10 hoặc Windows 11; XAMPP có Apache, MySQL/MariaDB, PHP **8.0 trở lên** và extension PDO MySQL.
- Git for Windows (kiểm tra `git --version`), VS Code, trình duyệt.
- GitHub cá nhân và kết nối Internet khi Fork/Clone/Push.

## 2. FORK ĐÚNG CÁCH (yêu cầu 1)

1. Đăng nhập https://github.com/.
2. Vào **repository gốc của cô**: https://github.com/trucmaipham/student-management-mvc
3. Chọn **Fork** → chọn tài khoản cá nhân tại `Owner`.
4. Giữ nguyên `Repository name`: **student-management-mvc**. Bấm **Create fork**.
5. Vào `https://github.com/TEN_GITHUB_CUA_BAN/student-management-mvc`, xác nhận có nhãn **Public** và dòng **forked from trucmaipham/student-management-mvc**.

**Không** chọn “New repository” rồi upload ZIP: cách đó không tạo mối liên kết Fork mà cô yêu cầu.

## 3. CLONE từ chính bản Fork (yêu cầu 2)

Mở PowerShell / Git Bash / Terminal của VS Code:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/TEN_GITHUB_CUA_BAN/student-management-mvc.git
cd student-management-mvc
git remote -v
```

Kết quả `origin` **phải trỏ tới tài khoản của bạn**, không phải `trucmaipham`.

**Đưa phần code đã bổ sung vào thư mục vừa clone:**

1. Giải nén `student-management-mvc-hoan-thien.zip` được cung cấp.
2. Mở thư mục **student-management-mvc** nằm bên trong ZIP đã giải nén.
3. **Sao chép toàn bộ nội dung** của thư mục đó và **dán đè** vào `C:\xampp\htdocs\student-management-mvc` (thư mục `git clone` vừa tạo).
4. **Giữ nguyên thư mục ẩn `.git`** của bản clone. Không xóa bản clone rồi tạo thư mục khác; không chạy `git init` lại.
5. Mở VS Code tại `C:\xampp\htdocs\student-management-mvc`.

> Nếu đã Clone đúng nhưng muốn làm thủ công: có thể đặt các file từ ZIP cạnh mã nguồn hiện có và ghi đè; Git sẽ tự phát hiện file mới/file được sửa, còn lịch sử và liên kết Fork được giữ nguyên.

## 4. NẠP CƠ SỞ DỮ LIỆU (yêu cầu 3)

1. Mở **XAMPP Control Panel**, nhấn **Start** cho **Apache** và **MySQL**; cả hai cần chạy (hiện màu xanh).
2. Mở http://localhost/phpmyadmin/ (nếu Apache chạy cổng 8080, sử dụng http://localhost:8080/phpmyadmin/).
3. Chọn **Import / Nhập**, tải file: `C:\xampp\htdocs\student-management-mvc\database\database.sql`.
4. Nhấn **Go / Thực hiện**. File SQL sẽ tự tạo CSDL `student_db` và bốn bảng: `users`, `majors`, `classes`, `students`, đồng thời chèn dữ liệu demo.
5. Vào `student_db` trong phpMyAdmin, xác nhận đã có 4 bảng và vài dòng dữ liệu mẫu.

**Quan trọng:** File SQL ban đầu sử dụng `INSERT` thông thường và chỉ nên import **một lần** vào cơ sở dữ liệu trống. Import lại có thể báo lỗi `Duplicate entry`. Nếu DB đã nạp sẵn thì **không import lại**. Sao lưu dữ liệu trước khi xóa hay tạo mới database.

Thiết lập kết nối mặc định trong `config/DataBase.php` là `127.0.0.1:3306`, database `student_db`, user `root`, mật khẩu rỗng (chỉ dành cho môi trường XAMPP demo). Nếu máy bạn dùng cấu hình khác:

- Copy `config/database.example.php` thành `config/database.local.php`.
- Sửa `host`, `port`, `username`, `password` cho đúng với XAMPP hiện tại.
- **KHÔNG commit file `database.local.php`** (đã có `.gitignore`).

## 5. CHẠY DEMO (yêu cầu 4)

Truy cập:

**http://localhost/student-management-mvc/public/**

hoặc truy cập `http://localhost/student-management-mvc/` để được điều hướng vào `/public/`.

**Tài khoản có sẵn trong SQL gốc:**

| Tài khoản | Mật khẩu demo | Vai trò |
|---|---|---|
| `admin` | `123456` | Toàn quyền |
| `user1` | `123456` | Chỉ xem |

Đây là các tài khoản demo được ghi trong README và SQL của cô; không dùng chung mật khẩu này cho các hệ thống thực tế. Khi đăng nhập tài khoản `admin`, nên vào **Tài khoản → Sửa → Đổi mật khẩu** để sử dụng mật khẩu riêng (ít nhất 8 ký tự).

**Lưu ý:** Giao diện dùng Bootstrap CDN nên Internet giúp trang hiển thị đúng kiểu. Mã PHP và MySQL chạy ở máy cá nhân.

## 6. CHỨC NĂNG ĐÃ PHÁT TRIỂN THEO MVC (yêu cầu 5)

| Nhóm | Model | Controller | View | URL chính |
|---|---|---|---|---|
| Sinh viên (có sẵn, được củng cố) | `StudentModel.php` | `StudentController.php` | `views/students/` | `?action=students` |
| Lớp học (bổ sung CRUD) | `ClassModel.php` | `ClassController.php` | `views/classes/` | `?action=classes` |
| Chuyên ngành (bổ sung CRUD) | `MajorModel.php` | `MajorController.php` | `views/majors/` | `?action=majors` |
| Tài khoản (bổ sung CRUD) | `UserModel.php` | `UserController.php` | `views/users/` | `?action=users` |

Luồng MVC: `public/index.php` → `routes/Router.php` → `Controller` → `Model` (SQL qua PDO) → `View` (HTML).

Các điểm bổ sung:

- Phân quyền: `admin` thêm/sửa/xóa; `user` chỉ xem sinh viên/lớp/chuyên ngành, không xem quản trị tài khoản.
- Bắt buộc **POST + CSRF token** cho các thao tác thay đổi/xóa dữ liệu. Không thể xóa bằng một liên kết GET.
- Câu lệnh SQL dùng PDO prepared statements; xuất văn bản HTML được escape bằng `htmlspecialchars`.
- Kiểm tra mã, tên, email, số điện thoại; kiểm tra dữ liệu trùng.
- Chặn xóa **lớp đang có sinh viên** hoặc **ngành đang có lớp** để tránh xóa dây chuyền dữ liệu (cơ sở dữ liệu của cô có thiết lập khóa ngoại ON DELETE CASCADE).
- Mật khẩu tài khoản mới được hash bằng `password_hash`; không lưu plaintext. Không thể xóa tài khoản đang đăng nhập hoặc xóa/hạ quyền quản trị viên cuối cùng.

## 7. KỊCH BẢN KIỂM THỬ TẠI MÁY

Đăng nhập `admin`, rồi làm lần lượt:

1. **Sinh viên:** Xem toàn bộ → lọc theo lớp → thêm một sinh viên vào lớp có sẵn → sửa email → xem chi tiết → xóa sinh viên thử nghiệm.
2. **Chuyên ngành:** Thêm ngành có mã `KTPM` tên `Kỹ thuật phần mềm`.
3. **Lớp học:** Thêm lớp `DA24KTPM1` thuộc ngành `KTPM`.
4. **Sinh viên:** Thêm một sinh viên thuộc lớp `DA24KTPM1`.
5. **Kiểm thử an toàn:** Thử xóa lớp `DA24KTPM1` đang có sinh viên → hệ thống **phải từ chối**; thử xóa ngành `KTPM` đang có lớp → **phải từ chối**.
6. **Tài khoản:** Thêm tài khoản `sinhvien_demo` với mật khẩu từ 8 ký tự, vai trò `user`.
7. Đăng xuất `admin`, đăng nhập `sinhvien_demo`, kiểm tra chỉ có quyền xem, không có nút thêm/sửa/xóa và không truy cập được `?action=users`.
8. Đăng nhập lại `admin`, kiểm tra sửa/xóa tài khoản, lớp và ngành sau khi dọn sạch dữ liệu thử nghiệm.

**Ảnh chụp nên lưu để nộp/giải trình:** trang Fork có dòng `forked from`, `git remote -v`, 4 bảng phpMyAdmin, trang login, danh sách sinh viên, quản lý lớp, chuyên ngành, quản lý tài khoản, lịch sử commit GitHub.

## 8. COMMIT VÀ PUSH CHỈ LÊN FORK CỦA BẠN (yêu cầu 6)

Mở Terminal tại thư mục vừa clone:

```powershell
cd C:\xampp\htdocs\student-management-mvc
git status
git remote -v
git add .
git commit -m "Bo sung quan ly lop hoc, chuyen nganh va tai khoan theo MVC"
git push -u origin HEAD
```

- Nếu Git báo chưa cấu hình tên/email, dùng `git config --global user.name "TEN_CUA_BAN"` và `git config --global user.email "EMAIL_GITHUB_CUA_BAN"` rồi commit lại.
- Nếu GitHub yêu cầu xác thực, đăng nhập theo hướng dẫn Git Credential Manager/GitHub Desktop; không nhập mật khẩu GitHub tài khoản vào mã nguồn.
- Sau khi push, tải lại fork tại `https://github.com/TEN_GITHUB_CUA_BAN/student-management-mvc` và xác nhận hiển thị commit mới, các file `ClassController.php`, `MajorController.php`, `UserController.php`.
- Dùng `git remote -v` để chắc chắn **origin không trỏ về repository của cô**.

## 9. NỘP LMS (yêu cầu 7)

Trên LMS, dán **URL fork public** của chính bạn:

```text
https://github.com/TEN_GITHUB_CUA_BAN/student-management-mvc
```

Không nộp link `trucmaipham/student-management-mvc` hoặc link tải ZIP. Kiểm tra URL bằng chế độ ẩn danh của trình duyệt để chắc chắn người chấm có thể truy cập khi chưa đăng nhập.

## 10. LỖI THƯỜNG GẶP

| Lỗi | Cách xử lý |
|---|---|
| `404 Not Found` | Đảm bảo thư mục ở `C:\xampp\htdocs\student-management-mvc` và URL có `/public/`; kiểm tra đúng cổng Apache. |
| `could not find driver` | Kiểm tra extension `pdo_mysql` được kích hoạt trong PHP của XAMPP, khởi động lại Apache. |
| `Access denied for user 'root'` | Kiểm tra mật khẩu MySQL thực tế, chỉnh `config/database.local.php`. |
| `Unknown database 'student_db'` | Import `database/database.sql` đúng instance MySQL đang chạy. |
| `Duplicate entry` khi import | Dữ liệu mẫu đã được import trước đó; tránh nhập lại trên DB đã có dữ liệu. |
| Đăng nhập không được | Kiểm tra bảng `users`, tài khoản mẫu, cookie/session, thử nhập đúng `123456` khi chưa đổi mật khẩu. |
| Nút thêm/sửa/xóa không hiện | Kiểm tra bạn có đăng nhập bằng tài khoản `admin` không. |
| CSS chưa hiển thị | Kiểm tra Internet cho Bootstrap CDN và thư mục `/public/css/style.css`. |
| `git push` bị từ chối | Kiểm tra `git remote -v`, quyền truy cập fork và trạng thái branch; không push lên `trucmaipham`. |

## 11. NHỮNG ĐIỀU CHƯA THỂ XÁC NHẬN TỪ MÔI TRƯỜNG NÀY

- Đã kiểm tra cú pháp các file PHP và cấu trúc MVC.
- **Chưa kiểm thử end-to-end bằng XAMPP / MySQL trên máy cá nhân của bạn**, vì môi trường tạo bản mã nguồn không có kết nối MySQL của XAMPP trên máy bạn.
- **Chưa thực hiện Fork, Clone, Commit, Push, nộp LMS** thay bạn. Các thao tác này cần tài khoản GitHub và môi trường máy cá nhân của bạn.

## 12. KIỂM TRA CÚ PHÁP KHÔNG CẦN DATABASE (TÙY CHỌN)

Nếu đã cài PHP CLI (có thể dùng `C:\xampp\php\php.exe`) thì chạy:

```powershell
C:\xampp\php\php.exe tests\smoke.php
```

Đây chỉ là kiểm tra phần cấu trúc, hash mẫu, CSRF và escape HTML. Để chứng minh CRUD chạy thật, vẫn phải thao tác trực tiếp trên giao diện XAMPP sau khi import cơ sở dữ liệu.
