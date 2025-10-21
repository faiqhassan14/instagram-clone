<?php
session_start();

if (isset($_SESSION['ticket'])) {
    header("Location: http://localhost:3000/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Instagram Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #000;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .card {
            background-color: #000;
            border: none;
            text-align: center;
            padding: 20px;
            width: 100%;
            max-width: 350px;
        }
        .card-title {
            font-family: 'Grand Hotel', cursive;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: #fff;
        }
        .btn-facebook {
            background-color: #3b5998;
            color: #fff;
            border: none;
            width: 100%;
            padding: 0.75rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
        }
        .btn-facebook:hover {
            background-color: #2d4373;
        }
        .or-divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #8e8e8e;
            margin: 1rem 0;
        }
        .or-divider::before, .or-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #8e8e8e;
        }
        .or-divider span {
            padding: 0 1rem;
        }
        .form-control {
            background-color: #262626;
            color: #fff;
            border: 1px solid #333;
            border-radius: 4px;
            margin-bottom: 0.75rem;
            padding: 0.75rem;
        }
        .form-control::placeholder {
            color: #8e8e8e;
        }
        .btn-signup {
            background-color: #0095f6;
            color: #fff;
            border: none;
            width: 100%;
            padding: 0.75rem;
            font-weight: 500;
            margin-top: 0.5rem;
            border-radius: 4px;
        }
        .btn-signup:hover {
            background-color: #007bb5;
        }
        .text-muted {
            font-size: 0.875rem;
            color: #8e8e8e !important;
        }
        .text-muted a {
            color: #0095f6;
            text-decoration: none;
        }
        .text-muted a:hover {
            text-decoration: underline;
        }
        .login-link {
            color: #0095f6;
            text-decoration: none;
            font-weight: 500;
        }
        .login-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <form action='./data-enter.php' method='POST'>
        <div class="card">
            <h1 class="card-title">Instagram</h1>
            <p class="mb-4" style="color: #8e8e8e;">Sign up to see photos and videos from your friends.</p>
            <button class="btn btn-facebook mb-3">
                <i class="fab fa-facebook-f"></i> Log in with Facebook
            </button>
            <div class="or-divider"><span>OR</span></div>
            <input type="text" class="form-control" name='email' placeholder="Mobile number or email address">
            <input type="password" class="form-control" name='pass' placeholder="Password">
            <input type="text" class="form-control" name='fullnaam' placeholder="Full Name">
            <input type="text" class="form-control" name='usernam' placeholder="Username">
            <small class="text-muted mb-3">People who use our service may have uploaded your contact information to Instagram. <a href="#">Learn more</a></small>
            <button type="submit" class="btn btn-signup">Sign Up</button>
            <p class="mt-3 text-muted">By signing up, you agree to our <a href="#">Terms, Privacy Policy</a> and <a href="#">Cookies Policy</a>.</p>
            <p class="mt-3">Have an account? <a href="./login.php" class="login-link">Log in</a></p>
        </div>
    </form>
</body>
</html>
