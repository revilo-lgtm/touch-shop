<?php require 'config.php';
const MAX_QTY = 20;
$cart = &$_SESSION['cart'];
$cart = $cart ?? [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $st = $pdo->prepare('SELECT 1 FROM products WHERE id=?'); $st->execute([$id]);
        if ($st->fetch()) { $cart[$id] = min(MAX_QTY, ($cart[$id] ?? 0) + 1); }   // bỏ qua mã sản phẩm không tồn tại
    }
    if ($action === 'qty' && isset($cart[$id])) {
        $qty = min(MAX_QTY, (int)($_POST['qty'] ?? 0));
        if ($qty > 0) { $cart[$id] = $qty; } else { unset($cart[$id]); }
    }
    if ($action === 'remove') { unset($cart[$id]); }
    header('Location: cart.php'); exit;
}
$error = $_SESSION['checkout_error'] ?? ''; $old = $_SESSION['checkout_old'] ?? [];
unset($_SESSION['checkout_error'], $_SESSION['checkout_old']);
header_html('Giỏ hàng', 'cart');
$items = []; $total = 0;
if ($cart) {
    $in = implode(',', array_fill(0, count($cart), '?'));
    $st = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
    $st->execute(array_keys($cart));
    foreach ($st->fetchAll() as $p) {
        $p['qty'] = $cart[$p['id']];
        $total += $p['price'] * $p['qty'];
        $items[] = $p;
    }
}
function qty_button($id, $qty, $sign, $label) {
    return '<form method="post"><input type="hidden" name="action" value="qty"><input type="hidden" name="id" value="' . (int)$id . '">'
        . '<input type="hidden" name="qty" value="' . (int)$qty . '"><button aria-label="' . h($label) . '">' . $sign . '</button></form>';
}
?>
<h1>Giỏ hàng của bạn</h1>
<?php if (!$items): ?>
  <p>Giỏ hàng trống.</p>
  <p><a class="btn" href="products.php">Tiếp tục mua sắm</a></p>
<?php else: ?>
<table class="cart-table">
  <tr class="head"><th>Sản phẩm</th><th>Số lượng</th><th class="num">Đơn giá</th><th class="num">Thành tiền</th><th></th></tr>
  <?php foreach ($items as $i): ?>
  <tr>
    <td><a class="cart-item" href="product.php?id=<?= (int)$i['id'] ?>"><?= product_visual($i) ?><span><?= h($i['name']) ?></span></a></td>
    <td data-l="Số lượng"><div class="qty"><?= qty_button($i['id'], $i['qty'] - 1, '−', 'Giảm số lượng ' . $i['name']) ?><span><?= (int)$i['qty'] ?></span><?= qty_button($i['id'], $i['qty'] + 1, '+', 'Tăng số lượng ' . $i['name']) ?></div></td>
    <td class="num" data-l="Đơn giá"><?= money($i['price']) ?></td>
    <td class="num" data-l="Thành tiền"><?= money($i['price'] * $i['qty']) ?></td>
    <td class="num"><form method="post"><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"><button class="link">Xóa</button></form></td>
  </tr>
  <?php endforeach; ?>
  <tr class="sum"><td colspan="3">Phí vận chuyển</td><td class="num">Miễn phí</td><td></td></tr>
  <tr class="sum total"><td colspan="3">Tổng cộng</td><td class="num"><?= money($total) ?></td><td></td></tr>
</table>

<h2 id="checkout">Giao hàng và thanh toán</h2>
<?php if ($error): ?><p class="alert" role="alert"><?= h($error) ?></p><?php endif; ?>
<form method="post" action="checkout.php" class="form checkout-form">
  <div class="field"><label for="f-name">Họ tên người nhận</label>
    <input id="f-name" name="customer_name" autocomplete="name" maxlength="100" value="<?= h($old['customer_name'] ?? '') ?>" required></div>
  <div class="field"><label for="f-phone">Số điện thoại</label>
    <input id="f-phone" name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" pattern="[0-9]{9,11}" title="Nhập 9 đến 11 chữ số" value="<?= h($old['phone'] ?? '') ?>" required></div>
  <div class="field"><label for="f-address">Địa chỉ giao hàng</label>
    <input id="f-address" name="address" autocomplete="street-address" maxlength="255" placeholder="Số nhà, đường, phường/xã, tỉnh/thành phố" value="<?= h($old['address'] ?? '') ?>" required></div>
  <fieldset><legend>Phương thức thanh toán</legend>
    <label class="opt"><input type="radio" name="payment_method" value="VNPay" required<?= ($old['payment_method'] ?? '') === 'VNPay' ? ' checked' : '' ?>><span>VNPay<small>Thẻ ATM, thẻ quốc tế hoặc mã QR. Bạn sẽ được chuyển sang trang của VNPay.</small></span></label>
    <label class="opt"><input type="radio" name="payment_method" value="COD"<?= ($old['payment_method'] ?? '') === 'COD' ? ' checked' : '' ?>><span>Thanh toán khi nhận hàng<small>Trả tiền mặt cho nhân viên giao hàng.</small></span></label>
  </fieldset>
  <label class="consent"><input type="checkbox" name="consent" value="1" required><span>Tôi đồng ý để Toouch dùng họ tên, số điện thoại và địa chỉ để xử lý đơn hàng theo <a href="policy.php?p=privacy" target="_blank">Chính sách bảo mật</a>.</span></label>
  <button>Đặt hàng (<?= money($total) ?>)</button>
</form>
<?php endif; footer_html();
