<?php
session_start();
require_once "../classes/Product.php";

$product_obj = new Product();
$all_products = $product_obj->getAllProducts();
$has_products = ($all_products->num_rows > 0);

// Delete / Payment 通知を統一
$notice = $_SESSION['notice'] ?? null;
unset($_SESSION['notice']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand" style="margin-bottom: 80px;">
    <div class="container position-relative">

        <!-- 左：ホーム -->
        <a href="dashboard.php" class="navbar-brand">
            <h1 class="h3 mb-0">
                <i class="fa-solid fa-house"></i>
            </h1>
        </a>

        <!-- 中央：Welcome -->
        <span class="navbar-text position-absolute top-50 start-50 translate-middle fw-bold">
            Welcome, <?= $_SESSION['username'] ?>
        </span>

        <!-- 右：ログアウト -->
        <form action="../actions/logout.php" method="post" class="ms-auto">
            <button type="submit" class="bg-transparent border-0 text-danger fs-5">
                <i class="fa-solid fa-user-xmark"></i>
            </button>
        </form>

    </div>
</nav>

<div class="container pt-5">

    <!-- 通知表示 -->
    <?php if ($notice): ?>
        <div class="p-3 mb-4 rounded fw-bold text-center
            <?= $notice['type'] === 'success' ? 'bg-success text-white' : 'bg-danger text-white' ?>">
            <?= htmlspecialchars($notice['message']) ?>
        </div>
    <?php endif; ?>

    <!-- Add Product ボタン -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Product List</h2>

        <a href="add-product.php" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add Product
        </a>
    </div>

    <?php if($has_products): ?>
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Edit</th>
                    <th>Delete</th>
                    <th>Buy</th>
                </tr>
            </thead>
            <tbody>
            <?php while($product = $all_products->fetch_assoc()): ?>
                <tr>
                    <td><?= $product['id'] ?></td>
                    <td><?= htmlspecialchars($product['product_name']) ?></td>
                    <td>$<?= number_format($product['price'], 1) ?></td>
                    <td><?= $product['quantity'] ?></td>
                    <td>
                        <a href="edit-product.php?id=<?= $product['id'] ?>" class="btn btn-warning">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </a>
                    </td>
                    <td>
                        <form action="../actions/delete-product.php" method="post">
                            <input type="hidden" name="id" value="<?= $product['id'] ?>">
                            <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Delete this product?')">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    </td>
                    <td>
                        <a href="buy-product.php?id=<?= $product['id'] ?>" class="btn btn-success">
                            <i class="fa-solid fa-cash-register"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="text-center p-4 bg-black text-danger rounded" style="height: 300px;">
            <h4 class="fw-bold mb-3">No Records Found</h4>
            <i class="fa-regular fa-circle-xmark fa-5x"></i>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
