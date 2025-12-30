<?php
include("header.php");
$user = $_SESSION['ID'];
$query = "SELECT influencers.*, users.*, users.Name AS username 
    FROM influencers JOIN users ON influencers.u_id = users.UserID WHERE users.`UserID`= '$user'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_array($result);

?>
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <!-- Update Form -->
                    <h2 class="mb-4 text-center">Update Profile</h2>
                    <form action="#" method="POST" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo $row['Name']; ?>" placeholder="Enter your name">
                            </div>

                            <div class="form-group col-md-6">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" value="<?php echo $row['Email']; ?>" name="email" placeholder="Enter your email">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password">
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="des" rows="4" placeholder="Enter your description"><?php echo $row['description']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="profilePic">Profile Picture</label>
                            <input type="file" class="form-control-file" id="profilePic" name="profilePic">
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg btn-block">Update</button>
                    </form>
                </div>
                <?php
                include("conn.php");

                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    // Validate and sanitize user inputs
                    $name = mysqli_real_escape_string($conn, $_POST["name"]);
                    $email = mysqli_real_escape_string($conn, $_POST["email"]);
                    $password = mysqli_real_escape_string($conn, $_POST["password"]);
                    $des = mysqli_real_escape_string($conn, $_POST["des"]);

                    $targetDir = "images/profiles/";
                    $targetFile = $targetDir . basename($_FILES["profilePic"]["name"]);
                    move_uploaded_file($_FILES["profilePic"]["tmp_name"], $targetFile);

                    // Perform basic validation, you might want to add more validation here
                    if (empty($name) || empty($email) || empty($password)) {
                        echo "Please fill in all fields.";
                    }

                    // Update the user information
                    $updateQuery = "UPDATE users SET `Name`='$name', `email`='$email', `password`='$password', `profile_pic`='$targetFile' WHERE `UserID`='$user'";
                    $updateResult = mysqli_query($conn, $updateQuery);

                    if ($updateResult) {
                        // Update user_details table
                        $updateDetailsQuery = "UPDATE influencers SET  `Name`='$name', `email`='$email',`description`='$des' WHERE `u_id`='$user'";
                        $updateDetailsResult = mysqli_query($conn, $updateDetailsQuery);

                        if ($updateDetailsResult) {
                            echo "<script>alert('Update successful.')</script>";
                        } else {
                            echo "Error updating user details: " . mysqli_error($conn);
                        }
                    } else {
                        echo "Error updating user: " . mysqli_error($conn);
                    }
                }

                $conn->close();
                ?>

            </div>
        </div>
    </div>
</div>

<?php
include("footer.php");
?>