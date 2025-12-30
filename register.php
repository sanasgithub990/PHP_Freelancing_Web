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
                            <p>Register</p>
                        </div>
                    </div>
                </div>
                <form action="#" method="POST">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="text" class="form-control" name="name" placeholder="Name">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="email" class="form-control" name="email" placeholder="Email">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="password" class="form-control" name="password" placeholder="Password">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-outline mb-4">
                                <textarea class="form-control" name="des" rows="4" placeholder="Description"></textarea>
                            </div>
                        </div>


                        <div class="col-md-12 mb-3">
                            Already a User?<a href="login.php">
                                Login
                            </a>
                        </div>
                        <div class="col-md-6">
                        </div>
                        <div class="col-md-6 text-right">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary sign-up">Register</button>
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
                    // Validate and sanitize user inputs
                    $name = mysqli_real_escape_string($conn, $_POST["name"]);
                    $email = mysqli_real_escape_string($conn, $_POST["email"]);
                    $password = mysqli_real_escape_string($conn, $_POST["password"]);
                    $des =   mysqli_real_escape_string($conn, $_POST["des"]);

                    // Perform basic validation, you might want to add more validation here
                    if (empty($name) ||  empty($email) || empty($password)) {
                        echo "Please fill in all fields.";
                    } else {
                        // Check if the username or email already exists
                        $checkQuery = "SELECT * FROM users WHERE `Name`='$name' OR `email`='$email'";
                        $result = mysqli_query($conn, $checkQuery);

                        if (mysqli_num_rows($result) > 0) {
                            echo "Username or email already exists.";
                        } else {
                            // Assuming $user_id and $des are available

                            $insertQuery = "INSERT INTO users (`Name`, `email`, `password`) VALUES ('$name', '$email', '$password')";
                            $insertResult = mysqli_query($conn, $insertQuery);

                            if ($insertResult) {
                                // Get the user_id of the inserted user
                                $user_id = mysqli_insert_id($conn);

                                // Insert into user_details table
                                $insertDetailsQuery = "INSERT INTO user_details (`description`, `u_id`) VALUES ('$des', '$user_id')";
                                $insertDetailsResult = mysqli_query($conn, $insertDetailsQuery);

                                if ($insertDetailsResult) {
                                    echo "<script>alert('Registration successful. You can now login.')</script>";
                                } else {
                                    echo "Error registering user details: " . mysqli_error($conn);
                                }
                            } else {
                                echo "Error registering user: " . mysqli_error($conn);
                            }
                        }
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