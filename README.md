# Mini Clinic Appointment Portal - PHP Lab04

Dự án này là hệ thống đặt lịch khám bệnh trực tuyến được xây dựng bằng PHP thuần, tập trung vào việc triển khai các kỹ thuật bảo mật form, quản lý phiên làm việc (Session) và ngăn chặn Spam.

---

##  Tính năng chính & Bảo mật

Dự án triển khai đầy đủ các yêu cầu kỹ thuật của Lab04:
1.  **Secure Form:** Đọc input an toàn bằng `$_POST`, xử lý `trim()` và Escape Output chống XSS bằng hàm `h()`.
2.  **Server-side Validation:** Kiểm tra tính hợp lệ của dữ liệu (Họ tên, Email, Số điện thoại, Chuyên khoa) ngay tại Server, giữ lại dữ liệu cũ (Old input) khi có lỗi.
3.  **PRG Pattern (Post-Redirect-Get):** Sau khi lưu dữ liệu thành công, hệ thống thực hiện Redirect về trang danh sách để tránh việc gửi lại form khi người dùng nhấn Refresh (F5).
4.  **Anti-spam:** 
    *   **Honeypot:** Sử dụng trường nhập liệu ẩn để chặn Bot tự động điền form.
    *   **Rate Limit:** Giới hạn thời gian giữa 2 lần gửi form (tối thiểu 5 giây) để tránh spam từ người dùng hoặc công cụ tự động.
5.  **Session Security:** 
    *   Cấu hình Cookie an toàn (HttpOnly, SameSite=Lax).
    *   **Session Regeneration:** Đổi Session ID ngay khi đăng nhập thành công để chống tấn công Session Fixation.
    *   **Session Timeout:** Tự động đăng xuất sau 300 giây nếu người dùng không hoạt động.
    *   **Secure Logout:** Sử dụng phương thức POST để đăng xuất, hủy hoàn toàn mảng `$_SESSION` và xóa sạch Cookie phiên.
6.  **Architecture:** Sử dụng mô hình Front Controller (index.php) và bộ định tuyến Router để quản lý các Route tập trung.

---

##  Yêu cầu hệ thống
-   **PHP**: Phiên bản 8.0 trở lên.
-   **Composer**: Để quản lý Autoload PSR-4 cho các Class trong thư mục `app/`.

---

##  Hướng dẫn chạy ứng dụng

### Bước 1: Cài đặt Autoload
Mở terminal tại thư mục gốc của dự án và chạy lệnh sau:
```bash
composer dump-autoload

```
### Bước 2: Chuẩn bị dữ liệu (Storage)
- Hệ thống sử dụng file JSON để lưu trữ dữ liệu thay vì Database truyền thống.
- **Quan trọng:** Bạn hãy tạo file `storage/appointments.json` và dán nội dung sau vào (một cặp ngoặc vuông):
```json
[]

```
### Bước 3: Khởi động Server
Mở Terminal ngay tại thư mục dự án và chạy lệnh sau để bật server PHP tích hợp:
php -S localhost:8000 -t public

### Bước 4: Truy cập ứng dụng
Mở trình duyệt web và truy cập địa chỉ: http://localhost:8000

### Tài khoản demo:
Sử dụng tài khoản sau để truy cập vào Dashboard dành cho quản trị viên/bác sĩ:
Email: admin@clinic.com
Mật khẩu: 123456
