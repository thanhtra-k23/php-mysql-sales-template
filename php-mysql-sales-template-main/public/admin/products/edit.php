<?php
$pageTitle = 'Chỉnh sửa sản phẩm';
require_once '/var/www/src/config/database.php';

$productID = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($productID <= 0) { header('Location: /admin/products/'); exit; }

// Lấy sản phẩm
$sp = $conn->prepare("SELECT * FROM products WHERE ProductID = ?");
$sp->bind_param('i', $productID);
$sp->execute();
$product = $sp->get_result()->fetch_assoc();
$sp->close();
if (!$product) { header('Location: /admin/products/'); exit; }

// Dropdown
$categories = $conn->query("SELECT CategoryID, CategoryName FROM categories ORDER BY CategoryName");
$suppliers  = $conn->query("SELECT SupplierID, SupplierName FROM suppliers ORDER BY SupplierName");

$errors = [];

// -------------------------------------------------------
// Hàm sắp xếp lại ảnh & đảm bảo luôn có IsPrimary = 1
// -------------------------------------------------------
function reorderImages($conn, $productID) {
    $st = $conn->prepare("SELECT ProductImageID FROM product_images WHERE ProductID = ? ORDER BY SortOrder ASC, ProductImageID ASC");
    $st->bind_param('i', $productID);
    $st->execute();
    $images = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $st->close();
    if (empty($images)) return;

    // Reset IsPrimary
    $r = $conn->prepare("UPDATE product_images SET IsPrimary = 0 WHERE ProductID = ?");
    $r->bind_param('i', $productID); $r->execute(); $r->close();

    // Cập nhật SortOrder
    $u = $conn->prepare("UPDATE product_images SET SortOrder = ? WHERE ProductImageID = ?");
    foreach ($images as $i => $img) {
        $so = $i + 1;
        $u->bind_param('ii', $so, $img['ProductImageID']);
        $u->execute();
    }
    $u->close();

    // Đặt ảnh đầu tiên là Primary
    $p = $conn->prepare("UPDATE product_images SET IsPrimary = 1 WHERE ProductID = ? AND SortOrder = 1");
    $p->bind_param('i', $productID); $p->execute(); $p->close();
}

// -------------------------------------------------------
// Xử lý POST
// -------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    // Đặt ảnh chính
    if ($action === 'set_primary') {
        $imgId = (int)($_POST['image_id'] ?? 0);
        if ($imgId > 0) {
            $r = $conn->prepare("UPDATE product_images SET IsPrimary = 0 WHERE ProductID = ?");
            $r->bind_param('i', $productID); $r->execute(); $r->close();
            $s = $conn->prepare("UPDATE product_images SET IsPrimary = 1 WHERE ProductImageID = ? AND ProductID = ?");
            $s->bind_param('ii', $imgId, $productID); $s->execute(); $s->close();
        }
        header("Location: /admin/products/edit.php?id=$productID"); exit;
    }

    // Xóa ảnh
    if ($action === 'delete_image') {
        $imgId = (int)($_POST['image_id'] ?? 0);
        if ($imgId > 0) {
            $sf = $conn->prepare("SELECT ImageFile FROM product_images WHERE ProductImageID = ? AND ProductID = ?");
            $sf->bind_param('ii', $imgId, $productID);
            $sf->execute();
            $row = $sf->get_result()->fetch_assoc();
            $sf->close();

            if ($row) {
                $d = $conn->prepare("DELETE FROM product_images WHERE ProductImageID = ?");
                $d->bind_param('i', $imgId); $d->execute(); $d->close();

                // Chỉ xóa file do người dùng upload (tiền tố "product-")
                $filePath = '/var/www/html/uploads/products/' . $row['ImageFile'];
                if (file_exists($filePath) && str_starts_with($row['ImageFile'], 'product-')) {
                    unlink($filePath);
                }
                reorderImages($conn, $productID);
            }
        }
        header("Location: /admin/products/edit.php?id=$productID"); exit;
    }

    // Cập nhật thông tin + upload ảnh mới
    if ($action === '') {
        $productCode   = trim($_POST['product_code']   ?? '');
        $productName   = trim($_POST['product_name']   ?? '');
        $description   = trim($_POST['description']    ?? '');
        $unit          = trim($_POST['unit']           ?? 'Cái');
        $price         = (float)($_POST['price']        ?? 0);
        $stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
        $isActive      = isset($_POST['is_active']) ? 1 : 0;
        $categoryID    = (int)($_POST['category_id']    ?? 0);
        $supplierID    = (int)($_POST['supplier_id']    ?? 0);

        if ($productCode === '') $errors[] = 'Vui lòng nhập mã sản phẩm.';
        if ($productName === '') $errors[] = 'Vui lòng nhập tên sản phẩm.';
        if ($categoryID <= 0)   $errors[] = 'Vui lòng chọn danh mục.';
        if ($supplierID <= 0)   $errors[] = 'Vui lòng chọn nhà cung cấp.';

        if (empty($errors)) {
            $su2 = $conn->prepare("
                UPDATE products SET
                    ProductCode = ?, ProductName = ?, Description = ?, Unit = ?,
                    Price = ?, StockQuantity = ?, IsActive = ?,
                    SupplierID = ?, CategoryID = ?
                WHERE ProductID = ?
            ");
            $su2->bind_param(
                'ssssdiiiii',
                $productCode, $productName, $description, $unit,
                $price, $stockQuantity, $isActive,
                $supplierID, $categoryID, $productID
            );

            if ($su2->execute()) {
                $su2->close();

                // Upload ảnh mới
                if (!empty($_FILES['product_images']['name'][0])) {
                    $uploadDir    = '/var/www/html/uploads/products/';
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

                    $mx = $conn->prepare("SELECT COALESCE(MAX(SortOrder),0) AS m FROM product_images WHERE ProductID = ?");
                    $mx->bind_param('i', $productID); $mx->execute();
                    $sortOrder = (int)$mx->get_result()->fetch_assoc()['m'];
                    $mx->close();

                    foreach ($_FILES['product_images']['tmp_name'] as $k => $tmp) {
                        if ($_FILES['product_images']['error'][$k] !== UPLOAD_ERR_OK) continue;
                        $mime = mime_content_type($tmp);
                        if (!in_array($mime, $allowedTypes)) continue;
                        $ext     = strtolower(pathinfo($_FILES['product_images']['name'][$k], PATHINFO_EXTENSION));
                        $newName = 'product-' . bin2hex(random_bytes(8)) . '.' . $ext;
                        if (move_uploaded_file($tmp, $uploadDir . $newName)) {
                            $sortOrder++;
                            $si = $conn->prepare("INSERT INTO product_images (ProductID, ImageFile, IsPrimary, SortOrder) VALUES (?, ?, 0, ?)");
                            $si->bind_param('isi', $productID, $newName, $sortOrder);
                            $si->execute(); $si->close();
                        }
                    }
                    reorderImages($conn, $productID);
                }

                header('Location: /admin/products/'); exit;
            }

            $errors[] = 'Lỗi khi lưu: ' . $su2->error;
            $su2->close();
        }
    }
}

// Lấy ảnh hiện tại
$si = $conn->prepare("SELECT * FROM product_images WHERE ProductID = ? ORDER BY SortOrder ASC");
$si->bind_param('i', $productID); $si->execute();
$productImages = $si->get_result()->fetch_all(MYSQLI_ASSOC);
$si->close();

$selCatID = (int)($_POST['category_id'] ?? $product['CategoryID']);
$selSupID = (int)($_POST['supplier_id'] ?? $product['SupplierID']);

require_once '/var/www/src/includes/admin/header.php';
require_once '/var/www/src/includes/admin/navbar.php';
?>

<div class="container py-4" style="max-width: 960px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-pencil-square me-2 text-warning"></i>Chỉnh sửa sản phẩm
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
                       value="<?= htmlspecialchars($_POST['product_code'] ?? $product['ProductCode']) ?>" required>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">
                    Tên sản phẩm <span class="text-danger">*</span>
                </label>
                <input type="text" name="product_name" class="form-control"
                       value="<?= htmlspecialchars($_POST['product_name'] ?? $product['ProductName']) ?>" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Danh mục <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['CategoryID'] ?>"
                            <?= $selCatID === (int)$cat['CategoryID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['CategoryName']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nhà cung cấp <span class="text-danger">*</span></label>
                <select name="supplier_id" class="form-select" required>
                    <option value="">-- Chọn nhà cung cấp --</option>
                    <?php while ($sup = $suppliers->fetch_assoc()): ?>
                        <option value="<?= $sup['SupplierID'] ?>"
                            <?= $selSupID === (int)$sup['SupplierID'] ? 'selected' : '' ?>>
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
                       value="<?= htmlspecialchars($_POST['unit'] ?? $product['Unit']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Giá bán (VNĐ)</label>
                <input type="number" name="price" class="form-control" min="0" step="1000"
                       value="<?= htmlspecialchars($_POST['price'] ?? $product['Price']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tồn kho</label>
                <input type="number" name="stock_quantity" class="form-control" min="0"
                       value="<?= htmlspecialchars($_POST['stock_quantity'] ?? $product['StockQuantity']) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Mô tả sản phẩm</label>
            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($_POST['description'] ?? $product['Description']) ?></textarea>
        </div>

        <div class="mb-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                       <?= (isset($_POST['is_active']) ? $_POST['is_active'] : $product['IsActive']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="isActive">Hiển thị & đang kinh doanh</label>
            </div>
        </div>

        <!-- QUẢN LÝ HÌNH ẢNH -->
        <h5 class="fw-semibold mb-3 pb-2 border-bottom">
            <i class="bi bi-images me-2 text-primary"></i>Hình ảnh sản phẩm
        </h5>

        <!-- Ảnh hiện tại -->
        <?php if (!empty($productImages)): ?>
            <div class="row g-3 mb-4">
                <?php foreach ($productImages as $img): ?>
                    <div class="col-6 col-md-3">
                        <div class="card h-100 border <?= $img['IsPrimary'] ? 'border-primary border-2' : '' ?> shadow-sm">
                            <div class="bg-light text-center" style="height:130px;">
                                <img src="/uploads/products/<?= htmlspecialchars($img['ImageFile']) ?>"
                                     class="w-100 h-100" style="object-fit:contain;padding:6px;"
                                     alt="Ảnh sản phẩm">
                            </div>
                            <div class="card-body p-2 text-center">
                                <?php if ($img['IsPrimary']): ?>
                                    <span class="badge bg-primary mb-2">
                                        <i class="bi bi-star-fill me-1"></i>Ảnh chính
                                    </span>
                                <?php else: ?>
                                    <form method="POST" class="mb-1">
                                        <input type="hidden" name="action" value="set_primary">
                                        <input type="hidden" name="image_id" value="<?= $img['ProductImageID'] ?>">
                                        <button class="btn btn-sm btn-outline-primary w-100">
                                            <i class="bi bi-star me-1"></i>Đặt làm chính
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <form method="POST"
                                      onsubmit="return confirm('Xóa ảnh này?');">
                                    <input type="hidden" name="action" value="delete_image">
                                    <input type="hidden" name="image_id" value="<?= $img['ProductImageID'] ?>">
                                    <button class="btn btn-sm btn-outline-danger w-100">
                                        <i class="bi bi-trash me-1"></i>Xóa
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted mb-3">Chưa có ảnh nào.</p>
        <?php endif; ?>

        <!-- Upload ảnh thêm -->
        <div class="mb-4">
            <label class="form-label fw-semibold">Thêm ảnh mới</label>
            <input type="file" name="product_images[]" class="form-control"
                   multiple accept="image/jpeg,image/png,image/webp" id="imageInput">
            <div id="imagePreview" class="row g-2 mt-2"></div>
        </div>

        <div class="d-flex justify-content-between pt-3 border-top">
            <a href="/admin/products/" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i>Hủy
            </a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-circle me-1"></i>Lưu thay đổi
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
                        ${i === 0 ? '<div class="small mt-1"><span class="badge bg-primary">Ảnh chính</span></div>' : ''}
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
