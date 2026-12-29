<?php require 'config.php'; require 'payment_gateway.php';
$cart = $_SESSION['cart'] ?? [];
$method = $_POST['payment_method'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$cart || !in_array($method, ['VNPay','COD'], true)) {
    header('Location: cart.php'); exit;
}
// Kiểm tra lại ở máy chủ vì trình duyệt có thể bị bỏ qua phần kiểm tra của form.
$info = [];
foreach (['customer_name', 'phone', 'address'] as $k) { $info[$k] = trim((string)($_POST[$k] ?? '')); }
$error = '';
if ($info['customer_name'] === '' || $info['address'] === '') { $error = 'Vui lòng nhập đầy đủ họ tên và địa chỉ giao hàng.'; }
elseif (!preg_match('/^.{1,100}$/us', $info['customer_name']) || !preg_match('/^.{1,255}$/us', $info['address'])) { $error = 'Họ tên hoặc địa chỉ quá dài.'; }
elseif (!preg_match('/^[0-9]{9,11}$/', $info['phone'])) { $error = 'Số điện thoại cần có 9 đến 11 chữ số.'; }
elseif (empty($_POST['consent'])) { $error = 'Bạn cần đồng ý với Chính sách bảo mật để đặt hàng.'; }
if ($error !== '') { $_SESSION['checkout_error'] = $error; $_SESSION['checkout_old'] = $info + ['payment_method' => $method]; header('Location: cart.php'); exit; }
// Tính tiền từ database, không tin dữ liệu từ trình duyệt.
$in = implode(',', array_fill(0, count($cart), '?'));
$st = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
$st->execute(array_keys($cart));
$products = $st->fetchAll();
$amount = 0;
foreach ($products as $p) { $amount += $p['price'] * $cart[$p['id']]; }
if ($amount <= 0) { unset($_SESSION['cart']); header('Location: cart.php'); exit; }   // không còn sản phẩm hợp lệ

$idOrder = 'DOC' . date('ymdHis') . random_int(100, 999);
$pdo->beginTransaction();
$pdo->prepare('INSERT INTO orders (id_order, customer_name, phone, address, amount, payment_method) VALUES (?,?,?,?,?,?)')
    ->execute([$idOrder, $info['customer_name'], $info['phone'], $info['address'], $amount, $method]);
$ins = $pdo->prepare('INSERT INTO order_items (id_order, product_id, quantity, price) VALUES (?,?,?,?)');
foreach ($products as $p) { $ins->execute([$idOrder, $p['id'], $cart[$p['id']], $p['price']]); }
$pdo->commit();
$_SESSION['my_orders'][$idOrder] = true;   // chỉ phiên này được xem đơn ở result.php

if ($method === 'COD') { unset($_SESSION['cart']); header('Location: result.php?id=' . $idOrder); exit; }
// VNPay: giữ giỏ hàng tới khi thanh toán thành công (result.php sẽ xóa).
$_SESSION['paying'] = ['id' => $idOrder, 'cart' => $cart];
try {
    header('Location: ' . vnpay_pay_url(['id_order' => $idOrder, 'amount' => $amount]));
} catch (Throwable $e) {
    $_SESSION['pay_error'] = $e->getMessage();   // hiện lỗi ở trang kết quả, đơn vẫn ở trạng thái chờ thanh toán
    header('Location: result.php?id=' . urlencode($idOrder));
}
