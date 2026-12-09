<?php
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sản phẩm | Shop MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6fb; }
        .topbar { background: linear-gradient(120deg,#1769aa,#5138a5); }
        .card { border: 0; border-radius: 16px; box-shadow: 0 8px 28px rgba(31,45,61,.07); }
        .card-header { background: white; border-bottom: 1px solid #edf0f5; font-weight: 700; }
        .btn { border-radius: 9px; }
        .table thead th { background: #edf4fb; white-space: nowrap; }
        .price { color: #16834a; font-weight: 700; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark topbar">
    <div class="container">
        <span class="navbar-brand fw-bold">🛍️ SHOP MVC</span>
        <span class="text-white">Quản lý sản phẩm theo danh mục</span>
    </div>
</nav>

<main class="container py-4">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Quản lý sản phẩm</h2>
        <p class="text-secondary mb-0">Thêm mới, xem danh sách, lọc và xóa sản phẩm.</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= e($messageType) ?> alert-dismissible fade show" role="alert">
            <?= e($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <section class="card h-100">
                <div class="card-header py-3">➕ Thêm sản phẩm mới</div>
                <div class="card-body">
                    <form action="index.php?action=store" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <div class="mb-3">
                            <label class="form-label">Tên sản phẩm</label>
                            <input class="form-control" type="text" name="name" maxlength="150" required placeholder="Ví dụ: Áo thun nam">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Giá (VNĐ)</label>
                            <input class="form-control" type="number" name="price" min="0" step="0.01" required placeholder="150000">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Số lượng</label>
                            <input class="form-control" type="number" name="quantity" min="0" step="1" required placeholder="20">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Danh mục</label>
                            <select class="form-select" name="category_id" required>
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= e($category['id']) ?>"><?= e($category['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Lưu sản phẩm</button>
                    </form>
                </div>
            </section>
        </div>

        <div class="col-lg-8">
            <section class="card">
                <div class="card-header py-3">🔎 Lọc sản phẩm theo danh mục</div>
                <div class="card-body">
                    <form action="index.php" method="get" class="row g-2 align-items-end">
                        <div class="col-sm-8">
                            <label class="form-label">Chọn danh mục</label>
                            <select class="form-select" name="category_id">
                                <option value="">Tất cả danh mục</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= e($category['id']) ?>" <?= (string)$categoryId === (string)$category['id'] ? 'selected' : '' ?>>
                                        <?= e($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-4 d-flex gap-2">
                            <button class="btn btn-outline-primary flex-fill" type="submit">Lọc</button>
                            <a class="btn btn-outline-secondary flex-fill" href="index.php">Bỏ lọc</a>
                        </div>
                    </form>
                </div>
            </section>

            <section class="card mt-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <span>📦 Danh sách sản phẩm</span>
                    <span class="badge text-bg-primary"><?= count($products) ?> sản phẩm</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th>Giá</th>
                                <th>SL</th>
                                <th class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!$products): ?>
                            <tr><td colspan="6" class="text-center text-secondary py-4">Chưa có sản phẩm phù hợp.</td></tr>
                        <?php else: ?>
                            <?php foreach ($products as $item): ?>
                                <tr>
                                    <td class="ps-3"><?= e($item['id']) ?></td>
                                    <td class="fw-semibold"><?= e($item['name']) ?></td>
                                    <td><span class="badge rounded-pill text-bg-light border"><?= e($item['category_name']) ?></span></td>
                                    <td class="price"><?= number_format((float)$item['price'], 0, ',', '.') ?> đ</td>
                                    <td><?= e($item['quantity']) ?></td>
                                    <td class="text-center">
                                        <form action="index.php?action=delete" method="post" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                            <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
    <p class="text-center text-secondary small mt-4">Bài thực hành PHP thuần • MVC • PDO • MySQL • Bootstrap 5</p>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
