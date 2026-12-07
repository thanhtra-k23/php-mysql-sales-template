<?php
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>

<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background-color: #16213e;">

    <div class="container">

        <a class="navbar-brand fw-bold" href="/">
            <i class="bi bi-speaker-fill me-1"></i>Tiệm Loa JBL
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#frontendNavbar"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div
            class="collapse navbar-collapse"
            id="frontendNavbar"
        >

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/">
                        <i class="bi bi-house me-1"></i>Trang chủ
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/products.php">
                        <i class="bi bi-speaker me-1"></i>Sản phẩm
                    </a>
                </li>

            </ul>

            <!-- Nhóm tiện ích bên phải: Giỏ hàng & Quản trị -->
            <div class="d-flex gap-2">
                <a class="btn btn-outline-light btn-sm" href="/cart.php">
                    <i class="bi bi-cart me-1"></i>Giỏ hàng (<?= (int) $cartCount ?>)
                </a>

                <a class="btn btn-outline-warning btn-sm" href="/admin/">
                    <i class="bi bi-gear me-1"></i>Quản trị
                </a>
            </div>

        </div>

    </div>

</nav>