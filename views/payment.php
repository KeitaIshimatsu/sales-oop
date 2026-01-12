<?php
session_start();
require_once "../classes/Product.php";

$product_obj = new Product();

// GETで渡された値を取得（Buy Productから）
$product_id = $_GET['id'] ?? null;
$quantity   = $_GET['quantity'] ?? 1;

if (!$product_id) {
    die('Product ID is required.');
}

$product = $product_obj->getProduct($product_id);
if (!$product) {
    die('Product not found.');
}

// 合計金額
$total_price = $product['price'] * $quantity;

// POSTで送信されている場合、支払いチェック
$payment_error = '';
$change = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment = floatval($_POST['payment'] ?? 0);

    if ($payment < $total_price) {
        $payment_error = "Payment insufficient. You need $" . number_format($total_price - $payment, 1) . " more.";
    } else {
        $change = $payment - $total_price;

        // 在庫を更新
        $new_quantity = $product['quantity'] - $quantity;
        $product_obj->updateProduct([
            'id' => $product_id,
            'product_name' => $product['product_name'],
            'price' => $product['price'],
            'quantity' => $new_quantity
        ]);

        // 通知をセッションに保存（Dashboard用）
        $_SESSION['notice'] = [
            'type' => 'success', // 緑色
            'message' => "Purchased {$quantity} x {$product['product_name']}. Paid: $$payment" .
                         ($change > 0 ? ". Change: $$change" : "")
        ];

        // Dashboardへリダイレクト
        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment</title>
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
            <i class="fa-solid fa-cash-register"></i> Payment
        </h1>

        <?php if ($payment_error): ?>
            <div class="p-3 text-center text-danger fw-bold bg-light mb-3 rounded">
                <?= htmlspecialchars($payment_error) ?>
            </div>
        <?php endif; ?>

        <form method="post">

            <!-- Product Name -->
            <div class="mb-3">
                <label class="form-label fw-bold fs-5">Product Name</label>
                <div class="p-2 fw-bold fs-3"><?= htmlspecialchars($product['product_name']) ?></div>
            </div>

            <div class="row mb-3">
                <!-- Total Price -->
                <div class="col">
                    <label class="form-label fw-bold fs-5">Total Price</label>
                    <div class="p-2 fw-bold fs-3">$<?= number_format($total_price, 1) ?></div>
                </div>

                <!-- Quantity -->
                <div class="col">
                    <label class="form-label fw-bold fs-5">Quantity</label>
                    <div class="p-2 fw-bold fs-3"><?= $quantity ?></div>
                </div>

            

            <!-- Payment Input -->
            <div class="mb-3">
                <label for="payment" class="form-label fw-bold fs-5">Payment</label>
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" name="payment" id="payment" class="form-control fw-bold fs-3" style="width:70%;" min="<?= $total_price ?>" value="<?= $total_price ?>" required>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100">Pay</button>
        </form>
    </div>
</div>
</body>
</html>
