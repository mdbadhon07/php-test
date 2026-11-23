<?php
session_start();

// print_r($_SESSION);
if(!$_GET['id']){
    echo 'user id can not be empty';
    exit;
}
$user_id = $_GET['id'];

if (empty($_SESSION['user_id'])) {
    echo "You are not authorise to access this page. login first for access this page.";
    header("location:login.php");
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test_user_manage";
$qAlert = "";
$result = [];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT * FROM users where id=$user_id";
$getUser = $conn->query($query);
$userData = $getUser->fetch_assoc();

if ($getUser->num_rows > 0) {
   $sQuesry = "DELETE FROM users where id=$user_id";
   $deleteUser = $conn->query($sQuesry);

   if ($deleteUser == true) {
    $message = 'User information successfully deleted!';
   }
}else{
    $message = 'user not exist!';
}

// Redirect to previous page
header("Location: " . $_SERVER['HTTP_REFERER'].'?message='.$message);
exit();
?>

