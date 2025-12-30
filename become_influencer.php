<?php
session_start();
if(!isset($_SESSION["ID"] )){
    header("location: login.php");  
}
include("header.php");
include("conn.php");

$user = $_SESSION['ID'];
$query = "SELECT * FROM users Where UserID = '$user'";
$run = mysqli_query($conn,$query);
$row = mysqli_fetch_array($run);

?>

<div class="py-5">
    <div class="container">
        <div class="row">

            <main class="col col-xl-12 order-xl-2 col-lg-12 order-lg-1 col-md-12 col-sm-12 col-12">
                <div class="box shadow-sm rounded bg-white mb-3 osahan-chat">
                    <h5 class="pl-3 pt-3 pr-3 border-bottom mb-0 pb-3">Become an Influencer</h5>
                    <div class="col-md-12 pt-3 pb-3">
                        <form action="" method="post">
                            <div class="col-md-12">
                                <label>Full Name</label>
                                <input type="text" class="form-control" name="fullname">
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Social Platform</label>
                                    <input type="text" class="form-control" name="social_platform">
                                </div>
                                <div class="col-md-6">
                                    <label>Niche</label>
                                    <input type="text" class="form-control" name="niche">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label>Description</label>
                                <textarea class="form-control" name="description"></textarea>
                            </div>
                            <input type="hidden"  name="email" value="<?php echo $row['Email']; ?>">
                            <input type="hidden"  name="u_id" value="<?php echo $row['UserID']; ?>">
                            <input type="submit" name="submit" class="btn btn-success mt-4">
                        </form>
                    </div>
                </div>
            </main>
        <?php
            if (isset($_POST['submit'])) {
                $fullName = $_POST['fullname'];
                $email = $_POST['email'];
                $u_id = $_POST['u_id'];
                $socialPlatform = $_POST['social_platform'];
                $niche = $_POST['niche'];
                $description = $_POST['description'];
            
                $sql = "INSERT INTO influencers (`Name`, SocialMediaPlatform, Niche, `description`, `email`,`u_id`) VALUES ('$fullName', '$socialPlatform', '$niche', '$description','$email','$u_id')";
                $result = mysqli_query($conn,$sql);
                $sql = "UPDATE `users` SET `UserType`='2'";
                $result = mysqli_query($conn,$sql);
                if ($result) {
                    echo "<script>alert('Record inserted successfully')</script>";
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            }
        ?>
        </div>
    </div>
</div>

<?php

include("footer.php");
?>