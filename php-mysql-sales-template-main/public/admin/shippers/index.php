<?php
$pageTitle = 'Quản lý người giao hàng';

require_once '/var/www/src/config/database.php';

$result = $conn->query("
    SELECT ShipperID, CompanyName, Phone
    FROM shippers
    ORDER BY ShipperID
");

require_once '/var/www/src/includes/admin/header.php';
require_once '/var/www/src/includes/admin/navbar.php';
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">
            <i class="bi bi-truck me-2 text-warning"></i>Quản lý người giao hàng
        </h2>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tên công ty vận chuyển</th>
                        <th>Số điện thoại</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($shipper = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $shipper['ShipperID'] ?></td>
                            <td><?= htmlspecialchars($shipper['CompanyName']) ?></td>
                            <td><?= htmlspecialchars($shipper['Phone'] ?? '') ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>Chưa có thông tin người giao hàng.
        </div>
    <?php endif; ?>

</div>

<?php
if (isset($result)) $result->free();
require_once '/var/www/src/includes/admin/footer.php';
$conn->close();
?>
