<?php
require __DIR__ . '/config.php';
$q = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));
$error = null;
$books = [];
$categories = [];
try {
    $pdo = db();
    $categories = $pdo->query('SELECT maloai, tenloai FROM loai ORDER BY tenloai')->fetchAll();
    $sql = 'SELECT s.masach, s.tensach, s.mota, s.gia, l.tenloai, n.tennxb FROM sach s LEFT JOIN loai l ON l.maloai=s.maloai LEFT JOIN nhaxb n ON n.manxb=s.manxb WHERE 1=1';
    $params = [];
    if ($q !== '') { $sql .= ' AND (s.tensach LIKE :q OR s.mota LIKE :description)'; $params['q'] = "%{$q}%"; $params['description'] = "%{$q}%"; }
    if ($category !== '') { $sql .= ' AND s.maloai = :category'; $params['category'] = $category; }
    $sql .= ' ORDER BY s.masach LIMIT 100';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $books = $stmt->fetchAll();
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    $error = 'Chua ket noi duoc database. Kiem tra Docker Compose va cau hinh MySQL.';
}
?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Bookstore - Le Dinh Van Ron</title>
<style>
:root{font-family:Arial,sans-serif;color:#1e293b;background:#f1f5f9}body{margin:0}header{background:#15366c;color:white;padding:24px 5%}header h1{margin:0 0 6px}header p{margin:0;color:#dbeafe}main{max-width:1180px;margin:30px auto;padding:0 20px}.filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:22px}.filters input,.filters select,.filters button{padding:12px;border-radius:8px;border:1px solid #cbd5e1}.filters input{flex:2;min-width:180px}.filters select{flex:1}.filters button{background:#2563eb;color:white;cursor:pointer}.stats{margin-bottom:20px}.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px}.item{background:white;border-radius:12px;padding:20px;box-shadow:0 5px 16px #0001;display:flex;flex-direction:column}.item h3{font-size:17px;line-height:1.45;margin:6px 0 10px}.tag{color:#1d4ed8;font-size:12px;font-weight:bold}.description{color:#64748b;font-size:13px;line-height:1.5;flex:1}.price{font-size:20px;color:#dc2626;font-weight:bold;margin-top:12px}.item a{margin-top:12px;text-decoration:none;color:white;background:#1d4ed8;padding:10px 14px;text-align:center;border-radius:8px}.error{background:#fee2e2;padding:16px;border-radius:8px}</style></head><body>
<header><h1>📚 BOOKSTORE</h1><p>Website quan ly va tim kiem sach • PHP + MySQL + Docker</p></header>
<main><form class="filters" method="get"><input name="q" value="<?=e($q)?>" placeholder="Tim ten sach hoac mo ta"><select name="category"><option value="">Tat ca danh muc</option><?php foreach($categories as $cat): ?><option value="<?=e($cat['maloai'])?>" <?= $category === $cat['maloai'] ? 'selected' : '' ?>><?=e($cat['tenloai'])?></option><?php endforeach; ?></select><button>Tim kiem</button></form>
<?php if ($error): ?><div class="error"><?=e($error)?></div><?php else: ?><p class="stats">Tim thay <strong><?=count($books)?></strong> dau sach</p><section class="grid"><?php foreach($books as $book): ?><article class="item"><div class="tag"><?=e((string)($book['tenloai'] ?? 'Sach'))?></div><h3><?=e($book['tensach'])?></h3><p class="description"><?=e(substr(strip_tags($book['mota']), 0, 140))?></p><small>Nha xuat ban: <?=e((string)($book['tennxb'] ?? 'Khac'))?></small><div class="price"><?=number_format((int)$book['gia'], 0, ',', '.')?> đ</div><a href="detail.php?id=<?=rawurlencode($book['masach'])?>">Xem chi tiet</a></article><?php endforeach; ?></section><?php endif; ?></main></body></html>
