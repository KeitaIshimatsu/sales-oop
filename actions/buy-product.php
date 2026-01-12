<?php
session_start();
require_once "../classes/Product.php";

$product_obj = new Product();

// POSTで送信
$product_id = $_POST['id'] ?? null;
$buy_quantity = $_POST['buy-quantity'] ?? 0;
$payment_amount = $_POST['payment'] ?? 0;

if (!$product_id) die('Product ID is required.');

$product = $product_obj->getProduct($product_id);
if (!$product) die('Product not found.');

// 在庫チェック
if ($buy_quantity > $product['quantity']) {
    $_SESSION['notice'] = [
        'type' => 'danger',
        'message' => "Not enough stock. Available: {$product['quantity']}"
    ];
    header("Location: ../views/buy-product.php?id=$product_id");
    exit;
}

// 支払いチェック
$total_price = $product['price'] * $buy_quantity;
if ($payment_amount < $total_price) {
    $_SESSION['notice'] = [
        'type' => 'danger',
        'message' => "Payment is insufficient. Total: $$total_price, Paid: $$payment_amount"
    ];
    header("Location: ../views/payment.php?id=$product_id&quantity=$buy_quantity");
    exit;
}

// 在庫更新
$new_quantity = $product['quantity'] - $buy_quantity;
$product_obj->updateProduct([
    'id' => $product_id,
    'product_name' => $product['product_name'],
    'price' => $product['price'],
    'quantity' => $new_quantity
]);

// おつり計算
$change = $payment_amount - $total_price;

// 成功通知
$_SESSION['notice'] = [
    'type' => 'success',
    'message' => "Purchased {$buy_quantity} x {$product['product_name']}. Paid: $$payment_amount" . 
                 ($change > 0 ? ". Change: $$change" : "")
];

header("Location: ../views/dashboard.php");
exit;
