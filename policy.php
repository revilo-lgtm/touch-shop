<?php require 'config.php';
$k = (string)($_GET['p'] ?? 'privacy');
if (!isset(POLICIES[$k])) { header('Location: policy.php?p=privacy'); exit; }
header_html(POLICIES[$k], '', POLICIES[$k] . ' của Toouch.');
$contact = h(SHOP_EMAIL) . ' hoặc ' . h(SHOP_PHONE);
?>
<div class="policy">
<aside><?php foreach (POLICIES as $key => $name): ?><a href="policy.php?p=<?= $key ?>"<?= $key === $k ? ' class="on" aria-current="page"' : '' ?>><?= h($name) ?></a><?php endforeach; ?></aside>
<article>
<h1><?= h(POLICIES[$k]) ?></h1>
<?php if ($k === 'privacy'): ?>
<p>Trang này cho biết Toouch thu thập thông tin gì khi bạn đặt hàng, dùng để làm gì và bạn có quyền gì với thông tin đó.</p>
<h2>Thông tin được thu thập</h2>
<ul><li>Họ tên, số điện thoại và địa chỉ giao hàng bạn nhập ở trang Giỏ hàng.</li><li>Nội dung đơn hàng, phương thức thanh toán, trạng thái và mã giao dịch.</li><li>Một cookie phiên để ghi nhớ giỏ hàng và đơn bạn vừa đặt.</li></ul>
<p>Website không nhận và không lưu số thẻ hay thông tin tài khoản ngân hàng. Bạn nhập các thông tin này trên trang của VNPay.</p>
<h2>Mục đích sử dụng</h2>
<p>Thông tin chỉ dùng để xác nhận, giao hàng, đối soát thanh toán và giải quyết khiếu nại. Toouch không bán thông tin của bạn.</p>
<h2>Bên nhận thông tin</h2>
<ul><li>VNPay nhận mã đơn, số tiền và địa chỉ IP khi bạn chọn thanh toán trực tuyến.</li><li>Đơn vị vận chuyển nhận họ tên, số điện thoại và địa chỉ để giao hàng.</li></ul>
<h2>Thời gian lưu trữ</h2>
<p>Thông tin đơn hàng được lưu trong thời gian cần thiết để giao hàng, đối soát, giải quyết khiếu nại và thực hiện nghĩa vụ theo pháp luật.</p>
<h2>Quyền của bạn</h2>
<p>Theo Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15, bạn có quyền được biết, đồng ý hoặc từ chối, và rút lại sự đồng ý đối với việc xử lý dữ liệu của mình. Để xem, sửa hoặc yêu cầu xóa thông tin, hãy liên hệ <?= $contact ?>.</p>
<?php elseif ($k === 'returns'): ?>
<h2>Trường hợp được đổi trả</h2>
<ul><li>Sản phẩm bị vỡ, rò rỉ hoặc lỗi khi nhận hàng.</li><li>Giao sai sản phẩm hoặc thiếu số lượng.</li><li>Sản phẩm còn nguyên niêm phong và bạn muốn đổi sang mùi hương khác.</li></ul>
<h2>Thời hạn</h2>
<p>Bạn gửi yêu cầu trong vòng 7 ngày kể từ ngày nhận hàng, kèm mã đơn và ảnh chụp sản phẩm.</p>
<h2>Cách thực hiện</h2>
<ol><li>Liên hệ <?= $contact ?>.</li><li>Toouch xác nhận yêu cầu và hướng dẫn gửi lại sản phẩm.</li><li>Sau khi kiểm tra, Toouch gửi sản phẩm thay thế hoặc hoàn tiền.</li></ol>
<p>Nếu lỗi thuộc về Toouch, Toouch chịu phí vận chuyển hai chiều. Nếu bạn đổi mùi hương theo nhu cầu, bạn trả phí gửi lại.</p>
<h2>Hoàn tiền</h2>
<p>Đơn thanh toán qua VNPay được hoàn về nguồn tiền đã thanh toán. Đơn COD được hoàn bằng chuyển khoản. Thời gian tiền về phụ thuộc vào ngân hàng của bạn.</p>
<?php elseif ($k === 'shipping'): ?>
<h2>Phí và thời gian giao hàng</h2>
<p>Miễn phí vận chuyển toàn quốc. Thời gian giao dự kiến từ 2 đến 5 ngày làm việc sau khi đơn được xác nhận.</p>
<h2>Thanh toán qua VNPay</h2>
<p>Bạn được chuyển sang trang của VNPay để chọn thẻ hoặc mã QR và xác thực giao dịch. Mỗi giao dịch có hiệu lực 15 phút. Nếu thanh toán không thành công, giỏ hàng vẫn được giữ để bạn thử lại.</p>
<h2>Thanh toán khi nhận hàng (COD)</h2>
<p>Bạn trả tiền mặt cho nhân viên giao hàng, đúng tổng tiền hiển thị ở trang Giỏ hàng. Toouch có thể gọi điện để xác nhận đơn trước khi giao.</p>
<h2>Bảo vệ tài khoản của bạn</h2>
<p>Toouch không bao giờ hỏi mã OTP hoặc mật khẩu ngân hàng. Chỉ nhập thông tin thẻ trên trang của VNPay.</p>
<?php else: ?>
<h2>Phạm vi áp dụng</h2>
<p>Điều khoản này áp dụng khi bạn xem sản phẩm và đặt hàng trên website.</p>
<h2>Đặt hàng</h2>
<p>Bạn cần cung cấp thông tin giao hàng chính xác. Tổng tiền và phương thức thanh toán được hiển thị trước khi bạn bấm Đặt hàng. Toouch có thể liên hệ để xác nhận, hoặc từ chối đơn có thông tin không hợp lệ.</p>
<h2>Giá bán</h2>
<p>Giá niêm yết tính bằng đồng Việt Nam. Giá áp dụng cho đơn là giá tại thời điểm bạn đặt hàng.</p>
<h2>Giải quyết tranh chấp</h2>
<p>Khi có vấn đề với đơn hàng, hãy liên hệ <?= $contact ?>. Hai bên ưu tiên thương lượng. Nếu không đạt thỏa thuận, tranh chấp được giải quyết theo pháp luật Việt Nam.</p>
<?php endif; ?>
<p class="small-note">Website là sản phẩm môn học và dùng cổng thanh toán thử nghiệm, nên không thu tiền thật và không giao hàng thật. Nội dung chính sách mang tính minh họa.</p>
</article></div>
<?php footer_html();
