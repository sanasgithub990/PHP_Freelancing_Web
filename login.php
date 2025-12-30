<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="images/smalllogo.png" />
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Influistan</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Major+Mono+Display" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@1.9.2/css/boxicons.min.css' rel='stylesheet'>

    <!-- Styles -->
    <link href="Admin/assets/css/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="Admin/assets/css/style.css" rel="stylesheet">
    <link href="Admin/assets/css/components.css" rel="stylesheet">
    <link href="Admin/assets/css/auth.css" rel="stylesheet">
    <link href="Admin/assets/css/forms.css" rel="stylesheet">

</head>

<body>
    <div class="row ht-100v flex-row-reverse no-gutters">
        <div class="col-md-6 d-flex justify-content-center align-items-center">
            <div class="signup-form">
                <div class="auth-logo text-center mb-5">
                    <div class="row">

                        <div class="col-md-10">
                            <p>Login</p>
                        </div>
                    </div>
                </div>
                <form action="#" method="POST">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="text" class="form-control" name="login_username" placeholder="Email Address">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="password" class="form-control" name="login_password" placeholder="Password">
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            Not a User? <a href="register.php">Register</a>
                        </div>
                        <div class="col-md-6">

                        </div>
                        <div class="col-md-6 text-right">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary sign-up">Sign In</button>
                            </div>
                        </div>
                        <div class="col-md-12 text-center mt-4">
                        </div>
                        <div class="col-md-12 text-center mt-5">
                        </div>
                    </div>
                </form>
                <?php
                include("conn.php");

                if ($_SERVER["REQUEST_METHOD"] == "POST") {

                    $username = $_POST["login_username"];
                    $password = $_POST["login_password"];

                    $stmt = mysqli_query($conn, "SELECT * FROM users WHERE `Email` = '$username' AND `password`='$password'");
                    $row = mysqli_fetch_array($stmt);

                
                    if ($row > 0) {
                        // print_r($row);
                        $_SESSION['ID'] = $row['UserID'];
                        $_SESSION['loggedin'] = $row['Name'];
                        $_SESSION['type'] = $row['UserType'];

                        header("location: index.php");
                    } else {
                        echo "Invalid username or password.";
                    }
                }

                $conn->close();
                ?>
            </div>
        </div>
        <div class="col-md-6 auth-bg-image d-flex justify-content-center align-items-center">
            <div class="auth-left-content mt-5 mb-5 text-center">
            </div>
        </div>
    </div>

    <!-- Core -->
    <script src="Admin/assets/js/jquery/jquery-3.3.1.min.js"></script>
    <script src="Admin/assets/js/popper/popper.min.js"></script>
    <script src="Admin/assets/js/bootstrap/bootstrap.min.js"></script>
    <!-- Optional -->
    <script src="Admin/assets/js/app.js"></script>
</body>

</html>