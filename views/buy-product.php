<?php
session_start();
require_once "../classes/Product.php";

$product_obj = new Product();

// GETから商品IDを取得
$product_id = $_GET['id'] ?? null;

if (!$product_id) die('Product ID is required.');

$product = $product_obj->getProduct($product_id);
if (!$product) die('Product not found.');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buy Product</title>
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
        <h1 class="text-center text-success mb-3">
            <i class="fa-solid fa-cash-register"></i> Buy Product
        </h1>

        <form action="payment.php" method="get">

            <!-- Product Name -->
            <div class="mb-3">
                <label class="form-label fw-bold fs-5">Product Name</label>
                <div class="p-2 fw-bold fs-3"><?= htmlspecialchars($product['product_name']) ?></div>
            </div>

            <!-- Price & Stocks -->
            <div class="row mb-3">
                <div class="col">
                    <label class="form-label fw-bold fs-5">Price</label>
                    <div class="p-2 fw-bold fs-3">$<?= number_format($product['price'], 1) ?></div>
                </div>
                <div class="col">
                    <label class="form-label fw-bold fs-5">Stocks Left</label>
                    <div class="p-2 fw-bold fs-3"><?= $product['quantity'] ?></div>
                </div>
            </div>

            <!-- Buy Quantity -->
            <div class="row mb-3">
                <div class="col-12 d-flex flex-column align-items-center">
                    <label for="quantity" class="form-label fw-bold fs-5 w-100">Buy Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="form-control text-center fw-bold fs-3" 
                           style="width:70%;" required
                           min="1" max="<?= $product['quantity'] ?>" value="1">
                </div>
            </div>

            <input type="hidden" name="id" value="<?= $product['id'] ?>">

            <button type="submit" class="btn btn-success w-100">Next</button>
        </form>
    </div>
</div>
</body>
</html>
