<?php
require_once "Database.php";

class User extends Database {
    // Logic, CRUD
    
    //CREATE
    public function store($request){
        $first_name     = $request['first_name'];
        $last_name      = $request['last_name'];
        $username       = $request['username'];
        $password       = $request['password'];

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (`first_name`, `last_name`, `username`, `password`) 
                VALUES ('$first_name', '$last_name', '$username', '$password')";

        if($this->conn->query($sql)){
            header('location: ../views');
            exit;
        }else{
            die('Error creating the user: ' . $this->conn->error);
        }
    }

    //READ
    public function login($request){
        $username       = $request['username'];
        $password       = $request['password'];

        $sql = "SELECT * FROM users WHERE username = '$username'";

        $request = $this->conn->query($sql);

        #Check the username
        if($request->num_rows == 1){
            #Check if the password is correct
            $user = $request->fetch_assoc();
            print_r($user);

            if(password_verify($password, $user['password'])){
                #Create sessions variables for future use.
                session_start();
                $_SESSION['id']               = $user['id'];
                $_SESSION['username']         = $user['username'];
                $_SESSION['full_name']        = $user['first_name'] . " " . $user['last_name'];

                header('location: ../views/dashboard.php');
                exit;
            }else{
                die('Password is incorrect.');
            }

        }else{
            die('User is not found.');
        }
    }

    // Logouts the user and remove user details from session
    public function logout(){
        session_start();
        session_unset();   //remove all the session variables
        session_destroy(); //stop all sessions

        header('location: ../views');
        exit;
    }

    //read all
    public function getAllUsers(){
        $sql = "SELECT * FROM users";

        if($result = $this->conn->query($sql)){
            return $result;
        }else{
            die('Error retrieving all users: ' . $this->conn->error);
        }
    }

    //read specific
    public function getUser($id){
        $sql = "SELECT * FROM users WHERE id = $id";

        if($result = $this->conn->query($sql)){
            return $result->fetch_assoc(); // expects 1 row
        }else{
            die('Error retrieving the user: ' . $this->conn->error);
        }
    }

    // update
    // public function update($request, $files){
    //     session_start();
    //     $id         = $_SESSION['id'];
    //     $first_name = $request['first_name'];
    //     $last_name  = $request['last_name'];
    //     $username   = $request['username'];
    //     $photo      = $files['photo']['name'];  // file name
    //     $tmp_photo  = $files['photo']['tmp_name']; // temporary storage of the file

    //     $sql = "UPDATE users
    //             SET first_name = '$first_name',
    //                 last_name = '$last_name',
    //                 username = '$username'
    //             WHERE id = $id";

    //     if($this->conn->query($sql)){
    //         $_SESSION['username'] = $username;
    //         $_SESSION['full_name'] = "$first_name $last_name";

    //         #If there is an uploaded photo, save it to the db and save the file to images folder.
    //         if($photo){
    //             $sql = "UPDATE users SET photo = '$photo' WHERE id = $id";
    //             $destination = "../assets/images/$photo";

    //             // 1. Save the image name to db
    //             if($this->conn->query($sql)){
    //                 // 2. Save the file to images folder
    //                 if(move_uploaded_file($tmp_photo, $destination)){
    //                     header('location: ../views/dashboard.php');
    //                     exit;
    //                 }else{
    //                     die('Error moving the photo.');
    //                 }
    //             }else{
    //                 die('Error uploading photo: ' . $this->conn->error);
    //             }
    //         }


    //     header('location: ../views/dashboard.php');
    //     exit;
    //     }else{
    //         die('Error updating the user: ' . $this->conn->error);
    //     }

    // }

    //delete
    // public function delete(){
    //     session_start();
    //     $id = $_SESSION['id'];

    //     $sql = "DELETE FROM users WHERE id = $id";

    //     if($this->conn->query($sql)){
    //         $this->logout(); // already created method in User class.
    //     }else{
    //         die('Error deleting your account: ' . $this->conn->error);
    //     }
    // }

}
?>