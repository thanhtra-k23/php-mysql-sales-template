<?php
/**
 * TRANG RESET DỮ LIỆU - Tiệm Loa Thanh Âm
 * Truy cập: http://localhost:8080/setup.php
 * Xóa file này sau khi chạy xong!
 */
require_once '/var/www/src/config/database.php';

$log = [];
$ok  = true;

function run($conn, $sql, &$log, &$ok) {
    if ($conn->query($sql)) {
        $log[] = ['ok', substr(trim($sql), 0, 80)];
    } else {
        $log[] = ['err', $conn->error . ' | ' . substr(trim($sql), 0, 80)];
        $ok = false;
    }
}

$steps = [
    "SET FOREIGN_KEY_CHECKS = 0",
    "TRUNCATE TABLE orderdetail",
    "TRUNCATE TABLE orders",
    "TRUNCATE TABLE product_images",
    "TRUNCATE TABLE products",
    "TRUNCATE TABLE categories",
    "TRUNCATE TABLE suppliers",
    "TRUNCATE TABLE customers",
    "TRUNCATE TABLE employees",
    "TRUNCATE TABLE shippers",
    "SET FOREIGN_KEY_CHECKS = 1",

    "INSERT INTO categories (CategoryName, Description) VALUES
        ('Loa Bluetooth',     'Loa không dây kết nối Bluetooth, tiện lợi mang theo'),
        ('Loa Mini',          'Loa nhỏ gọn, dễ mang theo'),
        ('Loa Công suất lớn', 'Loa có công suất cao, âm thanh mạnh mẽ'),
        ('Amply & Mixer',     'Thiết bị khuếch đại âm thanh và mixer')",

    "INSERT INTO suppliers (SupplierName, ContactName, Address, City, PostalCode, Country, Phone) VALUES
        ('Công ty TNHH JBL Việt Nam', 'Nguyễn Văn Hùng', '15 Nguyễn Huệ', 'TP. Hồ Chí Minh', '700000', 'Việt Nam', '0901234567'),
        ('Công ty Sony Việt Nam',     'Trần Thị Mai',    '42 Lê Lợi',      'Hà Nội',          '100000', 'Việt Nam', '0912345678')",

    "INSERT INTO customers (CustomerName, ContactName, Address, City, PostalCode, Country) VALUES
        ('Nguyễn Minh Anh', 'Nguyễn Minh Anh', '12 Nguyễn Trãi', 'TP. Hồ Chí Minh', '700000', 'Việt Nam'),
        ('Trần Thanh Hà',   'Trần Thanh Hà',   '35 Hùng Vương',  'Cần Thơ',         '900000', 'Việt Nam'),
        ('Lê Quốc Bảo',     'Lê Quốc Bảo',     '18 Lê Lợi',      'Trà Vinh',        '870000', 'Việt Nam')",

    "INSERT INTO employees (LastName, FirstName, BirthDate, Notes) VALUES
        ('Nguyễn', 'Hoàng Nam', '1995-05-15', 'Nhân viên bán hàng'),
        ('Trần',   'Thúy An',   '1997-09-20', 'Nhân viên chăm sóc khách hàng')",

    "INSERT INTO shippers (ShipperName, Phone) VALUES
        ('Giao hàng nhanh',     '19001001'),
        ('Giao hàng tiết kiệm', '19001002')",

    "INSERT INTO products (ProductCode, ProductName, Description, Unit, Price, StockQuantity, IsActive, SupplierID, CategoryID) VALUES
        ('JBL-BB3', 'Loa JBL Boombox 3',
         'Loa Bluetooth JBL Boombox 3 công suất lớn 80W, chống nước IP67, thời lượng pin 24 giờ. Âm bass mạnh mẽ, phù hợp dùng ngoài trời.',
         'Cái', 6990000, 15, 1, 1, 3),
        ('JBL-CH6', 'Loa JBL Charge 6',
         'Loa Bluetooth JBL Charge 6 công suất 40W, chống nước IP67, tích hợp sạc dự phòng. Thời lượng pin 20 giờ.',
         'Cái', 2990000, 25, 1, 1, 1),
        ('JBL-FL6', 'Loa JBL Flip 6',
         'Loa Bluetooth JBL Flip 6 công suất 20W, chống nước IP67. Âm thanh 360 độ sống động.',
         'Cái', 2290000, 30, 1, 1, 2),
        ('JBL-GO3', 'Loa JBL Go 3',
         'Loa Bluetooth JBL Go 3 siêu nhỏ gọn, chống nước IP67. Nhiều màu sắc trẻ trung.',
         'Cái', 790000, 50, 1, 1, 2)",

    "INSERT INTO product_images (ProductID, ImageFile, AltText, IsPrimary, SortOrder) VALUES
        (1, 'loa_JBL_Boombox3.jpg', 'Loa JBL Boombox 3', 1, 1),
        (2, 'loa_JBL_Charge6.jpg',  'Loa JBL Charge 6',  1, 1),
        (3, 'loa_JBL_Flip.jpg',     'Loa JBL Flip 6',    1, 1),
        (4, 'loa_JBL_Go.jpg',       'Loa JBL Go 3',      1, 1)",

    "INSERT INTO orders (OrderDate, CustomerID, EmployeeID, ShipperID) VALUES
        ('2026-08-10', 1, 1, 1),
        ('2026-08-11', 2, 2, 2),
        ('2026-08-12', 3, 1, 1)",

    "INSERT INTO orderdetail (Quantity, UnitPrice, OrderID, ProductID) VALUES
        (1, 6990000, 1, 1),
        (2, 2290000, 1, 3),
        (1, 2990000, 2, 2),
        (2,  790000, 3, 4)",
];

foreach ($steps as $sql) {
    run($conn, $sql, $log, $ok);
}

// Kiểm tra file ảnh thực tế trong container
$uploadDir  = '/var/www/html/uploads/products/';
$imageFiles = [
    'loa_JBL_Boombox3.jpg',
    'loa_JBL_Charge6.jpg',
    'loa_JBL_Flip.jpg',
    'loa_JBL_Go.jpg',
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Setup — Tiệm Loa Thanh Âm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:720px;">

    <h2 class="fw-bold mb-1">🔧 Reset dữ liệu — Tiệm Loa JBL</h2>
    <p class="text-muted mb-4">Xóa dữ liệu cũ và nạp lại sản phẩm loa JBL</p>

    <div class="alert <?= $ok ? 'alert-success' : 'alert-danger' ?> fw-semibold">
        <?= $ok ? '✅ Hoàn tất! Dữ liệu đã được nạp lại thành công.' : '❌ Có lỗi xảy ra.' ?>
    </div>

    <!-- Kết quả SQL -->
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold bg-dark text-white">Chi tiết thực thi SQL</div>
        <ul class="list-group list-group-flush small" style="font-family:monospace;">
            <?php foreach ($log as [$status, $msg]): ?>
                <li class="list-group-item <?= $status === 'ok' ? 'list-group-item-success' : 'list-group-item-danger' ?>">
                    <?= $status === 'ok' ? '✓' : '✗' ?> <?= htmlspecialchars($msg) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Kiểm tra file ảnh -->
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold bg-dark text-white">Kiểm tra file ảnh trong /uploads/products/</div>
        <ul class="list-group list-group-flush">
            <?php foreach ($imageFiles as $file):
                $exists = file_exists($uploadDir . $file);
            ?>
                <li class="list-group-item d-flex align-items-center gap-3
                    <?= $exists ? 'list-group-item-success' : 'list-group-item-danger' ?>">
                    <span style="font-size:1.2rem;"><?= $exists ? '✅' : '❌' ?></span>
                    <span class="flex-grow-1" style="font-family:monospace;"><?= $file ?></span>
                    <?php if ($exists): ?>
                        <img src="/uploads/products/<?= $file ?>"
                             style="height:50px; object-fit:contain; background:#fff; padding:3px; border-radius:4px;">
                    <?php else: ?>
                        <span class="text-danger small fw-semibold">File không tồn tại!</span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <?php if ($ok): ?>
        <div class="d-flex gap-3 mb-3">
            <a href="/" class="btn btn-primary btn-lg px-4">🏠 Trang chủ</a>
            <a href="/products.php" class="btn btn-outline-dark btn-lg px-4">🔊 Xem sản phẩm</a>
        </div>
        <div class="alert alert-warning small">
            ⚠️ <strong>Nhớ xóa file này sau khi dùng xong!</strong>
            Đường dẫn: <code>public/setup.php</code>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
