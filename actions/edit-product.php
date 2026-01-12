<?php
require_once "../classes/Product.php";

// POSTで送られてきているかチェック
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request.');
}

// 商品IDがあるかチェック
if (empty($_POST['id'])) {
    die('Product ID is required.');
}

$product = new Product();

// 商品を更新
$product->updateProduct($_POST);
