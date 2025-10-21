<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<style>
    body {
        background-color: black;
    }
    p, hr {
        color: white;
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
        border-top: 1px solid white;
    }
    .para p {
        margin: 0;
        padding: 0 10px;
        color: white;
        font-weight: bold;
    }
    input{
        background-color: black;
        border: 1px solid #555555;
    }
    button{
        background-color: #3441AF;
        border: none;
        color: white;
        border-radius: 5px;
    }


</style>
<body>
    <form action="" class='d-flex align-items-center justify-content-center' style='min-height: 100vh;'>
        <div class="left-side">
        <img src="./login page image.png" alt="Instagram login page image" width='80%'>
    </div>
     <div class="right-side">
        <img src="./img.png" alt="Instagram image" width="104px">
        <div class="input d-flex flex-column gap-2 position-relative" style='width: 300px;'>
            <input class='form-control-sm' type="text" placeholder='Phone number, Username, email-address'>
            <input class='form-control-sm' type="password" placeholder='Password'>
            <button>
                Log in
            </button>
            <div class="para">
                <hr><p>OR</p><hr>
            </div>
            <a href="#" style='text-align: center; text-decoration: none; color: #0095F6;'><i class="bi bi-facebook"></i> Log in with Facebook</a>
            <p class='text-center pt-2 para-2'>Forgotten password?</p>
            <p class='para-3 text-center pt-2'>Don't have an account? <a href="./sign-up.php" style='color: #628DFF; text-decoration: none;'>Sign up</a></p>
        </div>
     </div>    
    </form>

</body>
</html>