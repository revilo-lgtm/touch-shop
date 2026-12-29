<?php require 'config.php';
// Quản trị đơn hàng. Chỉ bật khi config.local.php có 'admin_password_hash'.
$hash = (string)(local_config()['admin_password_hash'] ?? '');
if ($hash === '') { http_response_code(404); header_html('Không tìm thấy trang'); echo '<div class="page-head"><h1>Không tìm thấy trang</h1></div>'; footer_html(); exit; }
header('X-Robots-Tag: noindex'); header('Cache-Control: no-store'); header('X-Frame-Options: DENY');
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));
$logged = !empty($_SESSION['admin']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(403); die('Phiên đã hết hạn, hãy tải lại trang.'); }
    $do = $_POST['do'] ?? '';
    if (!$logged && $do === 'login') {
        if (password_verify((string)($_POST['password'] ?? ''), $hash)) {
            session_regenerate_id(true); $_SESSION['admin'] = true; $_SESSION['csrf'] = bin2hex(random_bytes(16));
            header('Location: admin.php'); exit;
        }
        sleep(1);   // làm chậm việc dò mật khẩu
        $error = 'Mật khẩu không đúng.';
    } elseif ($logged && $do === 'logout') {
        unset($_SESSION['admin']); session_regenerate_id(true); header('Location: admin.php'); exit;
    } elseif ($logged && in_array($do, ['collected', 'cancel'], true)) {
        // Chỉ đổi được đơn COD đang chờ. Đơn VNPay chỉ đổi theo kết quả có chữ ký của VNPay.
        $pdo->prepare("UPDATE orders SET status=? WHERE id_order=? AND payment_method='COD' AND status='pending'")
            ->execute([$do === 'collected' ? 'paid' : 'failed', (string)($_POST['id'] ?? '')]);
        header('Location: admin.php'); exit;
    }
}
$csrf = '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
header_html('Quản trị đơn hàng');
if (!$logged): ?>
<h1>Đăng nhập quản trị</h1>
<?php if ($error): ?><p class="alert" role="alert"><?= h($error) ?></p><?php endif; ?>
<form method="post" class="form"><?= $csrf ?><input type="hidden" name="do" value="login">
  <div class="field"><label for="pw">Mật khẩu</label><input id="pw" type="password" name="password" autocomplete="current-password" required></div>
  <button>Đăng nhập</button></form>
<?php footer_html(); exit; endif;
$orders = $pdo->query("SELECT o.*, (SELECT GROUP_CONCAT(CONCAT(p.name, ' x', i.quantity) SEPARATOR ', ') FROM order_items i JOIN products p ON p.id=i.product_id WHERE i.id_order=o.id_order) AS items FROM orders o ORDER BY o.created_at DESC, o.id_order DESC LIMIT 100")->fetchAll();
$sum = $pdo->query("SELECT COUNT(*) n, COALESCE(SUM(IF(status='paid', amount, 0)), 0) paid, COALESCE(SUM(payment_method='COD' AND status='pending'), 0) cod FROM orders")->fetch();
$labels = ['paid' => 'Đã thanh toán', 'failed' => 'Thất bại / hủy', 'pending' => 'Đang chờ'];
?>
<div class="admin-bar"><h1>Đơn hàng</h1><form method="post"><?= $csrf ?><input type="hidden" name="do" value="logout"><button class="small-btn">Đăng xuất</button></form></div>
<p><?= (int)$sum['n'] ?> đơn. Đã thu: <strong><?= money($sum['paid']) ?></strong>. COD chờ thu tiền: <strong><?= (int)$sum['cod'] ?></strong>. Bảng hiển thị 100 đơn mới nhất.</p>
<div class="admin-scroll"><table>
<tr><th>Mã đơn</th><th>Thời gian</th><th>Khách hàng</th><th>Sản phẩm</th><th>Số tiền</th><th>Hình thức</th><th>Trạng thái</th><th>Mã GD</th><th></th></tr>
<?php foreach ($orders as $o): ?>
<tr><td><?= h($o['id_order']) ?></td><td><?= h(date('d/m/Y H:i', strtotime($o['created_at']))) ?></td>
<td><?= h($o['customer_name']) ?><br><?= h($o['phone']) ?><br><?= h($o['address']) ?></td><td><?= h($o['items']) ?></td>
<td><?= money($o['amount']) ?></td><td><?= h($o['payment_method']) ?></td><td class="<?= h($o['status']) ?>"><?= h($labels[$o['status']]) ?></td><td><?= h($o['transaction_id'] ?: '—') ?></td>
<td><?php if ($o['payment_method'] === 'COD' && $o['status'] === 'pending'): ?><form method="post"><?= $csrf ?><input type="hidden" name="id" value="<?= h($o['id_order']) ?>"><button class="small-btn" name="do" value="collected">Đã thu tiền</button> <button class="link" name="do" value="cancel">Hủy đơn</button></form><?php endif; ?></td></tr>
<?php endforeach; ?>
</table></div>
<?php footer_html();
