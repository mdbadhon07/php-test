<?php
session_start();

$formData = $_POST;

if (empty($formData['email'])) {
    $result['status'] = "error"; 
    $result['message'] = "email can not be empty.";
    return $result;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test_user_manage";
$qAlert = "";
$result = [];



if ($formData) {
    $email= $formData['email'];
    $pass= ($formData['password']);

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query= "SELECT * FROM users where email = '$email'";
    $getUser = $conn->query($query);
    $userData = $getUser->fetch_assoc();

    if ($userData) {
        if (password_verify($pass, $userData['password'])) {
            // echo "<pre>";
            // print_r($userData);
            // echo "</pre>";
            $_SESSION['name'] = $userData['name'];
            $_SESSION['user_id'] = $userData['id'];

            header('location:index.php');


        }else{
            echo 'User not valid';
        }
    }else {
        echo 'User not found';
    }

    $conn->close();
    

}

?>