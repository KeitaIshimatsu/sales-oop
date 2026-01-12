<?php
session_start();
require_once "../classes/Product.php";

$product_obj = new Product();

// POSTで送信されたIDを取得
$product_id = $_POST['id'] ?? null;
if (!$product_id) die('Product ID is required.');

// 商品を取得（通知用）
$product = $product_obj->getProduct($product_id);
if (!$product) die('Product not found.');

// 削除
if ($product_obj->deleteById($product_id)) {

    // セッションに通知をセット
    $_SESSION['notice'] = [
        'type' => 'danger',
        'message' => "{$product['product_name']} was deleted successfully."
    ];

    header('Location: ../views/dashboard.php');
    exit;
} else {
    die('Error deleting the product.');
}
