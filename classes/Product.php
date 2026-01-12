<?php
require_once "Database.php";

class Product extends Database {
    // Logic, CRUD
    
    //CREATE
    public function createProduct($request){
        $product_name     = $request['product_name'];
        $price      = $request['price'];
        $quantity       = $request['quantity'];

        $sql = "INSERT INTO products (`product_name`, `price`, `quantity`) 
                VALUES ('$product_name', '$price', '$quantity')";

        if($this->conn->query($sql)){
            header('location: ../views/dashboard.php');
            exit;
        }else{
            die('Error creating the product: ' . $this->conn->error);
        }
    }

    //READ
    public function readProduct($request){
        $product_id = $request['id'];

        $sql = "SELECT * FROM products WHERE id = '$product_id'";

        $result = $this->conn->query($sql);

        #Check the quantity
        if($result && $result->num_rows == 1){
        $product = $result->fetch_assoc();
        return $product; 

            // if(password_verify($password, $product['password'])){
            //     #Create sessions variables for future use.
            //     session_start();
            //     $_SESSION['id']               = $product['id'];
            //     $_SESSION['quantity']         = $product['quantity'];

            //     header('location: ../views/dashboard.php');
            //     exit;
            // }else{
            //     die('Password is incorrect.');
            // }

        }else{
            die('product is not found.');
        }
    }

    //read all
    public function getAllProducts(){
        $sql = "SELECT * FROM products";

        if($result = $this->conn->query($sql)){
            return $result;
        }else{
            die('Error retrieving all products: ' . $this->conn->error);
        }
    }

    //read specific
    public function getProduct($id){
        $sql = "SELECT * FROM products WHERE id = $id";

        if($result = $this->conn->query($sql)){
            return $result->fetch_assoc(); // expects 1 row
        }else{
            die('Error retrieving the product: ' . $this->conn->error);
        }
    }

    // update
    public function updateProduct($request){
        $id           = $request['id'];          
        $product_name = $request['product_name'];
        $price        = $request['price'];
        $quantity     = $request['quantity'];

        $sql = "UPDATE products
                SET product_name = '$product_name',
                    price = '$price',
                    quantity = '$quantity'
                WHERE id = $id";

        if($this->conn->query($sql)){
            header('location: ../views/dashboard.php');
            exit;
        }else{
            die('Error updating the product: ' . $this->conn->error);
        }
}

    //delete
    public function deleteProduct($id){
    $sql = "DELETE FROM products WHERE id = $id";

    if($this->conn->query($sql)){
        return true;
    }else{
        die('Error deleting the product: ' . $this->conn->error);
    }
}

public function deleteById($id) {
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        return true;
    } else {
        return false;
    }
}



}
?>