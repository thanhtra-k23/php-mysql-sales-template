<?php
$pageTitle = 'Trang chủ - Tiệm Loa JBL';

require_once '/var/www/src/config/session.php';
require_once '/var/www/src/config/database.php';
require_once '/var/www/src/includes/frontend/header.php';
require_once '/var/www/src/includes/frontend/navbar.php';

// Lấy sản phẩm nổi bật (mới nhất, còn hàng)
$sqlFeatured = "
    SELECT
        p.ProductID,
        p.ProductName,
        p.Price,
        c.CategoryName,
        (
            SELECT pi.ImageFile
            FROM product_images pi
            WHERE pi.ProductID = p.ProductID
              AND pi.IsPrimary = 1
            LIMIT 1
        ) AS ImageFile
    FROM products p
    INNER JOIN categories c ON p.CategoryID = c.CategoryID
    WHERE p.IsActive = 1 AND p.StockQuantity > 0
    ORDER BY p.ProductID DESC
    LIMIT 8
";
$featuredResult = $conn->query($sqlFeatured);

// Đếm tổng sản phẩm
$totalRow = $conn->query("SELECT COUNT(*) AS total FROM products WHERE IsActive = 1")->fetch_assoc();
$totalProducts = (int) $totalRow['total'];

// Đếm danh mục
$totalCatRow = $conn->query("SELECT COUNT(*) AS total FROM categories")->fetch_assoc();
$totalCategories = (int) $totalCatRow['total'];
?>

<!-- Hero Banner -->
<div class="hero-banner text-white py-5">
    <div class="container text-center py-4">
        <div class="mb-3" style="font-size: 4rem;">
            <i class="bi bi-speaker-fill"></i>
        </div>
        <h1 class="display-5 fw-bold mb-3">Tiệm Loa JBL</h1>
        <p class="lead mb-4 text-white-50">
            Chuyên cung cấp loa, amply và thiết bị âm thanh chính hãng<br>
            JBL &bull; Sony &bull; Bose &bull; Marshall &bull; Harman Kardon
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="/products.php" class="btn btn-warning btn-lg px-4 fw-semibold">
                <i class="bi bi-speaker me-2"></i>Xem sản phẩm
            </a>
            <a href="/cart.php" class="btn btn-outline-light btn-lg px-4">
                <i class="bi bi-cart me-2"></i>Giỏ hàng
            </a>
        </div>
    </div>
</div>

<!-- Thống kê nhanh -->
<div class="bg-warning py-3">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4"><?= $totalProducts ?>+</div>
                <div class="small">Sản phẩm</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4"><?= $totalCategories ?>+</div>
                <div class="small">Danh mục</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4">100%</div>
                <div class="small">Hàng chính hãng</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4">24/7</div>
                <div class="small">Hỗ trợ khách hàng</div>
            </div>
        </div>
    </div>
</div>

<!-- Sản phẩm nổi bật -->
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-stars me-2 text-warning"></i>Sản phẩm mới nhất
        </h2>
        <a href="/products.php" class="btn btn-outline-dark btn-sm">
            Xem tất cả <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-4">
        <?php if ($featuredResult && $featuredResult->num_rows > 0): ?>
            <?php while ($row = $featuredResult->fetch_assoc()): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
                        <?php
                        $imagePath = !empty($row['ImageFile'])
                            ? '/uploads/products/' . htmlspecialchars($row['ImageFile'])
                            : 'https://via.placeholder.com/300x200?text=Loa';
                        ?>
                        <div class="bg-light text-center" style="height: 200px;">
                            <img
                                src="<?= $imagePath ?>"
                                class="w-100 h-100"
                                style="object-fit: contain; padding: 12px;"
                                alt="<?= htmlspecialchars($row['ProductName']) ?>"
                            >
                        </div>
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary mb-2 align-self-start small">
                                <?= htmlspecialchars($row['CategoryName']) ?>
                            </span>
                            <h6 class="card-title fw-semibold mb-2" style="font-size: 0.95rem;">
                                <?= htmlspecialchars($row['ProductName']) ?>
                            </h6>
                            <p class="text-danger fw-bold mb-3">
                                <?= number_format((float)$row['Price'], 0, ',', '.') ?> đ
                            </p>
                            <div class="mt-auto">
                                <a href="/product-detail.php?id=<?= $row['ProductID'] ?>"
                                   class="btn btn-outline-dark btn-sm w-100">
                                    <i class="bi bi-eye me-1"></i>Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Chưa có sản phẩm nào.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Lý do chọn chúng tôi -->
<div class="bg-light py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Tại sao chọn Tiệm Loa JBL?</h2>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="mb-3 text-warning" style="font-size: 2.5rem;">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                    <h5 class="fw-bold">Hàng chính hãng 100%</h5>
                    <p class="text-muted mb-0">Tất cả sản phẩm đều có tem phân phối chính thức, đầy đủ hóa đơn và bảo hành theo hãng.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="mb-3 text-warning" style="font-size: 2.5rem;">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h5 class="fw-bold">Giao hàng toàn quốc</h5>
                    <p class="text-muted mb-0">Miễn phí vận chuyển cho đơn hàng từ 500.000đ. Đóng gói cẩn thận, an toàn trong quá trình vận chuyển.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="mb-3 text-warning" style="font-size: 2.5rem;">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h5 class="fw-bold">Tư vấn chuyên sâu</h5>
                    <p class="text-muted mb-0">Đội ngũ kỹ thuật viên am hiểu âm thanh, hỗ trợ chọn lựa thiết bị phù hợp nhu cầu và ngân sách.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($featuredResult)) $featuredResult->free();
require_once '/var/www/src/includes/frontend/footer.php';
?>
