<?php
session_start();
require_once "../classes/Product.php";

$product_obj = new Product();

// GETから商品IDを取得
$product_id = $_GET['id'] ?? null;

if(!$product_id){
    die('Product ID is required.');
}

$product = $product_obj->getProduct($product_id);

if(!$product){
    die('Product not found.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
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
                <button type="submit"
                        class="bg-transparent border-0 text-danger fs-5">
                    <i class="fa-solid fa-user-xmark"></i>
                </button>
            </form>

        </div>
    </nav>
<div class="vh-100 d-flex justify-content-center align-items-start pt-5">
    <div class="w-50">

        <h1 class="text-center text-warning mb-3">
            <i class="fa-regular fa-pen-to-square"></i> Edit Product
        </h1>

        <form action="../actions/edit-product.php" method="post">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">

            <div class="mb-3">
                <label for="product_name" class="form-label">Product Name</label>
                <input type="text" name="product_name" id="product-name" class="form-control" value="<?= htmlspecialchars($product['product_name']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" name="price" id="price" class="form-control" step="0.1" min="0" value="<?= $product['price'] ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" name="quantity" id="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
            </div>

            <button type="submit" class="btn btn-warning w-100">Edit</button>
        </form>

    </div>
</div>
</body>
</html>
