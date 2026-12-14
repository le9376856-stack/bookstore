
<?php
require __DIR__ . '/config.php';

$q = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));

$error = null;
$books = [];
$categories = [];

try {
    $pdo = db();

    // Lay danh sach danh muc
    $categories = $pdo->query(
        'SELECT maloai, tenloai FROM loai ORDER BY tenloai'
    )->fetchAll(PDO::FETCH_ASSOC);

    // Lay sach, hinh anh, danh muc, nha xuat ban
    $sql = "
        SELECT
            s.masach,
            s.tensach,
            s.mota,
            s.gia,
            s.hinh,
            s.maloai,
            l.tenloai,
            n.tennxb
        FROM sach s
        LEFT JOIN loai l ON l.maloai = s.maloai
        LEFT JOIN nhaxb n ON n.manxb = s.manxb
        WHERE 1 = 1
    ";

    $params = [];

    if ($q !== '') {
        $sql .= " AND (
            s.tensach LIKE :q
            OR s.mota LIKE :description
        )";

        $params['q'] = "%{$q}%";
        $params['description'] = "%{$q}%";
    }

    if ($category !== '') {
        $sql .= " AND s.maloai = :category";
        $params['category'] = $category;
    }

    $sql .= " ORDER BY s.masach LIMIT 100";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $exception) {
    error_log($exception->getMessage());
    $error = 'Khong the ket noi database. Vui long kiem tra Docker va MySQL.';
}

// Anh thay the neu sach khong co anh bia
$placeholder = 'data:image/svg+xml,' . rawurlencode(
    '<svg xmlns="http://www.w3.org/2000/svg" width="300" height="400">
        <rect width="300" height="400" fill="#e2e8f0"/>
        <rect x="75" y="95" width="150" height="195" rx="12" fill="#bfdbfe"/>
        <text x="150" y="195" text-anchor="middle"
              font-family="Arial" font-size="20" fill="#1d4ed8">BOOKSTORE</text>
        <text x="150" y="225" text-anchor="middle"
              font-family="Arial" font-size="15" fill="#475569">No Image</text>
    </svg>'
);

// Chuyen ten anh trong database thanh duong dan an toan
function bookImage(string $filename, string $placeholder): string
{
    $filename = basename(str_replace('\\', '/', $filename));

    if ($filename === '' || $filename === '.' || $filename === '..') {
        return $placeholder;
    }

    $filePath = __DIR__ . '/image_data/' . $filename;

    if (!is_file($filePath)) {
        return $placeholder;
    }

    return 'image_data/' . rawurlencode($filename);
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bookstore - Le Dinh Van Ron</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
            background: #f1f5f9;
        }

        body {
            margin: 0;
        }

        header {
            background: linear-gradient(120deg, #12356b, #2563eb);
            color: white;
            padding: 35px 5%;
        }

        .header-content {
            max-width: 1200px;
            margin: auto;
        }

        header h1 {
            font-size: 32px;
            margin: 0 0 10px;
        }

        header p {
            color: #dbeafe;
            margin: 0;
            line-height: 1.6;
        }

        main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .filters {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            background: white;
            padding: 18px;
            border-radius: 14px;
            margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
        }

        .filters input,
        .filters select,
        .filters button {
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
        }

        .filters input {
            flex: 2;
            min-width: 200px;
        }

        .filters select {
            flex: 1;
            min-width: 150px;
        }

        .filters button {
            background: #2563eb;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
            padding: 13px 24px;
        }

        .filters button:hover {
            background: #1d4ed8;
        }

        .stats {
            margin: 18px 0;
            font-size: 16px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(245px, 1fr));
            gap: 20px;
        }

        .item {
            background: white;
            border-radius: 15px;
            padding: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
            display: flex;
            flex-direction: column;
            transition: transform .2s, box-shadow .2s;
            overflow: hidden;
        }

        .item:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 28px rgba(0,0,0,.10);
        }

        /* Khu vuc anh bia sach */
        .image-wrap {
            background: #f8fafc;
            border-radius: 10px;
            height: 225px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            margin-bottom: 15px;
        }

        .book-cover {
            display: block;
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 5px;
        }

        .tag {
            color: #1d4ed8;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .item h3 {
            font-size: 17px;
            line-height: 1.5;
            margin: 7px 0 10px;
            min-height: 50px;
        }

        .description {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            flex: 1;
            margin-bottom: 15px;
        }

        .publisher {
            font-size: 12px;
            color: #475569;
            line-height: 1.5;
        }

        .price {
            font-size: 22px;
            color: #dc2626;
            font-weight: bold;
            margin-top: 12px;
        }

        .detail-btn {
            display: block;
            margin-top: 14px;
            text-decoration: none;
            background: #1d4ed8;
            color: white;
            text-align: center;
            padding: 12px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
        }

        .detail-btn:hover {
            background: #1e40af;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 16px;
            border-radius: 9px;
        }

        .empty {
            background: white;
            padding: 35px;
            border-radius: 12px;
            text-align: center;
            color: #64748b;
        }

        footer {
            margin-top: 45px;
            background: #0f172a;
            color: #cbd5e1;
            text-align: center;
            padding: 25px 15px;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            header {
                padding: 28px 20px;
            }

            header h1 {
                font-size: 25px;
            }

            main {
                padding: 0 12px;
            }

            .filters {
                flex-direction: column;
            }

            .filters input,
            .filters select,
            .filters button {
                width: 100%;
            }

            .grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                gap: 12px;
            }

            .item {
                padding: 12px;
            }

            .image-wrap {
                height: 170px;
            }

            .item h3 {
                font-size: 15px;
            }
        }
    </style>
</head>

<body><div style="background:#e8f5e9;padding:15px;text-align:center;font-size:24px;font-weight:bold;color:#16753c;">Bồ xin chào! - Kiểm tra CI/CD thành công</div>

<header>
    <div class="header-content">
        <h1>📚 BOOKSTORE</h1>
        <p>
            Website quản lý và tìm kiếm sách
            | PHP + MySQL + Docker
        </p>
    </div>
</header>

<main>

    <!-- FORM TIM KIEM -->
    <form class="filters" method="get">

        <input
            type="search"
            name="q"
            value="<?= e($q) ?>"
            placeholder="Tìm tên sách hoặc mô tả..."
        >

        <select name="category">

            <option value="">Tất cả danh mục</option>

            <?php foreach ($categories as $cat): ?>

                <option
                    value="<?= e($cat['maloai']) ?>"
                    <?= $category === $cat['maloai'] ? 'selected' : '' ?>
                >
                    <?= e($cat['tenloai']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Tìm kiếm</button>

    </form>

    <?php if ($error): ?>

        <div class="error">
            <?= e($error) ?>
        </div>

    <?php else: ?>

        <p class="stats">
            Tìm thấy <strong><?= count($books) ?></strong> đầu sách
        </p>

        <?php if (count($books) === 0): ?>

            <div class="empty">
                Không tìm thấy sách phù hợp.
            </div>

        <?php else: ?>

            <section class="grid">

                <?php foreach ($books as $book): ?>

                    <?php
                        $imageUrl = bookImage(
                            (string)($book['hinh'] ?? ''),
                            $placeholder
                        );
                    ?>

                    <article class="item">

                        <!-- ANH BIA SACH -->
                        <div class="image-wrap">

                            <img
                                src="<?= e($imageUrl) ?>"
                                alt="<?= e($book['tensach']) ?>"
                                class="book-cover"
                                loading="lazy"
                            >

                        </div>

                        <!-- DANH MUC -->
                        <div class="tag">
                            <?= e((string)($book['tenloai'] ?? 'Sách')) ?>
                        </div>

                        <!-- TEN SACH -->
                        <h3>
                            <?= e($book['tensach']) ?>
                        </h3>

                        <!-- MO TA -->
                        <p class="description">
                            <?= e(
                                mb_strimwidth(
                                    strip_tags((string)$book['mota']),
                                    0,
                                    150,
                                    '...',
                                    'UTF-8'
                                )
                            ) ?>
                        </p>

                        <!-- NHA XUAT BAN -->
                        <div class="publisher">
                            Nhà xuất bản:
                            <?= e((string)($book['tennxb'] ?? 'Khác')) ?>
                        </div>

                        <!-- GIA BAN -->
                        <div class="price">
                            <?= number_format(
                                (int)$book['gia'],
                                0,
                                ',',
                                '.'
                            ) ?> đ
                        </div>

                        <!-- XEM CHI TIET -->
                        <a
                            class="detail-btn"
                            href="detail.php?id=<?= rawurlencode($book['masach']) ?>"
                        >
                            Xem chi tiết
                        </a>

                    </article>

                <?php endforeach; ?>

            </section>

        <?php endif; ?>

    <?php endif; ?>

</main>

<footer>
    PHP BOOKSTORE | LE DINH VAN RON
    <p>Docker + PHP + MySQL | Bài thi thực hành</p>
</footer>

</body>
</html>
