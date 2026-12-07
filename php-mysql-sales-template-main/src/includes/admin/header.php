<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($pageTitle ?? 'Quản trị - Tiệm Loa JBL') ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

    <style>
        body { background-color: #f4f6f9; }
        .admin-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
        }
    </style>
</head>

<body>

<div class="admin-header p-4 text-white text-center shadow">
    <h1 class="h3 mb-1">
        <i class="bi bi-speaker-fill me-2"></i>Tiệm Loa JBL
    </h1>
    <p class="mb-0 small text-white-50">Hệ thống quản trị cửa hàng</p>
</div>