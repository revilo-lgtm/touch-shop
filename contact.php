<?php require 'config.php';
header_html('Liên hệ', 'contact');
?>
<div class="page-head">
  <h1>Liên hệ</h1>
  <p>Cần tư vấn chọn mùi hương hoặc hỗ trợ đơn hàng, hãy liên hệ với chúng tôi.</p>
</div>
<div class="contact">
  <div class="box"><h3>Email</h3><p><?= h(SHOP_EMAIL) ?></p></div>
  <div class="box"><h3>Điện thoại</h3><p><?= h(SHOP_PHONE) ?></p></div>
  <div class="box"><h3>Địa chỉ</h3><p><?= h(SHOP_ADDRESS) ?></p></div>
  <div class="box"><h3>Giờ làm việc</h3><p>Thứ Hai đến Thứ Bảy, 9:00 - 18:00</p></div>
</div>
<?php footer_html();
