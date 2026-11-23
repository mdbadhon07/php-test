
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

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
            max-width: 430px;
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
            <i class="bi bi-shield-lock"></i>
        </div>

        <h3 class="fw-bold">Welcome Back!</h3>
        <p class="text-muted">Login to your account</p>

    </div>

    <form action="login-exc.php" method="post">

        <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>

            <input type="email" class="form-control"
                placeholder="Enter your email" required name="email">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>

            <div class="input-group">

                <input type="password" id="password" name="password"
                    class="form-control"
                    placeholder="Enter your password" required>

                <span class="input-group-text"
                    onclick="togglePassword()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </span>

            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Login Now
        </button>

    </form>

    <div class="text-center mt-4">

        <p class="text-muted">
            Don't have an account?
            <a href="register.php" class="fw-bold text-decoration-none">
                Sign Up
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

function togglePassword() {

    const password = document.getElementById("password");
    const icon = document.getElementById("eyeIcon");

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
