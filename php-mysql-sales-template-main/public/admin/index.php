<?php
$pageTitle = 'Tổng quan - Quản trị Tiệm Loa';

require_once '/var/www/src/config/database.php';

// Thống kê tổng quan
$totalProducts  = (int) $conn->query("SELECT COUNT(*) AS n FROM products WHERE IsActive = 1")->fetch_assoc()['n'];
$totalInactive  = (int) $conn->query("SELECT COUNT(*) AS n FROM products WHERE IsActive = 0")->fetch_assoc()['n'];
$totalCategories = (int) $conn->query("SELECT COUNT(*) AS n FROM categories")->fetch_assoc()['n'];
$totalShippers  = (int) $conn->query("SELECT COUNT(*) AS n FROM shippers")->fetch_assoc()['n'];

// Sản phẩm sắp hết hàng (tồn kho <= 5)
$lowStockResult = $conn->query("
    SELECT p.ProductName, p.StockQuantity, c.CategoryName
    FROM products p
    INNER JOIN categories c ON p.CategoryID = c.CategoryID
    WHERE p.IsActive = 1 AND p.StockQuantity <= 5
    ORDER BY p.StockQuantity ASC
    LIMIT 10
");

require_once '/var/www/src/includes/admin/header.php';
require_once '/var/www/src/includes/admin/navbar.php';
?>

<div class="container py-4">

    <h2 class="fw-bold mb-4">
        <i class="bi bi-speedometer2 me-2 text-warning"></i>Tổng quan cửa hàng
    </h2>

    <!-- Thẻ thống kê -->
    <div class="row g-4 mb-5">

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 text-center p-3"
                 style="border-left: 4px solid #0f3460 !important; border-left-width: 4px;">
                <div class="text-primary mb-2" style="font-size: 2.2rem;">
                    <i class="bi bi-speaker-fill"></i>
                </div>
                <div class="display-6 fw-bold"><?= $totalProducts ?></div>
                <div class="text-muted small">Sản phẩm đang bán</div>
                <a href="/admin/products/" class="stretched-link"></a>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 text-center p-3">
                <div class="text-secondary mb-2" style="font-size: 2.2rem;">
                    <i class="bi bi-speaker"></i>
                </div>
                <div class="display-6 fw-bold"><?= $totalInactive ?></div>
                <div class="text-muted small">Sản phẩm ngừng bán</div>
                <a href="/admin/products/" class="stretched-link"></a>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 text-center p-3">
                <div class="text-warning mb-2" style="font-size: 2.2rem;">
                    <i class="bi bi-tags-fill"></i>
                </div>
                <div class="display-6 fw-bold"><?= $totalCategories ?></div>
                <div class="text-muted small">Danh mục</div>
                <a href="/admin/categories/" class="stretched-link"></a>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 text-center p-3">
                <div class="text-success mb-2" style="font-size: 2.2rem;">
                    <i class="bi bi-truck"></i>
                </div>
                <div class="display-6 fw-bold"><?= $totalShippers ?></div>
                <div class="text-muted small">Người giao hàng</div>
                <a href="/admin/shippers/" class="stretched-link"></a>
            </div>
        </div>

    </div>

    <!-- Truy cập nhanh -->
    <div class="row g-3 mb-5">
        <div class="col-12">
            <h5 class="fw-semibold mb-3">
                <i class="bi bi-lightning-fill me-2 text-warning"></i>Truy cập nhanh
            </h5>
        </div>
        <div class="col-auto">
            <a href="/admin/products/create.php" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Thêm sản phẩm mới
            </a>
        </div>
        <div class="col-auto">
            <a href="/admin/categories/create.php" class="btn btn-outline-secondary">
                <i class="bi bi-plus-circle me-1"></i>Thêm danh mục
            </a>
        </div>
        <div class="col-auto">
            <a href="/admin/products/" class="btn btn-outline-secondary">
                <i class="bi bi-list-ul me-1"></i>Danh sách sản phẩm
            </a>
        </div>
    </div>

    <!-- Cảnh báo hàng sắp hết -->
    <?php if ($lowStockResult && $lowStockResult->num_rows > 0): ?>
        <div class="card border-warning shadow-sm mb-4">
            <div class="card-header bg-warning text-dark fw-semibold">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Sản phẩm sắp hết hàng (tồn kho &le; 5)
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th class="text-center">Tồn kho</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $lowStockResult->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-3"><?= htmlspecialchars($row['ProductName']) ?></td>
                                    <td><?= htmlspecialchars($row['CategoryName']) ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $row['StockQuantity'] == 0 ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                            <?= (int) $row['StockQuantity'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php
if (isset($lowStockResult)) $lowStockResult->free();
require_once '/var/www/src/includes/admin/footer.php';
$conn->close();
?>
