<?php
// Khóa VNPay nằm trong config.local.php (không đưa lên Git), xem mẫu ở config.local.example.php.
function vnpay_config(): array {
    $local = local_config();
    $tmnCode = (string)($local['vnpay_tmnCode'] ?? '');
    $hashSecret = (string)($local['vnpay_hashSecret'] ?? '');
    if ($tmnCode === '' || $hashSecret === '') {   // khóa rỗng thì ai cũng ký giả được, nên phải dừng
        throw new RuntimeException('Chưa cấu hình khóa VNPay trong config.local.php.');
    }
    return [
        'url'        => 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html',
        'tmnCode'    => $tmnCode,
        'hashSecret' => $hashSecret,
    ];
}
