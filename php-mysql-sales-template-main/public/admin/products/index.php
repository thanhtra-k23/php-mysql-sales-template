<?php
$pageTitle = 'Quản lý sản phẩm';
require_once '/var/www/src/config/database.php';

$sql = "
    SELECT
        p.ProductID,
        p.ProductCode,
        p.ProductName,
        p.Unit,
        p.Price,
        p.StockQuantity,
        p.IsActive,
        c.CategoryName,
        s.SupplierName,
        pi.ImageFile
    FROM products AS p
    INNER JOIN categories AS c ON p.CategoryID = c.CategoryID
    INNER JOIN suppliers  AS s ON p.SupplierID  = s.SupplierID
    LEFT  JOIN product_images AS pi
           ON pi.ProductID = p.ProductID AND pi.IsPrimary = 1
    ORDER BY p.ProductID DESC
";
$result = $conn->query($sql);

require_once '/var/www/src/includes/admin/header.php';
require_once '/var/www/src/includes/admin/navbar.php';
?>

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-speaker me-2 text-warning"></i>Danh sách sản phẩm
        </h2>
        <a href="/admin/products/create.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Thêm sản phẩm
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead style="background-color: #16213e; color: #fff;">
                    <tr>
                        <th class="ps-3" style="width:90px;">Ảnh</th>
                        <th>Mã SP</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Nhà cung cấp</th>
                        <th class="text-end">Giá</th>
                        <th class="text-center">Tồn kho</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center pe-3">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($p = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-3">
                            <?php if (!empty($p['ImageFile'])): ?>
                                <img
                                    src="/uploads/products/<?= htmlspecialchars($p['ImageFile']) ?>"
                                    alt="<?= htmlspecialchars($p['ProductName']) ?>"
                                    width="70" height="70"
                                    style="object-fit:contain; border-radius:6px; background:#f8f9fa;"
                                >
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center bg-light rounded"
                                     style="width:70px;height:70px;color:#adb5bd;font-size:1.8rem;">
                                    <i class="bi bi-image"></i>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td><code><?= htmlspecialchars($p['ProductCode']) ?></code></td>

                        <td class="fw-semibold"><?= htmlspecialchars($p['ProductName']) ?></td>

                        <td>
                            <span class="badge bg-secondary">
                                <?= htmlspecialchars($p['CategoryName']) ?>
                            </span>
                        </td>

                        <td class="text-muted small"><?= htmlspecialchars($p['SupplierName']) ?></td>

                        <td class="text-end fw-semibold text-danger">
                            <?= number_format((float)$p['Price'], 0, ',', '.') ?>đ
                        </td>

                        <td class="text-center">
                            <?php $stock = (int)$p['StockQuantity']; ?>
                            <span class="badge <?= $stock === 0 ? 'bg-danger' : ($stock <= 5 ? 'bg-warning text-dark' : 'bg-success') ?>">
                                <?= $stock ?>
                            </span>
                        </td>

                        <td class="text-center">
                            <?php if ((int)$p['IsActive'] === 1): ?>
                                <span class="badge bg-success">Đang bán</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Ngừng bán</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center pe-3">
                            <a href="/admin/products/edit.php?id=<?= $p['ProductID'] ?>"
                               class="btn btn-sm btn-warning me-1" title="Chỉnh sửa">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="/admin/products/delete.php" method="post" class="d-inline"
                                  onsubmit="return confirm('Xóa sản phẩm «<?= htmlspecialchars($p['ProductName'], ENT_QUOTES) ?>»?');">
                                <input type="hidden" name="id" value="<?= $p['ProductID'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Chưa có sản phẩm nào. <a href="/admin/products/create.php">Thêm ngay</a>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

<?php
if (isset($result)) $result->free();
require_once '/var/www/src/includes/admin/footer.php';
$conn->close();
?>
