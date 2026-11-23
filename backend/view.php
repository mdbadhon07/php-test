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

// echo "<pre>";
// print_r($userData);
// echo "</pre>";

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title>Bootstrap Example</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <nav class="navbar navbar-expand-sm bg-info">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">User Management System</a>
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" href="#"><?php echo $_SESSION['name']; ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout-exc.php">LogOut</a>
                </li>
            </ul>
        </div>
    </nav>


    <div class="container mt-3">
        <div class="card" style="width: 18rem;">
            <img src="./iamge/dummy.jpg" class="card-img-top" alt="" height="200px">
            <div class="card-body">
                <h5 class="card-title">
                    <?php echo $userData['name'];?> 
                    <small><?php echo $userData['status']==0?'<span class="badge text-bg-danger">Inactive</span>':'<span class="badge text-bg-success">Active</span>';?></small> 
                </h5>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><?php echo $userData['email'];?></li>
                <li class="list-group-item"><?php echo $userData['phone'];?></li>
            </ul>
            <div class="card-body">
                <a class="btn btn-sm btn-warning" href="edit.php?id=<?php echo  $user['id']; ?>"><i class="fa-solid fa-pen-to-square"></i></a>
                <a class="btn btn-sm btn-danger" href="delete.php?id=<?php echo  $user['id']; ?>"><i class="fa-solid fa-trash-can"></i></a>
            </div>
        </div>
    </div>

</body>

</html>