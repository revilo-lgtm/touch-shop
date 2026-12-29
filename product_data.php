<?php
// Ảnh chi tiết của sản phẩm: images/3d-<id>.png|jpg (ảnh chính) và images/detail-<id>-2.jpg, detail-<id>-3.jpg... (ảnh thêm)
function detail_photos($id) {
    $dir = __DIR__ . '/images'; $out = [];
    if (is_dir($dir)) {
        foreach (scandir($dir) as $f) {
            if (preg_match('/^(?:3d-' . (int)$id . '|detail-' . (int)$id . '-\d+)\.(?:png|jpe?g|webp)$/i', $f)) {
                $out[] = 'images/' . $f . '?v=' . filemtime($dir . '/' . $f);
            }
        }
    }
    natsort($out); return array_values($out);
}
// Nội dung câu chuyện + tầng hương của từng bục (key = id sản phẩm). TỰ SỬA Ở ĐÂY.
function product_stories(): array {
 return [
  7 => ['caption' => 'Bông lúa, lá dừa, gáo dừa và những viên đá, xếp thành một thế cân bằng mong manh như một buổi chiều miền Tây.',
        'story' => 'Một ngày trôi chậm trên sông nước miền Tây, khi trời và nước lững lờ theo cùng một nhịp. Vị ngọt mềm của vải và đào mở đầu, rồi dịu xuống thành sữa gạo béo mịn, thoang thoảng như cơm mới nấu. Hương cuối êm như lớp chăn mỏng buổi sớm. Dành cho những lúc trái tim muốn chậm lại một nhịp.',
        'notes' => [['Hương đầu','Vải, Đào'], ['Hương giữa','Sữa gạo, Hoa táo'], ['Hương cuối','Diên vĩ, Nhựa bồ đề (Benzoin), Xạ hương trắng, Vani']]],
  2 => ['caption' => 'Sắc tím của nếp cẩm và vị bùi béo của dừa, đặt cạnh nhau như một món ăn của ký ức.',
        'story' => 'Một làn hơi ấm bùi béo của xôi nếp và khoai môn, nhưng không nặng mùi ẩm thực: rễ diên vĩ và hoa violet phủ lên da một lớp phấn mịn thanh nhã. Gỗ, sữa dừa và vani nán lại ở cuối như tấm voan mỏng. Ranh giới giữa mộc mạc và sang trọng.',
        'notes' => [['Hương đầu','Khoai môn, Xôi nếp'], ['Hương giữa','Rễ diên vĩ (Orris), Hoa violet, Trà oolong'], ['Hương cuối','Vanilla, Sữa dừa']]],
  4 => ['caption' => 'Nụ hoa, cánh bướm và sắc xanh sau cơn mưa trong một góc vườn tĩnh lặng.',
        'story' => 'Hương vườn cây sau cơn dông: mùi đất ngai ngái, sương lạnh và lá non căng nhựa, xen hoa súng, ngọc lan, huệ trắng còn đẫm nước. Trong, tĩnh và xanh mát, đưa người ta về trạng thái nhẹ nhõm, vô lo.',
        'notes' => [['Hương đầu','Hoa súng, Huệ trắng'], ['Hương giữa','Ngọc lan tây, Vetiver, Mùi đất sau mưa'], ['Hương cuối','Lá sen']]],
];
}
