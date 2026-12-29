<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');   // mã đơn và thời gian theo giờ Việt Nam
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
// Thông tin liên hệ (minh họa cho đồ án), hiện ở trang Liên hệ, chân trang và trang chính sách.
const SHOP_EMAIL = 'hello@toouchshop.site';
const SHOP_PHONE = '(028) 1095 2468';
const SHOP_ADDRESS = '268 Nguyễn Huệ, Phường Sài Gòn, TP. Hồ Chí Minh';
// ===== THÔNG TIN DATABASE: khi đưa lên hosting, sửa 4 dòng này và tạo config.local.php =====
$DB_HOST = 'localhost';
$DB_NAME = 'touch_shop';
$DB_USER = 'root';
$DB_PASS = '';
// ===========================================================================
// Khóa bí mật và chế độ debug nằm trong config.local.php (mẫu: config.local.example.php).
function local_config(): array {
    static $c = null;
    if ($c === null) { $f = __DIR__ . '/config.local.php'; $c = is_file($f) ? (array)require $f : []; }
    return $c;
}
if (empty(local_config()['debug'])) { ini_set('display_errors', '0'); }
$pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec("SET time_zone = '+07:00'");
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n) { return number_format($n, 0, ',', '.') . 'đ'; }
// Che bớt thông tin cá nhân: 0901234567 -> 090****567 ; "12 Lê Lợi, Quận 1, TP.HCM" -> "***, Quận 1, TP.HCM"
function mask_phone($s) { $s = (string)$s; return strlen($s) < 7 ? '***' : substr($s, 0, 3) . str_repeat('*', strlen($s) - 6) . substr($s, -3); }
function mask_address($s) {
    $parts = array_map('trim', explode(',', (string)$s));
    if (count($parts) > 1) { return '***, ' . implode(', ', array_slice($parts, max(1, count($parts) - 2))); }
    return preg_replace('/^(.{0,4}).*$/us', '$1***', $parts[0]);
}

// Màu nước hoa theo từng sản phẩm (id => màu)
function bottle($id, $name = '') {
    $c = [1=>'#24406b', 2=>'#c4d0dc', 3=>'#7a5240', 4=>'#9fbba5', 5=>'#54486b', 6=>'#e6b9a6'];
    $col = $c[$id] ?? '#24406b';
    return '<svg class="bottle" viewBox="0 0 120 160" role="img" aria-label="Chai ' . h($name) . '">'
        . '<rect x="46" y="8" width="28" height="22" rx="2" fill="#14213d"/>'
        . '<rect x="52" y="30" width="16" height="12" fill="#cfd6df"/>'
        . '<rect x="22" y="42" width="76" height="106" rx="6" fill="#eef1f4" stroke="#14213d" stroke-width="2"/>'
        . '<rect x="26" y="70" width="68" height="74" rx="3" fill="' . $col . '" opacity=".85"/>'
        . '<rect x="36" y="88" width="48" height="34" fill="#fbfbf9"/>'
        . '<text x="60" y="110" text-anchor="middle" font-family="Georgia,serif" font-size="11" fill="#14213d">No.' . (int)$id . '</text>'
        . '</svg>';
}

// Ảnh sản phẩm: đặt file vào thư mục images/ với tên product-<id>.jpg (hoặc .png, .webp, .jpeg)
function product_visual($p) {
    foreach (['jpg','jpeg','png','webp'] as $ext) {
        $file = 'images/product-' . (int)$p['id'] . '.' . $ext;
        if (file_exists(__DIR__ . '/' . $file)) {
            return '<img class="photo" src="' . $file . '?v=' . filemtime(__DIR__ . '/' . $file) . '" alt="' . h($p['name']) . '" loading="lazy">';
        }
    }
    return bottle($p['id'], $p['name']);
}

// Ô ảnh thay thế được: đặt file images/<tên>.jpg|png|webp thì dùng ảnh, không có thì dùng hình dự phòng
function slot_image($name, $fallback = '') {
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $file = 'images/' . $name . '.' . $ext;
        if (file_exists(__DIR__ . '/' . $file)) {
            return '<img class="slot" src="' . $file . '?v=' . filemtime(__DIR__ . '/' . $file) . '" alt="" loading="lazy">';
        }
    }
    return $fallback;
}

function nav_links($active = '') {
    $items = ['home'=>['index.php','Trang chủ'], 'products'=>['products.php','Sản phẩm'], 'story'=>['story.php','Câu chuyện'], 'contact'=>['contact.php','Liên hệ']];
    $out = '';
    foreach ($items as $k => $v) {
        $out .= '<a href="' . $v[0] . '"' . ($k === $active ? ' class="on" aria-current="page"' : '') . '>' . $v[1] . '</a>';
    }
    return $out;
}

function product_card($p) {
    return '<article class="item"><a class="tile" href="product.php?id=' . (int)$p['id'] . '">' . product_visual($p) . '</a>'
        . '<h3><a href="product.php?id=' . (int)$p['id'] . '">' . h($p['name']) . '</a></h3><p class="desc">' . h($p['description']) . '</p>'
        . '<div class="buy"><span class="price">' . money($p['price']) . '</span>'
        . '<form method="post" action="cart.php"><input type="hidden" name="action" value="add">'
        . '<input type="hidden" name="id" value="' . (int)$p['id'] . '"><button class="btn small-btn">Thêm vào giỏ</button></form></div></article>';
}

const POLICIES = ['privacy' => 'Chính sách bảo mật', 'returns' => 'Đổi trả và hoàn tiền', 'shipping' => 'Vận chuyển và thanh toán', 'terms' => 'Điều khoản sử dụng'];

function head_common($desc) {
    return '<meta name="description" content="' . h($desc) . '"><link rel="icon" type="image/svg+xml" href="favicon.svg">'
        . '<link rel="stylesheet" href="common.css?v=' . filemtime(__DIR__ . '/common.css') . '">'
        . '<script src="site.js?v=' . filemtime(__DIR__ . '/site.js') . '" defer></script>';
}
function footer_inner() {
    $pol = '';
    foreach (POLICIES as $k => $v) { $pol .= '<a href="policy.php?p=' . $k . '">' . $v . '</a>'; }
    return '<div class="foot-grid"><div><strong>Toouch</strong><p>Nước hoa thủ công Việt Nam.</p></div>'
        . '<div><h4>Khám phá</h4>' . nav_links('') . '</div><div><h4>Chính sách</h4>' . $pol . '</div>'
        . '<div><h4>Liên hệ</h4><p>' . h(SHOP_EMAIL) . '</p><p>' . h(SHOP_PHONE) . '</p><p>' . h(SHOP_ADDRESS) . '</p>'
        . '<h4>Thanh toán</h4><div class="pay-tags"><span>VNPay</span><span>COD</span></div></div></div>'
        . '<p class="foot-note">Website phục vụ môn học, không phải website chính thức của Toouch.</p>';
}

function header_html($title, $active = '', $desc = 'Nước hoa thủ công Việt Nam Toouch.') {
    $n = array_sum($_SESSION['cart'] ?? []);
    echo '<!DOCTYPE html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>' . h($title) . ' | Toouch</title>'
       . '<link rel="stylesheet" href="fonts/fonts.css">'
       . '<link rel="stylesheet" href="style.css?v=' . filemtime(__DIR__ . '/style.css') . '">' . head_common($desc) . '</head><body>'
       . '<header class="top"><a href="index.php" class="logo">Toouch</a>'
       . '<button type="button" class="menu-btn" aria-expanded="false">Menu</button><nav>' . nav_links($active) . '<a href="cart.php" class="cart' . ($active === 'cart' ? ' on' : '') . '">Giỏ hàng<span>' . $n . '</span></a></nav></header><main>';
}
function footer_html() {
    echo '</main><footer>' . footer_inner() . '</footer></body></html>';
}
