<?php require 'config.php'; require 'product_data.php';
$st = $pdo->prepare('SELECT * FROM products WHERE id=?'); $st->execute([(int)($_GET['id'] ?? 0)]);
$p = $st->fetch();
if (!$p) {
    http_response_code(404);
    header_html('Không tìm thấy sản phẩm', 'products');
    echo '<div class="page-head"><h1>Không tìm thấy sản phẩm</h1></div><p><a class="btn" href="products.php">Xem tất cả sản phẩm</a></p>';
    footer_html(); exit;
}
$info = product_stories()[$p['id']] ?? [];   // chỉ một số sản phẩm có câu chuyện và tầng hương
$photos = detail_photos($p['id']);
$st = $pdo->prepare('SELECT * FROM products WHERE id<>? ORDER BY RAND() LIMIT 3'); $st->execute([$p['id']]);
$others = $st->fetchAll();
header_html($p['name'], 'products', $p['name'] . ': ' . $p['description']);
?>
<p class="crumb"><a href="products.php">Sản phẩm</a> / <?= h($p['name']) ?></p>
<div class="product">
  <div class="tile"><?= product_visual($p) ?></div>
  <div>
    <h1><?= h($p['name']) ?></h1>
    <p class="price"><?= money($p['price']) ?></p>
    <p class="intro"><?= h($p['description']) ?></p>
    <?php if (!empty($info['notes'])): ?>
    <ul class="scent"><?php foreach ($info['notes'] as $n): ?><li><strong><?= h($n[0]) ?></strong><span><?= h($n[1]) ?></span></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <?php if (!empty($info['story'])): ?><p class="intro"><?= h($info['story']) ?></p><?php endif; ?>
    <form method="post" action="cart.php"><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button>Thêm vào giỏ</button></form>
    <p class="facts">Miễn phí vận chuyển. Thanh toán qua VNPay hoặc khi nhận hàng. <a href="policy.php?p=returns">Xem chính sách đổi trả</a></p>
  </div>
</div>
<?php if ($photos): ?>
<div class="product-photos"><?php foreach ($photos as $src): ?><figure style="margin:0"><img src="<?= h($src) ?>" alt="<?= h($p['name']) ?>" loading="lazy"><?php if (!empty($info['caption'])): ?><figcaption class="desc"><?= h($info['caption']) ?></figcaption><?php endif; ?></figure><?php endforeach; ?></div>
<?php endif; ?>
<h2>Có thể bạn cũng thích</h2>
<div class="catalog"><?php foreach ($others as $o) echo product_card($o); ?></div>
<?php footer_html();
