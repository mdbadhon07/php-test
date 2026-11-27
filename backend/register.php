<?php

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "user_db";
$port = 3306;
$qAlert = "";
$result = [];


$formData = $_POST;

if ($formData) {

    $name= $formData['full_name'];
    $email= $formData['email'];
    $phone= $formData['phone'];
    $pass= ($formData['password']);

    if (empty($name) ) {
        $result['status'] = "error"; 
        $result['message'] = "Name is required.";
    }
    
    if (empty($pass) ) {
        $result['status'] = "error"; 
        $result['message'] = "Password can not be empty.";
    }

    if (strlen($pass) < 8) {
        $result['status'] = "error"; 
        $result['message'] = "password can not be less then 8 charecter.";
    }

    // print_r($formData);

    $pass = password_hash($pass, PASSWORD_DEFAULT);

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query= "SELECT count(*) as user_count FROM users where email = '$email'";
    $getUser = $conn->query($query);

    $userData = $getUser->fetch_assoc();

    if ($userData['user_count'] > 0) {
        $result['status'] = "error"; 
        $result['message'] = "Duplicate Email, try to register with another email.";
    }

    if($result['status'] != "error" ){
        $sql = "INSERT INTO users (name, phone, email, password)
        VALUES ('$name', '$phone', '$email', '$pass')";
    
        if ($conn->query($sql) === TRUE) {
            $qAlert = "Your registration successfully complited!";
        } else {
            $qAlert = "Error: " . $sql . "<br>" . $conn->error;
        }
    
        $conn->close();
    }

}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .auth-card {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            background: #667eea;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: auto;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 .2rem rgba(102,126,234,.15);
        }

        .btn-primary {
            background: #667eea;
            border: none;
            padding: 12px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #5365c5;
        }

        .input-group-text {
            background: white;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="auth-card">

    <div class="text-center mb-4">

        <div class="brand-icon mb-3">
            <i class="bi bi-person-plus"></i>
        </div>

        <h3 class="fw-bold">Create Account</h3>
        <p class="text-muted">Register your new account</p>
        
        <?php 
        if($qAlert){ ?>
            <div class="alert alert-success" role="alert">
                <?php echo $qAlert; ?>
            </div>
        <?php }

        if($result['status'] == 'error'){ ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $result['message']; ?>
            </div>
        <?php }
        ?>


    </div>

    <form method="post" action="" >

        <div class="mb-3">
            <label class="form-label fw-semibold">Full Name</label>

            <input type="text" class="form-control" name="full_name"
                placeholder="Enter your full name" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>

            <input type="email" class="form-control" name="email"
                placeholder="Enter your email" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Phone Number</label>

            <input type="tel" class="form-control" name="phone"
                placeholder="Enter your phone number" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>

            <div class="input-group">

                <input type="password" id="password" name="password"
                    class="form-control"
                    placeholder="Create password"
                    minlength="8" required>

                <span class="input-group-text"
                    onclick="togglePassword('password', 'eye1')">
                    <i class="bi bi-eye" id="eye1"></i>
                </span>

            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Confirm Password</label>

            <div class="input-group">

                <input type="password" id="confirmPassword" name="confirmPassword"
                    class="form-control"
                    placeholder="Confirm password" required>

                <span class="input-group-text"
                    onclick="togglePassword('confirmPassword', 'eye2')">
                    <i class="bi bi-eye" id="eye2"></i>
                </span>

            </div>
        </div>

        <div class="form-check mb-4">

            <input type="checkbox" class="form-check-input"
                id="terms" required>

            <label class="form-check-label" for="terms">
                I agree to the Terms & Conditions
            </label>

        </div>

        <button type="submit" class="btn btn-primary w-100">
            Create Account
        </button>

    </form>

    <div class="text-center mt-4">

        <p class="text-muted">
            Already have an account?
            <a href="login.php" class="fw-bold text-decoration-none">
                Login
            </a>
        </p>

    </div>

    <div class="text-center">
        <small class="text-muted">
            © 2026 MyAccount. All Rights Reserved.
        </small>
    </div>

</div>

<script>

function togglePassword(id, iconId) {

    const password = document.getElementById(id);
    const icon = document.getElementById(iconId);

    if(password.type === "password") {
        password.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
        password.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");
    }

}


</script>

</body>
</html>
