<?php require 'config.php';
$id = (string)($_GET['id'] ?? '');
$o = false;
// Mã đơn đoán được nên chỉ phiên đã đặt đơn mới xem được.
if (isset($_SESSION['my_orders'][$id])) {
    $st = $pdo->prepare('SELECT * FROM orders WHERE id_order=?'); $st->execute([$id]);
    $o = $st->fetch();
}
// Thanh toán xong mới xóa giỏ, và chỉ khi giỏ chưa bị thay đổi từ lúc đặt đơn này.
if ($o && $o['status'] === 'paid' && ($_SESSION['paying']['id'] ?? '') === $id) {
    if (($_SESSION['cart'] ?? []) == $_SESSION['paying']['cart']) { unset($_SESSION['cart']); }
    unset($_SESSION['paying']);
}
header_html('Kết quả thanh toán');
if (!$o) { echo '<p>Không tìm thấy đơn hàng, hoặc đơn được đặt từ trình duyệt khác.</p>'; footer_html(); exit; }
$labels = ['paid' => 'Thanh toán thành công', 'failed' => 'Thanh toán thất bại', 'pending' => 'Chờ thanh toán'];
if ($o['payment_method'] === 'COD') { $labels['failed'] = 'Đơn hàng đã hủy'; }
$label = ($o['payment_method'] === 'COD' && $o['status'] === 'pending') ? 'Đặt hàng thành công (thanh toán khi nhận)' : $labels[$o['status']];
?>
<?php if (!empty($_SESSION['pay_error'])) { echo '<p class="failed">' . h($_SESSION['pay_error']) . '</p>'; unset($_SESSION['pay_error']); } ?>
<h1 class="<?= h($o['status']) ?>"><?= h($label) ?></h1>
<div class="box">
  <p>Mã đơn: <strong><?= h($o['id_order']) ?></strong></p>
  <p>Số tiền: <strong><?= money($o['amount']) ?></strong></p>
  <p>Hình thức: <?= h($o['payment_method']) ?></p>
  <p>Mã giao dịch: <?= h($o['transaction_id'] ?: '—') ?></p>
  <p>Người nhận: <?= h($o['customer_name']) ?> - <?= h(mask_phone($o['phone'])) ?></p>
  <p>Địa chỉ: <?= h(mask_address($o['address'])) ?></p>
</div>
<?php if ($o['payment_method'] !== 'COD' && $o['status'] !== 'paid' && !empty($_SESSION['cart'])): ?>
<p>Giỏ hàng của bạn vẫn được giữ. <a href="cart.php">Quay lại giỏ hàng để thử lại</a></p>
<?php endif; ?>
<p><a href="index.php">Về trang chủ</a></p>
<?php footer_html();
