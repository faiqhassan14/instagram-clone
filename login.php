<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['ticket'])) {
    header("Location: http://localhost:3000/index.php");
    exit;
}

// Handle login form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Simple validation - in real app, you'd verify against database
    if (!empty($username) && !empty($password)) {
        // For demo purposes, let's assume successful login
        $_SESSION['ticket'] = $username;
        $_SESSION['Profile'] = "Welcome back, $username";
        
        header("Location: http://localhost:3000/index.php");
        exit;
    } else {
        $error = "Please enter both username and password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #ffffff;
            color: #262626;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        p, hr {
            color: #8e8e8e;
        }
        .para {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        .para hr {
            flex: 1;
            border: none;
            border-top: 1px solid #dbdbdb;
        }
        .para p {
            margin: 0;
            padding: 0 10px;
            color: #8e8e8e;
            font-weight: bold;
            font-size: 0.875rem;
        }
        input {
            background-color: #fafafa;
            border: 1px solid #dbdbdb;
            color: #262626;
            padding: 12px;
            font-size: 0.875rem;
        }
        input:focus {
            background-color: #fafafa;
            border-color: #a8a8a8;
            box-shadow: none;
            color: #262626;
        }
        input::placeholder {
            color: #8e8e8e;
        }
        button {
            background-color: #0095f6;
            border: none;
            color: white;
            border-radius: 8px;
            padding: 8px;
            font-weight: 500;
            width: 100%;
        }
        button:hover {
            background-color: #007bb5;
        }
        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .left-side {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .left-side img {
            max-width: 100%;
            height: auto;
        }
        .right-side {
            flex: 1;
            max-width: 350px;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        .input {
            width: 100%;
            border: 1px solid #dbdbdb;
            padding: 40px;
            background-color: white;
            margin-top: 20px;
        }
        .error-message {
            color: #ed4956;
            font-size: 0.875rem;
            text-align: center;
            margin-bottom: 10px;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
            }
            .left-side {
                order: 2;
                margin-top: 40px;
            }
            .right-side {
                order: 1;
            }
            .left-side img {
                max-width: 300px;
            }
        }
        
        @media (max-width: 576px) {
            .login-container {
                padding: 10px;
            }
            .input {
                padding: 20px;
                border: none;
                background-color: transparent;
            }
            .left-side {
                display: none;
            }
            .right-side {
                max-width: 100%;
            }
        }
        
        @media (max-width: 400px) {
            .input {
                padding: 15px;
            }
            input {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <form method="POST" action="" class="login-container">
        <div class="left-side">
            <img src="./login page image.png" alt="Instagram login page image">
        </div>
        <div class="right-side">
            <img src="https://www.logo.wine/a/logo/Instagram/Instagram-Wordmark-Black-Logo.wine.svg" alt="Instagram image" width="180px">
            <div class="input d-flex flex-column gap-3">
                <?php if (!empty($error)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <input class="form-control" type="text" name="username" placeholder="Phone number, Username, or email" required>
                <input class="form-control" type="password" name="password" placeholder="Password" required>
                <button type="submit">
                    Log in
                </button>
                <div class="para">
                    <hr><p>OR</p><hr>
                </div>
                <a href="#" style="text-align: center; text-decoration: none; color: #385185;">
                    <i class="bi bi-facebook"></i> Log in with Facebook
                </a>
                <p class="text-center pt-2" style="color: #00376b; font-size: 0.875rem;">
                    <a href="#" style="text-decoration: none; color: #00376b;">Forgot password?</a>
                </p>
            </div>
            <div class="signup-prompt mt-3 p-4 text-center" style="border: 1px solid #dbdbdb; width: 100%; background-color: white;">
                <p class="mb-0" style="color: #262626; font-size: 0.875rem;">
                    Don't have an account? 
                    <a href="./sign-up.php" style="color: #0095f6; text-decoration: none; font-weight: 500;">Sign up</a>
                </p>
            </div>
        </div>    
    </form>
</body>
</html>