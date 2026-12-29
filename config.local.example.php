<?php
// Chép file này thành config.local.php rồi điền thông tin thật. KHÔNG đưa config.local.php lên Git.
return [
    'debug'            => false,  // chỉ đặt true trên máy cá nhân khi cần xem lỗi
    'vnpay_tmnCode'    => '',     // lấy tại https://sandbox.vnpayment.vn/devreg/
    'vnpay_hashSecret' => '',
    // Để trống thì admin.php bị tắt. Tạo hash: php -r "echo password_hash('mat-khau-cua-ban', PASSWORD_DEFAULT);"
    'admin_password_hash' => '',
];
