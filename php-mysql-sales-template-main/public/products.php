<?php
require_once '/var/www/src/config/session.php';
require_once '/var/www/src/config/database.php';

// Lấy danh mục
$categoryResult = $conn->query("SELECT CategoryID, CategoryName FROM categories ORDER BY CategoryName");
$categories = $categoryResult->fetch_all(MYSQLI_ASSOC);
$categoryResult->free();

// Tham số tìm kiếm
$keyword    = trim($_GET['keyword']     ?? '');
$categoryID = (int)($_GET['category_id'] ?? 0);

// Phân trang
$itemsPerPage = 8;
$page         = max(1, (int)($_GET['page'] ?? 1));
$searchKw     = '%' . $keyword . '%';

// Đếm tổng
$sqlCount  = "SELECT COUNT(*) AS n FROM products p INNER JOIN categories c ON p.CategoryID = c.CategoryID WHERE p.IsActive = 1";
$params    = [];
$types     = '';

if ($categoryID > 0) { $sqlCount .= " AND p.CategoryID = ?"; $params[] = $categoryID; $types .= 'i'; }
if ($keyword !== '') { $sqlCount .= " AND (p.ProductName LIKE ? OR p.ProductCode LIKE ?)"; $params[] = $searchKw; $params[] = $searchKw; $types .= 'ss'; }

$stC = $conn->prepare($sqlCount);
if ($params) $stC->bind_param($types, ...$params);
$stC->execute();
$total = (int)$stC->get_result()->fetch_assoc()['n'];
$stC->close();

$totalPages = max(1, (int)ceil($total / $itemsPerPage));
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $itemsPerPage;

// Lấy sản phẩm
$sql   = "
    SELECT p.ProductID, p.ProductName, p.Price, p.StockQuantity,
           c.CategoryName,
           (SELECT pi.ImageFile FROM product_images pi
            WHERE pi.ProductID = p.ProductID AND pi.IsPrimary = 1 LIMIT 1) AS ImageFile
    FROM products p
    INNER JOIN categories c ON p.CategoryID = c.CategoryID
    WHERE p.IsActive = 1
";
$p2    = $params;
$t2    = $types;

if ($categoryID > 0) { $sql .= " AND p.CategoryID = ?"; }
if ($keyword !== '')  { $sql .= " AND (p.ProductName LIKE ? OR p.ProductCode LIKE ?)"; }

$sql .= " ORDER BY p.ProductID DESC LIMIT ? OFFSET ?";
$p2[] = $itemsPerPage; $p2[] = $offset; $t2 .= 'ii';

$stP = $conn->prepare($sql);
$stP->bind_param($t2, ...$p2);
$stP->execute();
$result = $stP->get_result();

$pageTitle = 'Sản phẩm - Tiệm Loa JBL';
require_once '/var/www/src/includes/frontend/header.php';
require_once '/var/www/src/includes/frontend/navbar.php';
?>

<div class="container my-5">

    <!-- Tiêu đề trang -->
    <div class="mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-speaker me-2"></i>Sản phẩm loa & âm thanh
        </h2>
        <p class="text-muted mb-0">Hàng chính hãng, bảo hành đầy đủ</p>
    </div>

    <!-- Thanh tìm kiếm -->
    <form method="GET" action="products.php" class="card border-0 shadow-sm p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Tìm kiếm</label>
                <input type="text" name="keyword" class="form-control"
                       placeholder="Nhập tên hoặc mã sản phẩm..."
                       value="<?= htmlspecialchars($keyword) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Danh mục</label>
                <select name="category_id" class="form-select">
                    <option value="0">-- Tất cả danh mục --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['CategoryID'] ?>"
                            <?= $categoryID === (int)$cat['CategoryID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['CategoryName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-50">
                    <i class="bi bi-search me-1"></i>Tìm
                </button>
                <a href="products.php" class="btn btn-outline-secondary w-50">
                    <i class="bi bi-x-lg me-1"></i>Xóa lọc
                </a>
            </div>
        </div>
    </form>

    <!-- Kết quả -->
    <p class="text-muted small mb-3">
        Tìm thấy <strong><?= $total ?></strong> sản phẩm
        <?= $keyword ? ' cho "<em>' . htmlspecialchars($keyword) . '</em>"' : '' ?>
    </p>

    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">

                        <a href="/product-detail.php?id=<?= $row['ProductID'] ?>" class="text-decoration-none">
                            <div class="bg-light text-center" style="height:200px;">
                                <?php
                                $img = !empty($row['ImageFile'])
                                    ? '/uploads/products/' . htmlspecialchars($row['ImageFile'])
                                    : 'https://via.placeholder.com/300x200?text=Loa';
                                ?>
                                <img src="<?= $img ?>"
                                     class="w-100 h-100"
                                     style="object-fit:contain; padding:10px;"
                                     alt="<?= htmlspecialchars($row['ProductName']) ?>">
                            </div>
                        </a>

                        <div class="card-body d-flex flex-column p-3">
                            <span class="badge bg-secondary mb-2 align-self-start small">
                                <?= htmlspecialchars($row['CategoryName']) ?>
                            </span>

                            <h6 class="card-title fw-semibold mb-2 lh-sm" style="font-size:.92rem;">
                                <a href="/product-detail.php?id=<?= $row['ProductID'] ?>"
                                   class="text-dark text-decoration-none">
                                    <?= htmlspecialchars($row['ProductName']) ?>
                                </a>
                            </h6>

                            <p class="text-danger fw-bold mb-1" style="font-size:1.05rem;">
                                <?= number_format((float)$row['Price'], 0, ',', '.') ?>đ
                            </p>

                            <?php $stock = (int)$row['StockQuantity']; ?>
                            <p class="small mb-3 <?= $stock === 0 ? 'text-danger' : 'text-success' ?>">
                                <i class="bi bi-<?= $stock === 0 ? 'x-circle' : 'check-circle' ?> me-1"></i>
                                <?= $stock === 0 ? 'Hết hàng' : "Còn $stock sản phẩm" ?>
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
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-search fs-1 d-block mb-3"></i>
                    <p class="fs-5">Không tìm thấy sản phẩm nào phù hợp.</p>
                    <a href="products.php" class="btn btn-outline-dark">Xem tất cả sản phẩm</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Phân trang -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-5" aria-label="Phân trang">
            <ul class="pagination justify-content-center flex-wrap">

                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(['keyword'=>$keyword,'category_id'=>$categoryID,'page'=>$page-1]) ?>">
                        &laquo;
                    </a>
                </li>

                <?php for ($pn = 1; $pn <= $totalPages; $pn++): ?>
                    <li class="page-item <?= $pn === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(['keyword'=>$keyword,'category_id'=>$categoryID,'page'=>$pn]) ?>">
                            <?= $pn ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(['keyword'=>$keyword,'category_id'=>$categoryID,'page'=>$page+1]) ?>">
                        &raquo;
                    </a>
                </li>

            </ul>
        </nav>
    <?php endif; ?>

</div>

<?php
if (isset($result)) $result->free();
if (isset($stP))    $stP->close();
require_once '/var/www/src/includes/frontend/footer.php';
?>
