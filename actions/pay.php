<?php
session_start();
require_once "../classes/Product.php";

$product_obj = new Product();

$product_id = $_POST['product_id'] ?? null;
$buy_quantity = $_POST['buy_quantity'] ?? 0;
$payment = $_POST['payment'] ?? 0;

if (!$product_id || $buy_quantity <= 0 || $payment <= 0) {
    die('Invalid request.');
}

$product = $product_obj->getProduct($product_id);
if (!$product) die('Product not found.');

$total_price = $product['price'] * $buy_quantity;

if ($payment < $total_price) {
    die("Insufficient payment. Total is $total_price");
}

// 在庫を減らす
$new_quantity = $product['quantity'] - $buy_quantity;
$product_obj->updateProduct([
    'id' => $product_id,
    'product_name' => $product['product_name'],
    'price' => $product['price'],
    'quantity' => $new_quantity
]);

// おつり計算
$change = $payment - $total_price;

// 通知内容をセッションに保存
$_SESSION['purchase_notification'] = [
    'product_name' => $product['product_name'],
    'quantity' => $buy_quantity,
    'paid' => $payment,
    'change' => $change
];

// Dashboardにリダイレクト
header('Location: ../views/dashboard.php');
exit;
