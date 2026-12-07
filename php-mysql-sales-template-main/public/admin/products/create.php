<?php
$pageTitle = 'Thêm sản phẩm mới';
require_once '/var/www/src/config/database.php';

$errors = [];

// Dữ liệu dropdown
$categories = $conn->query("SELECT CategoryID, CategoryName FROM categories ORDER BY CategoryName");
$suppliers  = $conn->query("SELECT SupplierID, SupplierName FROM suppliers ORDER BY SupplierName");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $productCode   = trim($_POST['product_code']   ?? '');
    $productName   = trim($_POST['product_name']   ?? '');
    $description   = trim($_POST['description']    ?? '');
    $unit          = trim($_POST['unit']           ?? 'Cái');
    $price         = (float)($_POST['price']        ?? 0);
    $stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
    $categoryID    = (int)($_POST['category_id']    ?? 0);
    $supplierID    = (int)($_POST['supplier_id']    ?? 0);
    $isActive      = isset($_POST['is_active']) ? 1 : 0;

    // Validation
    if ($productCode === '') $errors[] = 'Vui lòng nhập mã sản phẩm.';
    if ($productName === '') $errors[] = 'Vui lòng nhập tên sản phẩm.';
    if ($price < 0)          $errors[] = 'Giá không hợp lệ.';
    if ($stockQuantity < 0)  $errors[] = 'Số lượng tồn kho không hợp lệ.';
    if ($categoryID <= 0)    $errors[] = 'Vui lòng chọn danh mục.';
    if ($supplierID <= 0)    $errors[] = 'Vui lòng chọn nhà cung cấp.';

    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO products
                (ProductCode, ProductName, Description, Unit,
                 Price, StockQuantity, IsActive, SupplierID, CategoryID)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            'ssssdiiii',
            $productCode, $productName, $description, $unit,
            $price, $stockQuantity, $isActive, $supplierID, $categoryID
        );

        if ($stmt->execute()) {
            $newProductID = $conn->insert_id;
            $stmt->close();

            // Upload ảnh nếu có
            if (!empty($_FILES['product_images']['name'][0])) {
                $uploadDir    = '/var/www/html/uploads/products/';
                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                $sortOrder    = 1;

                foreach ($_FILES['product_images']['tmp_name'] as $k => $tmp) {
                    if ($_FILES['product_images']['error'][$k] !== UPLOAD_ERR_OK) continue;
                    $mime = mime_content_type($tmp);
                    if (!in_array($mime, $allowedTypes)) continue;

                    $ext     = strtolower(pathinfo($_FILES['product_images']['name'][$k], PATHINFO_EXTENSION));
                    $newName = 'product-' . bin2hex(random_bytes(8)) . '.' . $ext;

                    if (move_uploaded_file($tmp, $uploadDir . $newName)) {
                        $isPrimary = ($sortOrder === 1) ? 1 : 0;
                        $si = $conn->prepare("
                            INSERT INTO product_images (ProductID, ImageFile, IsPrimary, SortOrder)
                            VALUES (?, ?, ?, ?)
                        ");
                        $si->bind_param('isii', $newProductID, $newName, $isPrimary, $sortOrder);
                        $si->execute();
                        $si->close();
                        $sortOrder++;
                    }
                }
            }

            header('Location: /admin/products/');
            exit;
        }

        $errors[] = 'Lỗi khi lưu: ' . $stmt->error;
        $stmt->close();
    }
}

require_once '/var/www/src/includes/admin/header.php';
require_once '/var/www/src/includes/admin/navbar.php';
?>

<div class="container py-4" style="max-width: 860px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-plus-circle me-2 text-warning"></i>Thêm sản phẩm mới
        </h2>
        <a href="/admin/products/" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="card shadow-sm border-0 p-4">

        <!-- THÔNG TIN CƠ BẢN -->
        <h5 class="fw-semibold mb-3 pb-2 border-bottom">
            <i class="bi bi-info-circle me-2 text-primary"></i>Thông tin cơ bản
        </h5>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Mã sản phẩm <span class="text-danger">*</span>
                </label>
                <input type="text" name="product_code" class="form-control"
                       value="<?= htmlspecialchars($_POST['product_code'] ?? '') ?>"
                       placeholder="VD: JBL-BB3" required>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">
                    Tên sản phẩm <span class="text-danger">*</span>
                </label>
                <input type="text" name="product_name" class="form-control"
                       value="<?= htmlspecialchars($_POST['product_name'] ?? '') ?>"
                       placeholder="VD: Loa JBL Boombox 3" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Danh mục <span class="text-danger">*</span>
                </label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['CategoryID'] ?>"
                            <?= (isset($_POST['category_id']) && (int)$_POST['category_id'] === (int)$cat['CategoryID']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['CategoryName']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Nhà cung cấp <span class="text-danger">*</span>
                </label>
                <select name="supplier_id" class="form-select" required>
                    <option value="">-- Chọn nhà cung cấp --</option>
                    <?php while ($sup = $suppliers->fetch_assoc()): ?>
                        <option value="<?= $sup['SupplierID'] ?>"
                            <?= (isset($_POST['supplier_id']) && (int)$_POST['supplier_id'] === (int)$sup['SupplierID']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sup['SupplierName']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Đơn vị tính</label>
                <input type="text" name="unit" class="form-control"
                       value="<?= htmlspecialchars($_POST['unit'] ?? 'Cái') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Giá bán (VNĐ) <span class="text-danger">*</span>
                </label>
                <input type="number" name="price" class="form-control" min="0" step="1000"
                       value="<?= htmlspecialchars($_POST['price'] ?? '0') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tồn kho</label>
                <input type="number" name="stock_quantity" class="form-control" min="0"
                       value="<?= htmlspecialchars($_POST['stock_quantity'] ?? '0') ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Mô tả sản phẩm</label>
            <textarea name="description" class="form-control" rows="4"
                      placeholder="Mô tả chi tiết tính năng, thông số kỹ thuật của sản phẩm..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>

        <div class="mb-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active"
                       id="isActive" value="1"
                       <?= (!isset($_POST['is_active']) || $_POST['is_active']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="isActive">
                    Hiển thị & đang kinh doanh
                </label>
            </div>
        </div>

        <!-- HÌNH ẢNH -->
        <h5 class="fw-semibold mb-3 pb-2 border-bottom">
            <i class="bi bi-images me-2 text-primary"></i>Hình ảnh sản phẩm
        </h5>

        <div class="mb-4">
            <label class="form-label">
                Chọn ảnh <span class="text-muted small">(JPG, PNG, WEBP — ảnh đầu tiên là ảnh chính)</span>
            </label>
            <input type="file" name="product_images[]" class="form-control"
                   multiple accept="image/jpeg,image/png,image/webp"
                   id="imageInput">
            <!-- Preview ảnh trước khi upload -->
            <div id="imagePreview" class="row g-2 mt-2"></div>
        </div>

        <div class="d-flex justify-content-between pt-3 border-top">
            <a href="/admin/products/" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i>Hủy
            </a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-circle me-1"></i>Lưu sản phẩm
            </button>
        </div>

    </form>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function () {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    Array.from(this.files).forEach((file, i) => {
        const reader = new FileReader();
        reader.onload = e => {
            preview.innerHTML += `
                <div class="col-3">
                    <div class="card border-0 shadow-sm text-center p-1">
                        <img src="${e.target.result}" class="img-fluid rounded" style="height:100px;object-fit:contain;">
                        <div class="small text-muted mt-1">${i === 0 ? '<span class="badge bg-primary">Ảnh chính</span>' : ''}</div>
                    </div>
                </div>`;
        };
        reader.readAsDataURL(file);
    });
});
</script>

<?php
require_once '/var/www/src/includes/admin/footer.php';
$conn->close();
?>
