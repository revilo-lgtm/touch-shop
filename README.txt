CÀI ĐẶT (XAMPP)
1. Copy thư mục touch-shop vào C:\xampp\htdocs\
2. Bật Apache và MySQL trong XAMPP Control Panel.
3. Mở http://localhost/phpmyadmin -> tab Import -> chọn schema.sql -> Go.
4. Chép config.local.example.php thành config.local.php rồi điền khóa VNPay sandbox.
5. Mở http://localhost/touch-shop/ (nếu Apache dùng cổng khác, ví dụ 8080, thì thêm :8080 sau localhost)
Nếu MySQL có mật khẩu, sửa trong config.php.
Trang quản trị đơn hàng: /admin.php (đặt mật khẩu qua admin_password_hash trong config.local.php).
