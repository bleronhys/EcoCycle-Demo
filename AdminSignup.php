<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];

    // Hardcoded admin credentials
    $admin_username = "admin";
    $admin_password = "admin";

    // Check if input credentials match admin credentials
    if ($input_username === $admin_username && $input_password === $admin_password) {
        $_SESSION['loggedin'] = true;
        header("Location: dashboard/index.php"); // Redirect to admin dashboard upon successful login
        exit;
    } else {
        $error = "Invalid username or password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('https://example.com/path-to-your-background-image.jpg') no-repeat center center fixed;
            background-size: cover;
            background-color: #436850;
        }

        .card {
            border-radius: 35px;
            box-shadow: 25px 25px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            background-color: #ADBC9F;
        }

        .card-body {
            padding: 30px;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }
        #btn{
            background-color: rgba(45, 85, 80, 1);
        }
        #btn:hover{
            background-color: rgba(45, 85, 80, 0.8);
            transition: all 0.4s ease-in-out;
        }
        .form-control::placeholder{
           color: black;
        }  


    </style>
</head>
<body>
    
    <div class="card">
        <div class="card-body">
            <h4 class="card-title text-center text-black font-weight-bold">Admin Login</h4>
            <?php if(isset($error)) { ?>
                <p class="error"><?php echo $error; ?></p>
            <?php } ?>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label for="username"></label>
                    <input type="text" class="form-control" placeholder="Username" id="username" name="username" style="border-radius: 15px; ">
                </div>
                <div class="form-group">
                    <label for="password"></label>
                    <input type="password" class="form-control" placeholder="Password" id="password" name="password" style="border-radius: 15px;">
                </div>
                <button type="submit" id="btn" class="btn btn-block text-white" style="border-radius: 15px;margin-top:35px;">Login</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
