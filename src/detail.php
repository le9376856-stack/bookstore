<?php
require __DIR__ . '/config.php';
$id = (string)($_GET['id'] ?? '');
$stmt = db()->prepare('SELECT s.masach,s.tensach,s.mota,s.gia,l.tenloai,n.tennxb FROM sach s LEFT JOIN loai l ON l.maloai=s.maloai LEFT JOIN nhaxb n ON n.manxb=s.manxb WHERE s.masach=?');
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) { http_response_code(404); echo 'Khong tim thay sach'; exit; }
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($book['tensach'])?></title><style>body{font-family:Arial,sans-serif;background:#f1f5f9;padding:30px;color:#1e293b}.wrap{max-width:850px;background:white;padding:30px;margin:auto;border-radius:12px;line-height:1.65}.price{color:#dc2626;font-size:24px;font-weight:bold}a{color:#2563eb}</style></head><body><main class="wrap"><a href="index.php">← Ve trang chu</a><h1><?=e($book['tensach'])?></h1><p>Loai: <?=e((string)$book['tenloai'])?> · NXB: <?=e((string)$book['tennxb'])?></p><p class="price"><?=number_format((int)$book['gia'],0,',','.')?> đ</p><p><?=nl2br(e($book['mota']))?></p></main></body></html>
