<?php
// MODULE THANH TOÁN: VNPay sandbox.
require_once __DIR__ . '/payment_config.php';

function base_url(): string {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $dir;
}

function client_ip(): string {
    foreach (['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $k) {
        if (empty($_SERVER[$k])) continue;
        $ip = trim(explode(',', (string)$_SERVER[$k])[0]);
        if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
    }
    return '127.0.0.1';
}

// ===== VNPay: hash data (ksort + urlencode) theo tài liệu v2.1.0 =====
function vnpay_hash_data(array $data): string {
    ksort($data);
    $parts = [];
    foreach ($data as $k => $v) {
        if ($v === '' || $v === null) continue;
        $parts[] = urlencode((string)$k) . '=' . urlencode((string)$v);
    }
    return implode('&', $parts);
}

function vnpay_sign(array $data): string {
    $cfg = vnpay_config();
    return hash_hmac('sha512', vnpay_hash_data($data), $cfg['hashSecret']);
}

function vnpay_pay_url(array $order): string {
    $cfg = vnpay_config();
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $createDate = date('YmdHis');
    $expireDate = date('YmdHis', time() + 15 * 60);
    $params = [
        'vnp_Version'   => '2.1.0',
        'vnp_Command'   => 'pay',
        'vnp_TmnCode'   => $cfg['tmnCode'],
        'vnp_Amount'    => (int)$order['amount'] * 100,   // VNPay: VND x 100
        'vnp_CurrCode'  => 'VND',
        'vnp_TxnRef'    => $order['id_order'],
        'vnp_OrderInfo' => 'Thanh toan don hang ' . $order['id_order'],
        'vnp_OrderType' => 'other',
        'vnp_Locale'    => 'vn',
        'vnp_ReturnUrl' => base_url() . '/vnpay_return.php',
        'vnp_IpAddr'    => client_ip(),
        'vnp_CreateDate'=> $createDate,
        'vnp_ExpireDate'=> $expireDate,
    ];
    $params['vnp_SecureHash'] = vnpay_sign($params);
    return $cfg['url'] . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
}

// Chỉ lấy tham số vnp_* (trừ chữ ký) rồi kiểm HMAC-SHA512.
function vnpay_verify(array $input): bool {
    $secureHash = (string)($input['vnp_SecureHash'] ?? '');
    if ($secureHash === '') return false;
    $data = [];
    foreach ($input as $k => $v) {
        if (strpos((string)$k, 'vnp_') === 0 && $k !== 'vnp_SecureHash' && $k !== 'vnp_SecureHashType') {
            $data[$k] = $v;
        }
    }
    return hash_equals(vnpay_sign($data), $secureHash);
}

// Cập nhật trạng thái đơn trong database (chỉ đổi khi đang pending).
function handleCallback(PDO $pdo, string $idOrder, bool $success, string $txnId): void {
    $st = $pdo->prepare("UPDATE orders SET status=?, transaction_id=? WHERE id_order=? AND status='pending'");
    $st->execute([$success ? 'paid' : 'failed', $txnId, $idOrder]);
}
