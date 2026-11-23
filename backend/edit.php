<?php
session_start();

// print_r($_SESSION);
if (!$_GET['id']) {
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

<?php include_once './includes/header.php' ?>

<body>

    <?php include_once './includes/nav.php'; ?>

    <div class="container mt-3">
        <form action="/action_page.php">
            <div class="mb-3 mt-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" class="form-control" id="name" placeholder="namne" value="<?php echo $userData['name'];?>" name="name">
            </div>
            <div class="mb-3 mt-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" class="form-control" id="email" placeholder="Enter email" value="<?php echo $userData['email'];?>" name="email">
            </div>
            <div class="mb-3 mt-3">
                <label for="phone" class="form-label">Phone:</label>
                <input type="number" class="form-control" id="phone" placeholder="Enter phone" value="<?php echo $userData['phone'];?>" name="phone">
            </div>
            <div class="mb-3 mt-3">
                <label for="status" class="form-label">Status:</label>
                <select class="form-select mt-3">
                    <option>-Select one-</option>
                    <option value="1" <?php echo $userData['status']==1?"selected":"";?> >Active</option>
                    <option value="0" <?php echo $userData['status']==0?"selected":"";?> >Inactive</option>
                </select>
            </div>
            <!-- <div class="mb-3">
                <label for="pwd" class="form-label">Password:</label>
                <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd">
            </div> -->
       
            <button type="submit" class="btn btn-info">Update</button>
        </form>
    </div>

</body>

</html>