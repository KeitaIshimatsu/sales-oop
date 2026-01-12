<?php
require_once "../classes/Product.php"; //import

//Create an object
$product = new Product;

// Call the method
$product->createProduct($_POST); 
// print_r($_POST);


?>